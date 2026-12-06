<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MovieNightInvitation extends Model
{
   protected $fillable = ['movie_night_id', 'user_id', 'status'];
   public function getNight()
   {
       return $this->belongsTo(MovieNight::class, 'movie_night_id', 'id');
   }
   public function getUser()
   {
       return $this->belongsTo(User::class, 'user_id', 'id');
   }
}