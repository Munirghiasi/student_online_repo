<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Submission Model
 * 
 * This model represents a student's submission for a project.
 * In the MVC pattern, this is the Model layer - it handles data structure and relationships.
 * 
 * Relationships:
 * - belongsTo Project (the project this submission is for)
 * - belongsTo User (the student who submitted)
 */
class Submission extends Model
{
    /**
     * Mass assignable attributes - these can be set when creating/updating via mass assignment
     */
    protected $fillable = [
        'project_id',      // Which project this submission is for
        'student_id',      // Which student submitted
        'submitted_file',  // Path to the uploaded file
        'submission_text', // Student's description of their work
        'submitted_at',    // When the submission was made
        'grade',           // Grade given by teacher (nullable)
        'feedback',        // Feedback from teacher (nullable)
    ];

    /**
     * Attributes that should be cast to specific types
     */
    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'grade' => 'decimal:2', // Decimal with 2 decimal places
        ];
    }

    /**
     * Relationship: A submission belongs to one project
     * 
     * This defines the inverse of the "one project has many submissions" relationship
     * We can access the project via: $submission->project
     */
    public function project(): BelongsTo
    {
        // project_id is the foreign key in submissions table
        return $this->belongsTo(Project::class);
    }

    /**
     * Relationship: A submission belongs to one student (User with role 'student')
     * 
     * This defines the inverse of the "one student has many submissions" relationship
     * We can access the student via: $submission->student
     */
    public function student(): BelongsTo
    {
        // student_id is the foreign key in submissions table
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Check if the submission has been graded
     * 
     * @return bool True if graded, false otherwise
     */
    public function isGraded(): bool
    {
        return !is_null($this->grade);
    }

    /**
     * Get the grade as a percentage string
     * 
     * @return string Formatted grade (e.g., "85.50%")
     */
    public function getGradePercentage(): string
    {
        if (!$this->isGraded()) {
            return 'Not Graded';
        }
        return number_format($this->grade, 2) . '%';
    }
}
