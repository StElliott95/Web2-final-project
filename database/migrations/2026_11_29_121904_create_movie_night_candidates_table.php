<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
   public function up(): void
   {
       // Task 10: the shared shortlist of movies
       Schema::create('movie_night_candidates', function (Blueprint $table) {
           $table->id();
           $table->foreignId('movie_night_id')->constrained()->cascadeOnDelete();
           $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
           // who added this movie to the shortlist
           $table->foreignId('added_by')->references('id')->on('users')->cascadeOnDelete();
           $table->timestamps();
           // the same movie only once in a night
           $table->unique(['movie_night_id', 'movie_id']);
       });
   }
   public function down(): void
   {
       Schema::dropIfExists('movie_night_candidates');
   }
};
