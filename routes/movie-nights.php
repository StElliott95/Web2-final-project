<?php
use App\Http\Controllers\MovieNightController;
use Illuminate\Support\Facades\Route;
// ===== Task 10: Movie Night Planner =====
Route::middleware('auth')->group(function () {
   Route::get('movie-nights', [MovieNightController::class, 'listNights'])->name('list-nights');
   Route::get('movie-nights/create', [MovieNightController::class, 'createNight'])->name('create-night');
   Route::post('movie-nights', [MovieNightController::class, 'saveNight'])->name('save-night');
   Route::get('movie-nights/{id}', [MovieNightController::class, 'showNight'])->name('show-night');
   Route::post('movie-nights/{id}/invite', [MovieNightController::class, 'inviteUser'])->name('invite-user');
   Route::put('movie-nights/{id}/respond', [MovieNightController::class, 'respondInvitation'])->name('respond-invitation');
   Route::post('movie-nights/{id}/candidates', [MovieNightController::class, 'addCandidate'])->name('add-candidate');
   Route::delete('movie-nights/{id}/candidates/{candidateId}', [MovieNightController::class, 'removeCandidate'])->name('remove-candidate');
   Route::post('movie-nights/{id}/vote', [MovieNightController::class, 'vote'])->name('vote-night');
   Route::put('movie-nights/{id}/finalize', [MovieNightController::class, 'finalize'])->name('finalize-night');
   Route::put('movie-nights/{id}/reopen', [MovieNightController::class, 'reopen'])->name('reopen-night');
 
});