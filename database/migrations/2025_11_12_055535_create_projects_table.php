<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            // Title of the project/lab/homework assignment
            $table->string('title');
            // Detailed description of what students need to do
            $table->text('description');
            // Foreign key to users table - the teacher who assigned this project
            // This creates a relationship: One Teacher can have Many Projects
            $table->foreignId('assigned_by')->constrained('users')->onDelete('cascade');
            // Deadline for submission - datetime allows specific date and time
            $table->dateTime('deadline');
            // Optional attachment file path for project instructions
            $table->string('attachment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
