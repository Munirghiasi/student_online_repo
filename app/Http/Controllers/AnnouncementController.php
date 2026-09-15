<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of the teacher's announcements.
     */
    public function index(Request $request)
    {
        $announcements = $request->user()
            ->announcements()
            ->latest()
            ->paginate(10);

        return view('announcements.index', compact('announcements'));
    }

    /**
     * Show the form for creating a new announcement.
     */
    public function create()
    {
        return view('announcements.create');
    }

    /**
     * Store a newly created announcement in storage.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if (! $user->isTeacher() && ! $user->isAdmin()) {
            return redirect()->route('teacher.announcements.index')
                ->with('error', 'Only teachers or administrators may publish announcements.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'audience' => 'required|in:all,teachers,students',
            'expires_at' => 'nullable|date|after:now',
        ]);

        Announcement::create([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'audience' => $validated['audience'],
            'created_by' => $user->id,
            'published_at' => now(),
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return redirect()->route('teacher.announcements.index')
            ->with('success', 'Announcement published successfully.');
    }

    /**
     * Show the form for editing the specified announcement.
     */
    public function edit(Announcement $announcement, Request $request)
    {
        $user = $request->user();

        if ($announcement->created_by !== $user->id && ! $user->isAdmin()) {
            return redirect()->route('teacher.announcements.index')
                ->with('error', 'You do not have permission to edit this announcement.');
        }

        return view('announcements.edit', compact('announcement'));
    }

    /**
     * Update the specified announcement in storage.
     */
    public function update(Request $request, Announcement $announcement)
    {
        $user = $request->user();

        if ($announcement->created_by !== $user->id && ! $user->isAdmin()) {
            return redirect()->route('teacher.announcements.index')
                ->with('error', 'You do not have permission to update this announcement.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'audience' => 'required|in:all,teachers,students',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $announcement->update([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'audience' => $validated['audience'],
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return redirect()->route('teacher.announcements.index')
            ->with('success', 'Announcement updated successfully.');
    }

    /**
     * Remove the specified announcement from storage.
     */
    public function destroy(Announcement $announcement, Request $request)
    {
        $user = $request->user();

        if ($announcement->created_by !== $user->id && ! $user->isAdmin()) {
            return redirect()->route('teacher.announcements.index')
                ->with('error', 'You do not have permission to delete this announcement.');
        }

        $announcement->delete();

        return redirect()->route('teacher.announcements.index')
            ->with('success', 'Announcement deleted successfully.');
    }
}
