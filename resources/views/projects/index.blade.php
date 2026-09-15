@extends('layouts.bootstrap')

@section('title', 'Projects')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h2 class="mb-0"><i class="bi bi-folder me-2"></i>Projects</h2>
        @if(auth()->user() && auth()->user()->isTeacher())
            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Create New Project
            </a>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                {{-- Check if projects exist --}}
                @if(isset($projects) && $projects->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    @if(auth()->user() && auth()->user()->isStudent())
                                        <th>Teacher</th>
                                    @endif
                                    <th>Deadline</th>
                                    @if(auth()->user() && auth()->user()->isTeacher())
                                        <th>Submissions</th>
                                    @endif
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($projects as $project)
                                    @php
                                        $submission = (auth()->user() && auth()->user()->isStudent()) 
                                            ? $project->submissions->first() 
                                            : null;
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $project->title }}</strong></td>

                                        {{-- Teacher name for students --}}
                                        @if(auth()->user() && auth()->user()->isStudent())
                                            <td>{{ optional($project->teacher)->name ?? 'N/A' }}</td>
                                        @endif

                                        {{-- Deadline formatting --}}
                                        <td>
                                            @if($project->deadline)
                                                {{ \Carbon\Carbon::parse($project->deadline)->format('M d, Y H:i') }}
                                            @else
                                                <span class="text-muted">No deadline</span>
                                            @endif
                                        </td>

                                        {{-- Submissions count for teachers --}}
                                        @if(auth()->user() && auth()->user()->isTeacher())
                                            <td>
                                                <span class="badge bg-info">
                                                    {{ $project->submissions_count ?? $project->submissions->count() }} submissions
                                                </span>
                                            </td>
                                        @endif

                                        {{-- Status column --}}
                                        <td>
                                            @if(method_exists($project, 'isPastDeadline') && $project->isPastDeadline())
                                                <span class="badge bg-secondary">Closed</span>
                                            @else
                                                <span class="badge bg-success">Active</span>
                                            @endif

                                            @if(auth()->user() && auth()->user()->isStudent() && $submission)
                                                <span class="badge bg-primary">Submitted</span>
                                            @endif
                                        </td>

                                        {{-- Actions --}}
                                        <td>
                                            <a href="{{ route('projects.show', ['project' => $project->id]) }}" class="btn btn-sm btn-primary">
                                                <i class="bi bi-eye"></i> View
                                            </a>

                                            @if(auth()->user() && auth()->user()->isTeacher() && $project->assigned_by == auth()->id())
                                                <a href="{{ route('projects.edit', ['project' => $project->id]) }}" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle me-2"></i>No projects available.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
