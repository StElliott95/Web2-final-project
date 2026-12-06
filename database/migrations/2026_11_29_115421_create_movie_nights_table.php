<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
   public function up(): void
   {
       // Task 10: movie night planner
       Schema::create('movie_nights', function (Blueprint $table) {
           $table->id();
           // the user who organizes the night
           $table->foreignId('host_id')->references('id')->on('users')->cascadeOnDelete();
           $table->string('title');
           $table->dateTime('scheduled_at');
           $table->string('location')->nullable();
           $table->string('meeting_link')->nullable();
           $table->string('status')->default('planning'); // planning | finalized
           // the winning movie (null until the host picks it)
           $table->foreignId('winner_movie_id')->nullable()->references('id')->on('movies')->nullOnDelete();
           $table->timestamps();
       });
   }
   public function down(): void
   {
       Schema::dropIfExists('movie_nights');
   }
};