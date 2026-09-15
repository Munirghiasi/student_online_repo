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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            // Foreign key to projects table - which project this submission is for
            // This creates a relationship: One Project can have Many Submissions
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            // Foreign key to users table - the student who submitted
            // This creates a relationship: One Student can have Many Submissions
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            // File path where the submitted file is stored (in storage/app/public/submissions/)
            $table->string('submitted_file')->nullable();
            // Long text field for student's description of what they did
            $table->longText('submission_text')->nullable();
            // Timestamp when the student submitted their work
            $table->dateTime('submitted_at')->nullable();
            // Grade given by teacher (nullable because initially ungraded)
            $table->decimal('grade', 5, 2)->nullable();
            // Feedback from teacher (nullable because initially no feedback)
            $table->text('feedback')->nullable();
            $table->timestamps();
            
            // Ensure a student can only submit once per project (unique constraint)
            $table->unique(['project_id', 'student_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
