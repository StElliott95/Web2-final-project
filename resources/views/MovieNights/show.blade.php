@extends('layouts.app')
@section('title', $night->title)
@section('app-content')
<p><a href="{{ route('list-nights') }}">← All movie nights</a></p>
<h1>{{ $night->title }}</h1>
<p class="night-muted">Hosted by {{ $night->getHost->name }}</p>
{{-- ===== final details: shown to everyone once the host picks the winner ===== --}}
@if($night->isFinalized())
<section class="night-box night-final" aria-labelledby="final-heading">
<h2 id="final-heading">It's decided!</h2>
<p class="night-winner">{{ $night->getWinner?->title }}</p>
<p><strong>When:</strong> {{ $night->scheduled_at->format('l d F Y · H:i') }}</p>
       @if($night->location)
<p><strong>Where:</strong> {{ $night->location }}</p>
       @endif
       @if($night->meeting_link)
<p><strong>Online:</strong> <a href="{{ $night->meeting_link }}" target="_blank" rel="noopener">{{ $night->meeting_link }}</a></p>
       @endif
<p><strong>Participants:</strong>
           {{ collect([$night->getHost->name])->merge($night->getInvitations->where('status', 'accepted')->map(fn ($inv) => $inv->getUser->name))->implode(', ') }}
</p>
       @if($isHost)
<form action="{{ route('reopen-night', $night->id) }}" method="POST">
               @csrf
               @method('PUT')
<button type="submit" class="secondary">Re-open voting</button>
</form>
       @endif
</section>
@else
<section class="night-box" aria-label="Movie night details">
<p><strong>When:</strong> {{ $night->scheduled_at->format('l d F Y · H:i') }}</p>
       @if($night->location)
<p><strong>Where:</strong> {{ $night->location }}</p>
       @endif
       @if($night->meeting_link)
<p><strong>Online:</strong> <a href="{{ $night->meeting_link }}" target="_blank" rel="noopener">{{ $night->meeting_link }}</a></p>
       @endif
</section>
@endif
{{-- ===== my invitation: accept / decline ===== --}}
@if($myInvitation)
<section class="night-box night-answer" aria-label="My invitation">
<span>Your answer: <strong>{{ ucfirst($myInvitation->status) }}</strong></span>
<div class="night-actions">
           @if($myInvitation->status != 'accepted')
<form action="{{ route('respond-invitation', $night->id) }}" method="POST">
                   @csrf
                   @method('PUT')
<input type="hidden" name="status" value="accepted">
<button type="submit">Accept</button>
</form>
           @endif
           @if($myInvitation->status != 'declined')
<form action="{{ route('respond-invitation', $night->id) }}" method="POST">
                   @csrf
                   @method('PUT')
<input type="hidden" name="status" value="declined">
<button type="submit" class="danger">Decline</button>
</form>
           @endif
</div>
</section>
@endif
<div class="night-columns">
   {{-- ===== shortlist + votes ===== --}}
<section class="night-box" aria-labelledby="shortlist-heading">
<h2 id="shortlist-heading">Shortlist & votes</h2>
       @php($totalVotes = $candidates->sum('get_votes_count'))
       @forelse($candidates as $row)
           @php($percent = $totalVotes ? round($row->get_votes_count * 100 / $totalVotes) : 0)
           @php($isMine = $myVote && $myVote->candidate_id == $row->id)
<div class="candidate @if($isMine) candidate-mine @endif">
<div class="candidate-head">
<strong>{{ $row->getMovie->title }}</strong>
<span>{{ $row->get_votes_count }} {{ \Illuminate\Support\Str::plural('vote', $row->get_votes_count) }}</span>
</div>
<div class="vote-bar" role="img" aria-label="{{ $percent }}% of the votes"><span style="width: {{ $percent }}%"></span></div>
<small class="night-muted">added by {{ $row->getAddedBy->name }}</small>
               @if(! $night->isFinalized())
<div class="night-actions">
                       @if($isParticipant)
                           @if($isMine)
<span class="night-badge night-badge-ok">Your vote</span>
                           @else
<form action="{{ route('vote-night', $night->id) }}" method="POST">
                                   @csrf
<input type="hidden" name="candidate_id" value="{{ $row->id }}">
<button type="submit">Vote</button>
</form>
                           @endif
                           @if($isHost || $row->added_by == auth()->id())
<form action="{{ route('remove-candidate', [$night->id, $row->id]) }}" method="POST">
                                   @csrf
                                   @method('DELETE')
<button type="submit" class="secondary">Remove</button>
</form>
                           @endif
                       @endif
                       @if($isHost)
<form action="{{ route('finalize-night', $night->id) }}" method="POST">
                               @csrf
                               @method('PUT')
<input type="hidden" name="candidate_id" value="{{ $row->id }}">
<button type="submit" class="secondary">Pick this one</button>
</form>
                       @endif
</div>
               @endif
</div>
       @empty
<p class="night-muted">No movies in the shortlist yet.</p>
       @endforelse
       @if(! $night->isFinalized())
           @if($isParticipant)
<form action="{{ route('add-candidate', $night->id) }}" method="POST" class="night-inline-form">
                   @csrf
<label for="movie_id" class="sr-only">Movie to add</label>
<select id="movie_id" name="movie_id" required>
<option value="">-- add a movie --</option>
                       @foreach($movies as $movie)
<option value="{{ $movie->id }}">{{ $movie->title }}</option>
                       @endforeach
</select>
<button type="submit">Add</button>
</form>
           @else
<p class="night-muted">Accept the invitation to add movies and vote.</p>
           @endif
           @if($isHost && $candidates->isNotEmpty())
<form action="{{ route('finalize-night', $night->id) }}" method="POST">
                   @csrf
                   @method('PUT')
<button type="submit" class="night-finalize">Close voting & pick the winner</button>
</form>
           @endif
       @endif
</section>
   {{-- ===== guests ===== --}}
<section class="night-box" aria-labelledby="guests-heading">
<h2 id="guests-heading">Guests</h2>
<ul class="night-guests">
<li><span>{{ $night->getHost->name }}</span> <span class="night-badge night-badge-ok">Host</span></li>
           @foreach($night->getInvitations as $inv)
<li>
<span>{{ $inv->getUser->name }}</span>
<span class="night-badge @if($inv->status == 'accepted') night-badge-ok @elseif($inv->status == 'declined') night-badge-no @endif">{{ ucfirst($inv->status) }}</span>
</li>
           @endforeach
</ul>
       @if($isHost)
<form action="{{ route('invite-user', $night->id) }}" method="POST" class="night-inline-form">
               @csrf
<label for="email" class="sr-only">Friend's email</label>
<input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="friend@email.com" required>
<button type="submit">Invite</button>
</form>
       @endif
</section>
</div>
<style>
   .night-muted { color: var(--muted); margin-top: 0; }
   .night-box { background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 16px; margin-bottom: 16px; min-width: 0; }
   .night-box h2 { font-size: 17px; margin: 0 0 12px; }
   .night-box p { margin: 4px 0; overflow-wrap: anywhere; }
   .night-box form { margin: 0; }
   .night-final { border: 2px solid var(--success); }
   .night-winner { font-size: 24px; font-weight: 700; color: var(--accent); margin: 0 0 8px !important; }
   .night-answer { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
   .night-columns { display: grid; grid-template-columns: 2fr 1fr; gap: 16px; align-items: start; }
   .night-actions { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-top: 8px; }
   .night-inline-form { display: flex; gap: 8px; margin-top: 12px !important; }
   .night-inline-form input, .night-inline-form select { flex: 1; min-width: 0; }
   .candidate { border: 1px solid var(--border); border-radius: 8px; padding: 12px; margin-bottom: 10px; }
   .candidate-mine { border-color: var(--success); }
   .candidate-head { display: flex; justify-content: space-between; gap: 8px; }
   .candidate-head strong { overflow-wrap: anywhere; }
   .candidate-head span { white-space: nowrap; }
   .vote-bar { height: 8px; background: var(--surface-raised); border-radius: 99px; overflow: hidden; margin: 8px 0 4px; }
   .vote-bar span { display: block; height: 100%; background: var(--accent); }
   .night-finalize { width: 100%; margin-top: 12px; }
   .night-guests { list-style: none; padding: 0; margin: 0 0 12px; display: grid; gap: 8px; }
   .night-guests li { display: flex; justify-content: space-between; gap: 8px; }
   .night-badge { font-size: 13px; padding: 2px 10px; border-radius: 99px; background: var(--surface-raised); color: var(--accent); white-space: nowrap; }
   .night-badge-ok { color: var(--success); }
   .night-badge-no { color: #ffaaaa; }
   button.secondary { background: transparent; color: var(--text); border: 1px solid var(--border); }
   .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); }
   @media (max-width: 720px) { .night-columns { grid-template-columns: 1fr; } }
</style>
@endsection