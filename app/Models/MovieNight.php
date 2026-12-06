<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Task 10: Movie Night Planner

class MovieNight extends Model

{

    protected $fillable = ['host_id', 'title', 'scheduled_at', 'location', 'meeting_link', 'status', 'winner_movie_id'];

    protected $casts = [

        'scheduled_at' => 'datetime',

    ];

    // the user who organizes the night

    public function getHost()

    {

        return $this->belongsTo(User::class, 'host_id', 'id');

    }

    // the winning movie (null until the host picks it)

    public function getWinner()

    {

        return $this->belongsTo(Movie::class, 'winner_movie_id', 'id');

    }

    // the users invited to this night (one to many)

    public function getInvitations()

    {

        return $this->hasMany(MovieNightInvitation::class, 'movie_night_id', 'id');

    }

    public function isHost($userId)

    {

        return $this->host_id == $userId;

    }

    public function isFinalized()

    {

        return $this->status == 'finalized';

    }

    // the host or any invited user can see the night

    public function canView($userId)

    {

        return $this->isHost($userId)

            || $this->getInvitations()->where('user_id', $userId)->exists();

    }

    // only the host and the users who accepted can add movies and vote

    public function isParticipant($userId)

    {

        return $this->isHost($userId)

            || $this->getInvitations()->where('user_id', $userId)->where('status', 'accepted')->exists();

    }

}
 