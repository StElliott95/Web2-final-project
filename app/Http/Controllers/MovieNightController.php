<?php
namespace App\Http\Controllers;
use App\Models\Movie;
use App\Models\MovieNight;
use App\Models\MovieNightCandidate;
use App\Models\MovieNightInvitation;
use App\Models\MovieNightVote;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
// Task 10: Movie Night Planner
class MovieNightController extends Controller
{
   // my movie nights + my invitations
   function listNights()
   {
       // the nights that I host
       $hosted = MovieNight::with('getWinner')
           ->where('host_id', auth()->id())
           ->orderBy('scheduled_at')
           ->get();
       // the nights where I am invited
       $invitations = MovieNightInvitation::with(['getNight.getHost', 'getNight.getWinner'])
           ->where('user_id', auth()->id())
           ->get();
       return view('MovieNights.list', compact('hosted', 'invitations'));
   }
   // the form to create a night
   function createNight()
   {
       return view('MovieNights.create');
   }
   // save a new night
   function saveNight(Request $request)
   {
       $request->validate([
           'title' => 'required|string|max:255',
           'date' => 'required|date|after_or_equal:today',
           'time' => 'required|date_format:H:i',
           'location' => 'nullable|string|max:255',
           'meeting_link' => 'nullable|url|max:255',
       ]);
       $row = new MovieNight();
       $row->host_id = auth()->id();
       $row->title = $request->title;
       // date + time in 1 column
       $row->scheduled_at = Carbon::parse($request->date.' '.$request->time);
       $row->location = $request->location;
       $row->meeting_link = $request->meeting_link;
       $row->save();
       return redirect()->route('show-night', $row->id)->with('success', 'Movie night created');
   }
   // details of 1 night
   function showNight($id)
   {
       $night = MovieNight::with(['getHost', 'getWinner', 'getInvitations.getUser'])->findOrFail($id);
       // only the host and the invited users can see it
       if (! $night->canView(auth()->id())) {
           abort(403, 'You are not invited to this movie night');
       }
       $isHost = $night->isHost(auth()->id());
       $isParticipant = $night->isParticipant(auth()->id());
       // my invitation (null if I am the host)
       $myInvitation = $night->getInvitations->firstWhere('user_id', auth()->id());
       // the shortlist + number of votes of each movie, highest first
       $candidates = MovieNightCandidate::with(['getMovie', 'getAddedBy'])
           ->where('movie_night_id', $night->id)
           ->withCount('getVotes')
           ->orderBy('get_votes_count', 'desc')
           ->orderBy('id')
           ->get();
       // my vote (null if I did not vote yet)
       $myVote = MovieNightVote::where('movie_night_id', $night->id)
           ->where('user_id', auth()->id())
           ->first();
       // movies that are not in the shortlist yet (for the dropdown)
       $movies = Movie::whereNotIn('id', $candidates->pluck('movie_id'))
           ->orderBy('title')
           ->take(200)
           ->get();
       return view('MovieNights.show', compact('night', 'isHost', 'isParticipant', 'myInvitation', 'candidates', 'myVote', 'movies'));
   }
   // ================= invitations =================
   // the host invites a user by email
   function inviteUser(Request $request, $id)
   {
       $night = $this->findMyNight($id);
       $request->validate([
           'email' => 'required|email|exists:users,email',
       ], [
           'email.exists' => 'No user with this email on the platform',
       ]);
       $user = User::where('email', $request->email)->first();
       if ($user->id == $night->host_id) {
           return redirect()->back()->with('error', 'You are the host, you are already in');
       }
       // if already invited do nothing, else create it
       MovieNightInvitation::firstOrCreate([
           'movie_night_id' => $night->id,
           'user_id' => $user->id,
       ]);
       return redirect()->back()->with('success', $user->name.' is invited');
   }
   // the invited user accepts or declines
   function respondInvitation(Request $request, $id)
   {
       $request->validate([
           'status' => 'required|in:accepted,declined',
       ]);
       // my invitation to this night (404 if I am not invited)
       $row = MovieNightInvitation::where('movie_night_id', $id)
           ->where('user_id', auth()->id())
           ->firstOrFail();
       $row->status = $request->status;
       $row->save();
       // if he declined, his vote does not count anymore
       if ($request->status == 'declined') {
           MovieNightVote::where('movie_night_id', $id)->where('user_id', auth()->id())->delete();
       }
       return redirect()->back()->with('success', 'You '.$request->status.' the invitation');
   }
   // ================= shortlist & votes =================
   // add a movie to the shared shortlist
   function addCandidate(Request $request, $id)
   {
       $night = MovieNight::findOrFail($id);
       $this->checkCanParticipate($night);
       $request->validate([
           'movie_id' => 'required|integer|exists:movies,id',
       ]);
       // if it is already in the shortlist do nothing
       MovieNightCandidate::firstOrCreate(
           ['movie_night_id' => $night->id, 'movie_id' => $request->movie_id],
           ['added_by' => auth()->id()]
       );
       return redirect()->back()->with('success', 'Movie added to the shortlist');
   }
   // remove a movie (only the host or the user who added it)
   function removeCandidate($id, $candidateId)
   {
       $night = MovieNight::findOrFail($id);
       $this->checkCanParticipate($night);
       $row = MovieNightCandidate::where('movie_night_id', $night->id)->findOrFail($candidateId);
       if (! $night->isHost(auth()->id()) && $row->added_by != auth()->id()) {
           abort(403, 'Only the host or the user who added it can remove it');
       }
       // its votes are deleted by cascade
       $row->delete();
       return redirect()->back()->with('success', 'Movie removed from the shortlist');
   }
   // vote for a movie (1 vote per user, he can change it)
   function vote(Request $request, $id)
   {
       $night = MovieNight::findOrFail($id);
       $this->checkCanParticipate($night);
       $request->validate([
           'candidate_id' => 'required|integer',
       ]);
       // the movie must be in THIS night's shortlist
       $candidate = MovieNightCandidate::where('movie_night_id', $night->id)->findOrFail($request->candidate_id);
       // create my vote or change it
       MovieNightVote::updateOrCreate(
           ['movie_night_id' => $night->id, 'user_id' => auth()->id()],
           ['candidate_id' => $candidate->id]
       );
       return redirect()->back()->with('success', 'Vote saved for "'.$candidate->getMovie->title.'"');
   }
   // the host selects the winning movie
   function finalize(Request $request, $id)
   {
       $night = $this->findMyNight($id);
       $candidates = MovieNightCandidate::with('getMovie')
           ->where('movie_night_id', $night->id)
           ->withCount('getVotes')
           ->orderBy('get_votes_count', 'desc')
           ->orderBy('id')
           ->get();
       if ($candidates->isEmpty()) {
           return redirect()->back()->with('error', 'Add at least 1 movie to the shortlist first');
       }
       if ($request->filled('candidate_id')) {
           // the host picked a movie himself (useful when there is a tie)
           $winner = $candidates->firstWhere('id', $request->candidate_id);
           if (! $winner) {
               abort(404);
           }
       } else {
           // the movie with the most votes
           $winner = $candidates->first();
       }
       $night->winner_movie_id = $winner->movie_id;
       $night->status = 'finalized';
       $night->save();
       return redirect()->back()->with('success', 'The winning movie is "'.$winner->getMovie->title.'"');
   }
   // the host opens the voting again
   function reopen($id)
   {
       $night = $this->findMyNight($id);
       $night->winner_movie_id = null;
       $night->status = 'planning';
       $night->save();
       return redirect()->back()->with('success', 'Voting is open again');
   }
   // ================= helpers =================
   // only the host can do this
   private function findMyNight($id)
   {
       $night = MovieNight::findOrFail($id);
       if (! $night->isHost(auth()->id())) {
           abort(403, 'Only the host can do this');
       }
       return $night;
   }
   // only the host and the users who accepted, and only while voting is open
   private function checkCanParticipate($night)
   {
       if (! $night->isParticipant(auth()->id())) {
           abort(403, 'Accept the invitation first');
       }
       if ($night->isFinalized()) {
           abort(403, 'This movie night is already finalized');
       }
   }
}