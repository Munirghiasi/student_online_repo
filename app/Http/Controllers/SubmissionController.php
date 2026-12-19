<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

/**
 * SubmissionController
 * 
 * This controller handles student submissions and teacher grading.
 * In the MVC pattern, this is the Controller layer - it processes submission-related requests.
 * 
 * Resource Controller Methods:
 * - index(): List all submissions (filtered by role)
 * - create(): Show form to submit work for a project (students only)
 * - store(): Save a new submission
 * - show(): Display a submission with details
 * - edit(): Show form to edit submission (students can edit before deadline)
 * - update(): Update submission or grade it (teachers grade, students update their work)
 * - destroy(): Delete a submission
 */
class SubmissionController extends Controller
{
    /**
     * Display a listing of submissions.
     * 
     * For teachers: Shows all submissions for their projects
     * For students: Shows their own submissions
     * For admins: Shows all submissions
     * 
     * @return \Illuminate\View\View Submissions listing view
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->isTeacher()) {
            // Teachers see submissions for their projects only
            $submissions = Submission::whereHas('project', function ($query) use ($user) {
                $query->where('assigned_by', $user->id);
            })
                ->with(['project', 'student'])
                ->latest()
                ->get();
        } elseif ($user->isStudent()) {
            // Students see only their own submissions
            $submissions = $user->submissions()
                ->with('project')
                ->latest()
                ->get();
        } else {
            // Admins see all submissions
            $submissions = Submission::with(['project', 'student'])
                ->latest()
                ->get();
        }

        return view('submissions.index', compact('submissions'));
    }

    /**
     * Show the form for creating a new submission.
     * 
     * Students can submit work for a specific project.
     * 
     * @param  \App\Models\Project  $project The project to submit for
     * @return \Illuminate\View\View Submission form
     */
    public function create(Project $project)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // FIX: Restrict to students only
        if (! $user->isStudent()) {
            abort(403);
        }

        // Check if deadline has passed
        if ($project->isPastDeadline()) {
            return redirect()->route('projects.show', ['project' => $project->id])
                ->with('error', 'The deadline for this project has passed.');
        }

        // Check if student already submitted
        $existingSubmission = Submission::where('project_id', $project->id)
            ->where('student_id', $user->id)
            ->first();

        if ($existingSubmission) {
            return redirect()->route('submissions.show', $existingSubmission)
                ->with('info', 'You have already submitted for this project. You can edit your submission.');
        }

        return view('submissions.create', compact('project'));
    }

    /**
     * Store a newly created submission in storage.
     * 
     * Validates the submission, handles file upload, and saves to database.
     * 
     * @param  \Illuminate\Http\Request  $request HTTP request with submission data
     * @param  \App\Models\Project  $project The project being submitted for
     * @return \Illuminate\Http\RedirectResponse Redirect to submission detail page
     */
    public function store(Request $request, Project $project)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // FIX: Restrict to students only
        if (! $user->isStudent()) {
            abort(403);
        }

        // Check if deadline has passed
        if ($project->isPastDeadline()) {
            return redirect()->route('projects.show', ['project' => $project->id])
                ->with('error', 'The deadline for this project has passed.');
        }

        // Check if already submitted
        $existingSubmission = Submission::where('project_id', $project->id)
            ->where('student_id', $user->id)
            ->first();

        if ($existingSubmission) {
            return redirect()->route('submissions.show', $existingSubmission)
                ->with('error', 'You have already submitted for this project.');
        }

        // Validate the request
        $validated = $request->validate([
            'submitted_file' => 'required|file|mimes:pdf,doc,docx,zip,rar|max:20480', // Max 20MB
            'submission_text' => 'nullable|string',
        ]);

        // Handle file upload
        $filePath = $request->file('submitted_file')->store('submissions', 'public');

        // Create the submission
        Submission::create([
            'project_id' => $project->id,
            'student_id' => $user->id,
            'submitted_file' => $filePath,
            'submission_text' => $validated['submission_text'] ?? null,
            'submitted_at' => now(), // Current timestamp
        ]);

        return redirect()->route('projects.show', ['project' => $project->id])
            ->with('success', 'Your submission has been uploaded successfully!');
    }

    /**
     * Display the specified submission.
     * 
     * Shows submission details, file download link, and grade/feedback.
     * 
     * @param  \App\Models\Submission  $submission The submission to display
     * @return \Illuminate\View\View Submission detail view
     */
    public function show(Submission $submission)
    {
        // Load relationships
        $submission->load(['project.teacher', 'student']);

        // Check permissions
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if ($user->isStudent() && $submission->student_id !== $user->id) {
            return redirect()->route('submissions.index')
                ->with('error', 'You do not have permission to view this submission.');
        }

        if ($user->isTeacher() && $submission->project->assigned_by !== $user->id) {
            return redirect()->route('submissions.index')
                ->with('error', 'You do not have permission to view this submission.');
        }

        return view('submissions.show', compact('submission'));
    }

    /**
     * Show the form for editing the specified submission.
     * 
     * Students can edit their submission before deadline.
     * Teachers can grade the submission.
     * 
     * @param  \App\Models\Submission  $submission The submission to edit
     * @return \Illuminate\View\View Submission edit/grading form
     */
    public function edit(Submission $submission)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $submission->load('project');

        if ($user->isStudent()) {
            // Students can only edit their own submissions before deadline
            if ($submission->student_id !== $user->id) {
                return redirect()->route('submissions.index')
                    ->with('error', 'You do not have permission to edit this submission.');
            }

            if ($submission->project->isPastDeadline()) {
                return redirect()->route('submissions.show', $submission)
                    ->with('error', 'The deadline has passed. You cannot edit your submission.');
            }

            return view('submissions.edit', compact('submission'));
        } elseif ($user->isTeacher()) {
            // Teachers can grade submissions
            if ($submission->project->assigned_by !== $user->id) {
                return redirect()->route('submissions.index')
                    ->with('error', 'You do not have permission to grade this submission.');
            }

            return view('submissions.grade', compact('submission'));
        } elseif ($user->isAdmin()) {
            return redirect()->route('submissions.show', $submission)
                ->with('info', 'Administrators can review submissions but grading is reserved for teachers.');
        }

        return redirect()->route('submissions.index');
    }

    /**
     * Update the specified submission in storage.
     * 
     * Students can update their submission file/text.
     * Teachers can add grades and feedback.
     * 
     * @param  \Illuminate\Http\Request  $request HTTP request with updated data
     * @param  \App\Models\Submission  $submission The submission to update
     * @return \Illuminate\Http\RedirectResponse Redirect to submission detail page
     */
    public function update(Request $request, Submission $submission)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $submission->load('project');

        if ($user->isStudent()) {
            // Students updating their submission
            if ($submission->student_id !== $user->id) {
                return redirect()->route('submissions.index')
                    ->with('error', 'You do not have permission to update this submission.');
            }

            if ($submission->project->isPastDeadline()) {
                return redirect()->route('submissions.show', $submission)
                    ->with('error', 'The deadline has passed. You cannot update your submission.');
            }

            // Validate student update
            $validated = $request->validate([
                'submitted_file' => 'nullable|file|mimes:pdf,doc,docx,zip,rar|max:20480',
                'submission_text' => 'nullable|string',
            ]);

            // Handle new file upload if provided
            if ($request->hasFile('submitted_file')) {
                // Delete old file
                if ($submission->submitted_file) {
                    Storage::disk('public')->delete($submission->submitted_file);
                }
                // Store new file
                $validated['submitted_file'] = $request->file('submitted_file')->store('submissions', 'public');
            }

            // Update submission
            $submission->update($validated);
            $submission->update(['submitted_at' => now()]); // Update submission time

            return redirect()->route('submissions.show', $submission)
                ->with('success', 'Your submission has been updated successfully!');
        } elseif ($user->isTeacher()) {
            // Teachers grading the submission
            if ($submission->project->assigned_by !== $user->id) {
                return redirect()->route('submissions.index')
                    ->with('error', 'You do not have permission to grade this submission.');
            }

            // Validate grading data
            $validated = $request->validate([
                'grade' => 'required|numeric|min:0|max:100',
                'feedback' => 'nullable|string',
            ]);

            // Update grade and feedback
            $submission->update($validated);

            return redirect()->route('submissions.show', $submission)
                ->with('success', 'Grade and feedback have been saved successfully!');
        } elseif ($user->isAdmin()) {
            return redirect()->route('submissions.show', $submission)
                ->with('error', 'Only teachers assigned to the project may grade submissions.');
        }

        return redirect()->route('submissions.index');
    }

    /**
     * Remove the specified submission from storage.
     * 
     * Students can delete their own submissions before deadline.
     * Teachers and admins can delete any submission.
     * 
     * @param  \App\Models\Submission  $submission The submission to delete
     * @return \Illuminate\Http\RedirectResponse Redirect to submissions list
     */
    public function destroy(Submission $submission)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $submission->load('project');

        // Check permissions
        if ($user->isStudent()) {
            if ($submission->student_id !== $user->id) {
                return redirect()->route('submissions.index')
                    ->with('error', 'You do not have permission to delete this submission.');
            }

            if ($submission->project->isPastDeadline()) {
                return redirect()->route('submissions.show', $submission)
                    ->with('error', 'The deadline has passed. You cannot delete your submission.');
            }
        } elseif ($user->isTeacher() && $submission->project->assigned_by !== $user->id) {
            return redirect()->route('submissions.index')
                ->with('error', 'You do not have permission to delete this submission.');
        }

        // Delete the file
        if ($submission->submitted_file) {
            Storage::disk('public')->delete($submission->submitted_file);
        }

        // Delete the submission
        $submission->delete();

        return redirect()->route('submissions.index')
            ->with('success', 'Submission deleted successfully!');
    }

    /**
     * Download the submitted file.
     * 
     * Allows teachers and admins to download student submission files.
     * 
     * @param  \App\Models\Submission  $submission The submission to download
     * @return \Symfony\Component\HttpFoundation\StreamedResponse File download response
     */
    public function download(Submission $submission)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Check permissions
        if ($user->isStudent() && $submission->student_id !== $user->id) {
            return redirect()->route('submissions.index')
                ->with('error', 'You do not have permission to download this file.');
        }

        if ($user->isTeacher() && $submission->project->assigned_by !== $user->id) {
            return redirect()->route('submissions.index')
                ->with('error', 'You do not have permission to download this file.');
        }

        if (!$submission->submitted_file || !Storage::disk('public')->exists($submission->submitted_file)) {
            return redirect()->route('submissions.show', $submission)
                ->with('error', 'File not found.');
        }

        // Return file download
        $filePath = Storage::disk('public')->path($submission->submitted_file);
        $fileName = 'submission_' . $submission->id . '_' . $submission->student->name . '.' . pathinfo($submission->submitted_file, PATHINFO_EXTENSION);

        return response()->download($filePath, $fileName);
    }
}