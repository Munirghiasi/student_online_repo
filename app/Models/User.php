<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     * These fields can be set when creating/updating via mass assignment
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',           // User role: admin, teacher, or student
        'profile_photo',  // Path to profile photo
        'phone_number',   // Contact phone number
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     * This ensures email_verified_at is treated as a Carbon datetime object
     * and password is automatically hashed when set
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relationship: A teacher has many projects they assigned
     * 
     * This defines the "one teacher has many projects" relationship
     * We can access all projects assigned by this teacher via: $user->assignedProjects
     * Only works for users with role 'teacher'
     */
    public function assignedProjects()
    {
        // assigned_by is the foreign key in projects table
        return $this->hasMany(Project::class, 'assigned_by');
    }

    /**
     * Relationship: A student has many submissions
     * 
     * This defines the "one student has many submissions" relationship
     * We can access all submissions by this student via: $user->submissions
     * Only works for users with role 'student'
     */
    public function submissions()
    {
        // student_id is the foreign key in submissions table
        return $this->hasMany(Submission::class, 'student_id');
    }

    /**
     * Outgoing project messages authored by the user.
     */
    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Announcements authored by this user (typically teachers/admins).
     */
    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'created_by');
    }

    /**
     * Login activity records for this user.
     */
    public function loginActivities(): HasMany
    {
        return $this->hasMany(LoginActivity::class);
    }

    /**
     * Check if user is an admin
     * Helper method to check user role
     * 
     * @return bool True if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is a teacher
     * Helper method to check user role
     * 
     * @return bool True if user is teacher
     */
    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    /**
     * Check if user is a student
     * Helper method to check user role
     * 
     * @return bool True if user is student
     */
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }
}
