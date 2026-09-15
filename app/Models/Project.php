<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Project Model
 * 
 * This model represents a project/lab/homework assignment created by a teacher.
 * In the MVC pattern, this is the Model layer - it handles data structure and relationships.
 * 
 * Relationships:
 * - belongsTo User (teacher who assigned the project)
 * - hasMany Submission (all student submissions for this project)
 */
class Project extends Model
{
    /**
     * Mass assignable attributes - these can be set when creating/updating via mass assignment
     * This is a security feature in Laravel to prevent mass assignment vulnerabilities
     */
    protected $fillable = [
        'title',           // Project title
        'description',     // Detailed description
        'assigned_by',     // Teacher ID who assigned this
        'deadline',        // Submission deadline
        'attachment',      // Optional file attachment path
    ];

    /**
     * Attributes that should be cast to specific types
     * This ensures deadline is treated as a Carbon datetime object for easy date manipulation
     */
    /**
     * The model's attribute type casts.
     *
     * This ensures the deadline is treated as a Carbon instance.
     *
     * @var array<string,string>
     */
    protected $casts = [
        'deadline' => 'datetime',
    ];

    /**
     * Relationship: A project belongs to one teacher (User with role 'teacher')
     * 
     * This defines the inverse of the "one teacher has many projects" relationship
     * We can access the teacher via: $project->teacher
     */
    public function teacher(): BelongsTo
    {
        // assigned_by is the foreign key in projects table
        // It references the id in users table
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * Relationship: A project has many submissions from students
     * 
     * This defines the "one project has many submissions" relationship
     * We can access all submissions via: $project->submissions
     */
    public function submissions(): HasMany
    {
        // project_id is the foreign key in submissions table
        return $this->hasMany(Submission::class);
    }

    /**
     * Real-time discussion messages associated with this project.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->latest();
    }

    /**
     * Check if the deadline has passed
     * Helper method to determine if submissions are still allowed
     * 
     * @return bool True if deadline has passed, false otherwise
     */
    public function isPastDeadline(): bool
    {
        // Compare deadline with current time using Carbon - guard against null deadlines
        /** @var Carbon|null $deadline */
        $deadline = $this->deadline;

        if (!$deadline instanceof Carbon) {
            // If deadline is missing, treat it as not past to avoid errors
            return false;
        }

        return $deadline->isPast();
    }

    /**
     * Get the count of submissions for this project
     * 
     * @return int Number of submissions
     */
    public function getSubmissionsCount(): int
    {
        return $this->submissions()->count();
    }

    /**
     * Get the count of graded submissions
     * 
     * @return int Number of graded submissions
     */
    public function getGradedCount(): int
    {
        return $this->submissions()->whereNotNull('grade')->count();
    }
}
