<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * ProjectController
 * 
 * This controller handles all CRUD operations for projects.
 * In the MVC pattern, this is the Controller layer - it receives HTTP requests,
 * validates data, interacts with the Project Model, and returns responses.
 * 
 * Resource Controller Methods:
 * - index(): List all projects (filtered by role)
 * - create(): Show form to create a new project (teachers only)
 * - store(): Save a new project to database
 * - show(): Display a single project with its submissions
 * - edit(): Show form to edit a project (teachers only)
 * - update(): Update an existing project
 * - destroy(): Delete a project
 */
class ProjectController extends Controller
{
    /**
     * Display a listing of projects.
     * 
     * For teachers: Shows all projects they assigned
     * For students: Shows all available projects
     * For admins: Shows all projects
     * 
     * @return \Illuminate\View\View Projects listing view
     */
    public function index()
    {
        $user = auth()->user();

        // Filter projects based on user role
        if ($user->isTeacher()) {
            // Teachers see only their own projects
            $projects = Project::where('assigned_by', $user->id)
                ->with('teacher')
                ->withCount('submissions')
                ->latest()
                ->get();
        } elseif ($user->isStudent()) {
            // Students see all projects
            $projects = Project::with('teacher')
                ->with(['submissions' => function ($query) use ($user) {
                    // Include their own submission status
                    $query->where('student_id', $user->id);
                }])
                ->latest()
                ->get();
        } else {
            // Admins see all projects
            $projects = Project::with('teacher')
                ->withCount('submissions')
                ->latest()
                ->get();
        }

        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new project.
     * 
     * Only teachers can create projects.
     * This method returns a view with a form to input project details.
     * 
     * @return \Illuminate\View\View Project creation form
     */
    public function create()
    {
        // This method is protected by 'teacher' middleware in routes
        // So we know the user is a teacher
        return view('projects.create');
    }

    /**
     * Store a newly created project in storage.
     * 
     * This method validates the input, handles file uploads if any,
     * and saves the project to the database.
     * 
     * @param  \Illuminate\Http\Request  $request HTTP request containing form data
     * @return \Illuminate\Http\RedirectResponse Redirect to projects list with success message
     */
    public function store(Request $request)
    {
        // Validate the incoming request data
        // Laravel's validation ensures data integrity before saving
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date|after:now', // Deadline must be in the future
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,zip|max:20480', // Max 20MB
        ]);

        // Handle file upload if attachment is provided
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            // Store the file in storage/app/public/projects/
            // The file will be accessible via public/storage/projects/ after running php artisan storage:link
            $attachmentPath = $request->file('attachment')->store('projects', 'public');
        }

        // Create the project using mass assignment
        // assigned_by is set to the current user (teacher)
        Project::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'deadline' => $validated['deadline'],
            'assigned_by' => auth()->id(), // Current user's ID
            'attachment' => $attachmentPath,
        ]);

        // Redirect back to projects list with success message
        // with() method flashes a message to the session
        return redirect()->route('projects.index')
            ->with('success', 'Project created successfully!');
    }

    /**
     * Display the specified project.
     * 
     * Shows project details and all submissions (for teachers/admins)
     * or submission status (for students).
     * 
     * @param  \App\Models\Project  $project The project to display (Laravel route model binding)
     * @return \Illuminate\View\View Project detail view
     */
    public function show(Project $project)
    {
        $user = auth()->user();

        // Load relationships to avoid N+1 queries
        $project->load([
            'teacher',
            'messages' => function ($query) {
                $query->with('sender')->orderBy('created_at');
            },
        ]);

        // For teachers and admins, show all submissions
        if ($user->isTeacher() || $user->isAdmin()) {
            $submissions = $project->submissions()
                ->with('student')
                ->latest()
                ->get();
        } else {
            // For students, show only their own submission
            $submissions = $project->submissions()
                ->where('student_id', $user->id)
                ->with('student')
                ->get();
        }

        $messages = $project->messages;

        return view('projects.show', compact('project', 'submissions', 'messages'));
    }

    /**
     * Show the form for editing the specified project.
     * 
     * Only the teacher who assigned the project can edit it.
     * 
     * @param  \App\Models\Project  $project The project to edit
     * @return \Illuminate\View\View Project edit form
     */
    public function edit(Project $project)
    {
        // Ensure only the teacher who assigned this project can edit it
        if ($project->assigned_by !== auth()->id() && !auth()->user()->isAdmin()) {
            return redirect()->route('projects.index')
                ->with('error', 'You do not have permission to edit this project.');
        }

        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified project in storage.
     * 
     * Validates and updates project data, handles file uploads.
     * 
     * @param  \Illuminate\Http\Request  $request HTTP request with updated data
     * @param  \App\Models\Project  $project The project to update
     * @return \Illuminate\Http\RedirectResponse Redirect to project detail page
     */
    public function update(Request $request, Project $project)
    {
        // Ensure only the teacher who assigned this project can update it
        if ($project->assigned_by !== auth()->id() && !auth()->user()->isAdmin()) {
            return redirect()->route('projects.index')
                ->with('error', 'You do not have permission to update this project.');
        }

        // Validate the request
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date|after:now',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,zip|max:20480',
        ]);

        // Handle new file upload if provided
        if ($request->hasFile('attachment')) {
            // Delete old attachment if it exists
            if ($project->attachment) {
                Storage::disk('public')->delete($project->attachment);
            }
            // Store new attachment
            $validated['attachment'] = $request->file('attachment')->store('projects', 'public');
        }

        // Update the project
        $project->update($validated);

        return redirect()->route('projects.show', ['project' => $project->id])
            ->with('success', 'Project updated successfully!');
    }

    /**
     * Remove the specified project from storage.
     * 
     * Deletes the project and its associated files.
     * Only the teacher who assigned it or an admin can delete it.
     * 
     * @param  \App\Models\Project  $project The project to delete
     * @return \Illuminate\Http\RedirectResponse Redirect to projects list
     */
    public function destroy(Project $project)
    {
        // Ensure only the teacher who assigned this project or admin can delete it
        if ($project->assigned_by !== auth()->id() && !auth()->user()->isAdmin()) {
            return redirect()->route('projects.index')
                ->with('error', 'You do not have permission to delete this project.');
        }

        // Delete attachment file if it exists
        if ($project->attachment) {
            Storage::disk('public')->delete($project->attachment);
        }

        // Delete the project (cascade delete will handle submissions)
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully!');
    }
}
