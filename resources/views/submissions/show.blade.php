@extends('layouts.bootstrap')

@section('title', 'Submission Details')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mb-0">Submission Details</h2>
            <a href="{{ route('submissions.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>Back
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-file-earmark me-2"></i>Submission Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Project:</strong>
                    <p class="mt-2">{{ $submission->project->title }}</p>
                </div>
                <div class="mb-3">
                    <strong>Student:</strong>
                    <p class="mt-2">{{ $submission->student->name }}</p>
                </div>
                <div class="mb-3">
                    <strong>Submitted At:</strong>
                    <p class="mt-2">{{ $submission->submitted_at->format('F d, Y \a\t H:i') }}</p>
                </div>
                @if($submission->submission_text)
                    <div class="mb-3">
                        <strong>Description:</strong>
                        <p class="mt-2">{{ $submission->submission_text }}</p>
                    </div>
                @endif
                <div class="mb-3">
                    <strong>Submitted File:</strong>
                    <p class="mt-2">
                        <a href="{{ route('submissions.download', $submission) }}" class="btn btn-primary">
                            <i class="bi bi-download me-1"></i>Download File
                        </a>
                    </p>
                </div>
            </div>
        </div>

        @if($submission->isGraded())
            <div class="card shadow mt-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-star me-2"></i>Grade & Feedback</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Grade:</strong>
                        <h3 class="text-success">{{ $submission->grade }}%</h3>
                    </div>
                    @if($submission->feedback)
                        <div class="mb-3">
                            <strong>Feedback:</strong>
                            <p class="mt-2">{{ $submission->feedback }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @elseif(auth()->user()->isTeacher())
            <div class="card shadow mt-4">
                <div class="card-body text-center">
                    <p class="text-muted">This submission has not been graded yet.</p>
                    <a href="{{ route('submissions.edit', $submission) }}" class="btn btn-success">
                        <i class="bi bi-star me-2"></i>Grade This Submission
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

