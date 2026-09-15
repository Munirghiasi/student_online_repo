@extends('layouts.bootstrap')

@section('title', 'Manage Projects')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-0"><i class="bi bi-folder me-2"></i>Manage Projects</h2>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Teacher</th>
                                <th>Deadline</th>
                                <th>Submissions</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($projects as $project)
                                <tr>
                                    <td><strong>{{ $project->title }}</strong></td>
                                    <td>{{ $project->teacher->name }}</td>
                                    <td>{{ $project->deadline->format('M d, Y H:i') }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $project->submissions_count }} submissions</span>
                                    </td>
                                    <td>
                                        @if($project->isPastDeadline())
                                            <span class="badge bg-secondary">Closed</span>
                                        @else
                                            <span class="badge bg-success">Active</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{-- Admin can only view projects, not edit or delete --}}
                                        <a href="{{ route('projects.show', ['project' => $project->id]) }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $projects->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

