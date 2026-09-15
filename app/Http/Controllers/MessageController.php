<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Project;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Store a new chat message within a project conversation.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Project  $project
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, Project $project)
    {
        $user = $request->user();

        // Only the assigned teacher, admins, or any student can post in the project room
        $isTeacherOwner = $user->isTeacher() && $project->assigned_by === $user->id;
        $canPost = $user->isAdmin() || $isTeacherOwner || $user->isStudent();

        if (! $canPost) {
            return redirect()
                ->route('projects.show', $project)
                ->with('error', 'You are not allowed to post messages for this project.');
        }

        $validated = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        Message::create([
            'project_id' => $project->id,
            'sender_id' => $user->id,
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Message posted successfully.');
    }
}
