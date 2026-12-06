<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
   public function up(): void
   {
       // Task 10: 1 vote per user per movie night (he can change it)
       Schema::create('movie_night_votes', function (Blueprint $table) {
           $table->id();
           $table->foreignId('movie_night_id')->constrained()->cascadeOnDelete();
           $table->foreignId('candidate_id')->references('id')->on('movie_night_candidates')->cascadeOnDelete();
           $table->foreignId('user_id')->constrained()->cascadeOnDelete();
           $table->timestamps();
           $table->unique(['movie_night_id', 'user_id']);
       });
   }
   public function down(): void
   {
       Schema::dropIfExists('movie_night_votes');
   }
};