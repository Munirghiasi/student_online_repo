<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\Project;
use App\Models\Submission;
use App\Models\User;

/**
 * DashboardController
 * 
 * This controller handles the dashboard views for different user roles.
 * In the MVC pattern, this is the Controller layer - it processes requests,
 * interacts with Models to get data, and returns Views to the user.
 * 
 * The dashboard shows different information based on the user's role:
 * - Admin: Overview of all users, projects, and submissions
 * - Teacher: Their assigned projects and submission statistics
 * - Student: Available projects and their submission status
 */
class DashboardController extends Controller
{
    /**
     * Display the user's dashboard based on their role.
     * 
     * This method is called when a user visits /dashboard.
     * It checks the user's role and returns the appropriate dashboard view.
     * 
     * @return \Illuminate\View\View The appropriate dashboard view
     */
    public function index()
    {
        // Get the currently authenticated user
        $user = auth()->user();

        // Route to the appropriate dashboard based on user role
        // This is a common pattern in Laravel: one route, multiple views based on data
        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isTeacher()) {
            return $this->teacherDashboard();
        } else {
            return $this->studentDashboard();
        }
    }

    /**
     * Admin Dashboard
     * 
     * Shows overview statistics for the entire system:
     * - Total users (teachers, students)
     * - Total projects
     * - Total submissions
     * - Pending submissions (not yet graded)
     * 
     * @return \Illuminate\View\View Admin dashboard view
     */
    private function adminDashboard()
    {
        // Get statistics using Eloquent queries
        // These queries interact with the database through our Models
        $stats = [
            'total_teachers' => User::where('role', 'teacher')->count(),
            'total_students' => User::where('role', 'student')->count(),
            'total_projects' => Project::count(),
            'total_submissions' => Submission::count(),
            'pending_submissions' => Submission::whereNull('grade')->count(),
            'graded_submissions' => Submission::whereNotNull('grade')->count(),
            'active_projects' => Project::where('deadline', '>', now())->count(),
            'closed_projects' => Project::where('deadline', '<=', now())->count(),
        ];

        // Get recent projects and submissions for the admin to review
        $recent_projects = Project::with('teacher')
            ->withCount('submissions')
            ->latest()
            ->take(5)
            ->get();

        $recent_submissions = Submission::with(['project', 'student'])
            ->latest()
            ->take(5)
            ->get();

        $recent_announcements = Announcement::with('author')
            ->latest()
            ->take(5)
            ->get();

        // Return the admin dashboard view with the data
        // The view will be located at resources/views/dashboard/admin.blade.php
        return view('dashboard.admin', compact('stats', 'recent_projects', 'recent_submissions', 'recent_announcements'));
    }

    /**
     * Teacher Dashboard
     * 
     * Shows information relevant to teachers:
     * - Projects they have assigned
     * - Submission statistics for their projects
     * - Recent submissions that need grading
     * - Profile summary and charts
     * 
     * @return \Illuminate\View\View Teacher dashboard view
     */
    private function teacherDashboard()
    {
        $user = auth()->user();

        // Get all projects assigned by this teacher
        // Using the relationship we defined in the User model: assignedProjects()
        $projects = $user->assignedProjects()
            ->withCount('submissions') // Count submissions for each project
            ->latest()
            ->get();

        // Calculate statistics for this teacher's projects
        $total_projects = $projects->count();
        $total_submissions = Submission::whereIn('project_id', $projects->pluck('id'))->count();
        $pending_grades = Submission::whereIn('project_id', $projects->pluck('id'))
            ->whereNull('grade')
            ->count();
        $graded_count = Submission::whereIn('project_id', $projects->pluck('id'))
            ->whereNotNull('grade')
            ->count();
        
        // Calculate active projects (not past deadline)
        $active_projects = $projects->filter(function($project) {
            return !$project->isPastDeadline();
        })->count();

        // Get recent submissions that need grading
        $pending_submissions = Submission::whereIn('project_id', $projects->pluck('id'))
            ->whereNull('grade')
            ->with(['project', 'student'])
            ->latest()
            ->take(5)
            ->get();
        
        // Get all submissions for chart data
        $all_submissions = Submission::whereIn('project_id', $projects->pluck('id'))
            ->with(['project', 'student'])
            ->get();
        
        // Calculate grading progress by project for chart
        $grading_data = [];
        foreach ($projects as $project) {
            $project_submissions = $all_submissions->where('project_id', $project->id);
            $grading_data[] = [
                'project' => $project->title,
                'total' => $project_submissions->count(),
                'graded' => $project_submissions->whereNotNull('grade')->count(),
                'pending' => $project_submissions->whereNull('grade')->count(),
            ];
        }
        
        // Calculate total students (unique students who submitted)
        $total_students = $all_submissions->pluck('student_id')->unique()->count();

        $recent_announcements = Announcement::active()
            ->whereIn('audience', ['all', 'teachers'])
            ->with('author')
            ->latest()
            ->take(5)
            ->get();

        // Return the teacher dashboard view
        return view('dashboard.teacher', compact(
            'projects', 
            'total_projects', 
            'total_submissions', 
            'pending_grades', 
            'pending_submissions',
            'graded_count',
            'active_projects',
            'grading_data',
            'total_students',
            'recent_announcements'
        ));
    }

    /**
     * Student Dashboard
     * 
     * Shows information relevant to students:
     * - All available projects they can submit
     * - Their submission status for each project
     * - Recent feedback and grades
     * 
     * @return \Illuminate\View\View Student dashboard view
     */
    private function studentDashboard()
    {
        $user = auth()->user();

        // Get all projects with their submission status for this student
        // We use with() to eager load relationships to avoid N+1 query problems
        $projects = Project::with(['teacher', 'submissions' => function ($query) use ($user) {
            // Only load submissions made by this student
            $query->where('student_id', $user->id);
        }])
            ->latest()
            ->get();

        // Get this student's submissions with project information
        $my_submissions = $user->submissions()
            ->with('project')
            ->latest()
            ->get();

        // Calculate statistics
        $total_projects = $projects->count();
        $submitted_count = $my_submissions->count();
        $graded_count = $my_submissions->whereNotNull('grade')->count();

        $announcements = Announcement::active()
            ->whereIn('audience', ['all', 'students'])
            ->with('author')
            ->latest()
            ->take(5)
            ->get();

        // Return the student dashboard view
        return view('dashboard.student', compact('projects', 'my_submissions', 'total_projects', 'submitted_count', 'graded_count', 'announcements'));
    }
}
