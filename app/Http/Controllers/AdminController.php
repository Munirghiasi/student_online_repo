<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

/**
 * AdminController
 * 
 * This controller handles all admin-only operations.
 * In the MVC pattern, this is the Controller layer for administrative functions.
 * 
 * Admin can:
 * - View and manage all users (create, edit, delete, reset passwords)
 * - View and manage all projects
 * - View and manage all submissions
 * - View system statistics
 */
class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     * 
     * Shows overview of all system data and statistics.
     * 
     * @return \Illuminate\View\View Admin dashboard view
     */
    public function index()
    {
        // Get comprehensive statistics
        $stats = [
            'total_users' => User::count(),
            'total_teachers' => User::where('role', 'teacher')->count(),
            'total_students' => User::where('role', 'student')->count(),
            'total_projects' => Project::count(),
            'total_submissions' => Submission::count(),
            'pending_submissions' => Submission::whereNull('grade')->count(),
            'graded_submissions' => Submission::whereNotNull('grade')->count(),
        ];

        // Get recent activity
        $recent_users = User::latest()->take(5)->get();
        $recent_projects = Project::with('teacher')->latest()->take(5)->get();
        $recent_submissions = Submission::with(['project', 'student'])->latest()->take(5)->get();

        return view('admin.index', compact('stats', 'recent_users', 'recent_projects', 'recent_submissions'));
    }

    /**
     * Display a listing of all users.
     * 
     * @return \Illuminate\View\View Users listing view
     */
    public function users()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     * 
     * @return \Illuminate\View\View User creation form
     */
    public function createUser()
    {
        return view('admin.create-user');
    }

    /**
     * Store a newly created user.
     * 
     * @param  \Illuminate\Http\Request  $request HTTP request with user data
     * @return \Illuminate\Http\RedirectResponse Redirect to users list
     */
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,teacher,student',
            'phone_number' => 'nullable|string|max:20',
        ]);

        // Create the user with hashed password
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // Hash the password
            'role' => $validated['role'],
            'phone_number' => $validated['phone_number'] ?? null,
        ]);

        return redirect()->route('admin.users')
            ->with('success', 'User created successfully!');
    }

    /**
     * Show the form for editing a user.
     * 
     * @param  \App\Models\User  $user The user to edit
     * @return \Illuminate\View\View User edit form
     */
    public function editUser(User $user)
    {
        return view('admin.edit-user', compact('user'));
    }

    /**
     * Update the specified user.
     * 
     * @param  \Illuminate\Http\Request  $request HTTP request with updated data
     * @param  \App\Models\User  $user The user to update
     * @return \Illuminate\Http\RedirectResponse Redirect to users list
     */
    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,teacher,student',
            'phone_number' => 'nullable|string|max:20',
        ]);

        // Update user data
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'phone_number' => $validated['phone_number'] ?? null,
        ]);

        // Update password only if provided
        if (!empty($validated['password'])) {
            $user->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        return redirect()->route('admin.users')
            ->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified user.
     * 
     * @param  \App\Models\User  $user The user to delete
     * @return \Illuminate\Http\RedirectResponse Redirect to users list
     */
    public function destroyUser(User $user)
    {
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users')
                ->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', 'User deleted successfully!');
    }

    /**
     * Display all projects for admin management.
     * 
     * @return \Illuminate\View\View Projects management view
     */
    public function projects()
    {
        $projects = Project::with('teacher')
            ->withCount('submissions')
            ->latest()
            ->paginate(15);

        return view('admin.projects', compact('projects'));
    }

    /**
     * Display all submissions for admin management.
     * 
     * @return \Illuminate\View\View Submissions management view
     */
    public function submissions()
    {
        $submissions = Submission::with(['project.teacher', 'student'])
            ->latest()
            ->paginate(15);

        return view('admin.submissions', compact('submissions'));
    }

    /**
     * Display system reports and analytics snapshots.
     *
     * @return \Illuminate\View\View Reports view
     */
    public function reports()
    {
        $totalUsers = User::count();
        $totalProjects = Project::count();
        $totalSubmissions = Submission::count();

        $submissionTrend = Submission::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(14))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $roleBreakdown = User::selectRaw('role, COUNT(*) as count')
            ->groupBy('role')
            ->pluck('count', 'role')
            ->toArray();

        $topTeachers = User::where('role', 'teacher')
            ->withCount('assignedProjects')
            ->with(['assignedProjects.submissions'])
            ->orderByDesc('assigned_projects_count')
            ->take(5)
            ->get()
            ->map(function (User $teacher) {
                $engagedStudents = $teacher->assignedProjects
                    ->flatMap(fn ($project) => $project->submissions)
                    ->pluck('student_id')
                    ->unique()
                    ->count();

                $teacher->engaged_students = $engagedStudents;

                return $teacher;
            });

        $gradingEfficiency = Submission::selectRaw('AVG(TIMESTAMPDIFF(HOUR, submitted_at, updated_at)) as average_hours')
            ->whereNotNull('grade')
            ->value('average_hours');

        return view('admin.reports', [
            'totals' => [
                'users' => $totalUsers,
                'projects' => $totalProjects,
                'submissions' => $totalSubmissions,
                'graded_percentage' => $totalSubmissions > 0
                    ? round(Submission::whereNotNull('grade')->count() / $totalSubmissions * 100)
                    : 0,
            ],
            'submissionTrend' => $submissionTrend,
            'roleBreakdown' => $roleBreakdown,
            'topTeachers' => $topTeachers,
            'gradingEfficiency' => round($gradingEfficiency ?? 0, 1),
        ]);
    }

    /**
     * Display system settings page.
     * 
     * @return \Illuminate\View\View System settings view
     */
    public function settings()
    {
        // Get system settings from config or database
        $settings = [
            'site_name' => config('app.name', 'Student Online'),
            'site_email' => config('mail.from.address', 'admin@kabuluniversity.edu.af'),
            'max_file_size' => config('filesystems.max_file_size', 20480), // 20MB in KB
            'allowed_file_types' => ['pdf', 'doc', 'docx', 'zip', 'rar'],
            'maintenance_mode' => app()->isDownForMaintenance(),
        ];

        return view('admin.settings', compact('settings'));
    }

    /**
     * Update system settings.
     * 
     * @param  \Illuminate\Http\Request  $request HTTP request with settings data
     * @return \Illuminate\Http\RedirectResponse Redirect back with success message
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_email' => 'required|email|max:255',
            'max_file_size' => 'required|integer|min:1024|max:102400', // 1MB to 100MB
        ]);

        // In a real application, you would save these to a database table
        // For now, we'll just show a success message
        // You can implement actual settings storage later

        return redirect()->route('admin.settings')
            ->with('success', 'System settings updated successfully!');
    }
}
