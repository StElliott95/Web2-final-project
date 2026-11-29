<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
   public function up(): void
   {
       // Task 10: who is invited to each movie night
       Schema::create('movie_night_invitations', function (Blueprint $table) {
           $table->id();
           $table->foreignId('movie_night_id')->constrained()->cascadeOnDelete();
           $table->foreignId('user_id')->constrained()->cascadeOnDelete();
           $table->string('status')->default('pending'); // pending | accepted | declined
           $table->timestamps();
           // the same user is invited only once
           $table->unique(['movie_night_id', 'user_id']);
       });
   }
   public function down(): void
   {
       Schema::dropIfExists('movie_night_invitations');
   }
};
