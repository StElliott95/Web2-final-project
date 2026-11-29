<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MovieNightCandidate extends Model
{
   protected $fillable = ['movie_night_id', 'movie_id', 'added_by'];
   public function getMovie()
   {
       return $this->belongsTo(Movie::class, 'movie_id', 'id');
   }
   public function getAddedBy()
   {
       return $this->belongsTo(User::class, 'added_by', 'id');
   }
   // the votes for this movie (one to many)
   public function getVotes()
   {
       return $this->hasMany(MovieNightVote::class, 'candidate_id', 'id');
   }
}