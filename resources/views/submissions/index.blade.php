@extends('layouts.bootstrap')

@section('title', 'Submissions')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-0"><i class="bi bi-file-earmark-arrow-up me-2"></i>Submissions</h2>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                @if($submissions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Project</th>
                                    @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
                                        <th>Student</th>
                                    @endif
                                    <th>Submitted At</th>
                                    <th>Grade</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($submissions as $submission)
                                    <tr>
                                        <td>{{ $submission->project->title }}</td>
                                        @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
                                            <td>{{ $submission->student->name }}</td>
                                        @endif
                                        <td>{{ $submission->submitted_at->format('M d, Y H:i') }}</td>
                                        <td>
                                            @if($submission->isGraded())
                                                <span class="badge bg-success">{{ $submission->grade }}%</span>
                                            @else
                                                <span class="badge bg-warning">Not Graded</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($submission->isGraded())
                                                <span class="badge bg-info">Graded</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('submissions.show', $submission) }}" class="btn btn-sm btn-primary">
                                                <i class="bi bi-eye"></i> View
                                            </a>
                                            @if((auth()->user()->isTeacher() || auth()->user()->isAdmin()) && !$submission->isGraded())
                                                <a href="{{ route('submissions.edit', $submission) }}" class="btn btn-sm btn-success">
                                                    <i class="bi bi-star"></i> Grade
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>No submissions found.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

