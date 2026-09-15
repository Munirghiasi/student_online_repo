@extends('layouts.bootstrap')

@section('title', 'Grade Submission')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="bi bi-star me-2"></i>Grade Submission</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Project:</strong> {{ $submission->project->title }}<br>
                    <strong>Student:</strong> {{ $submission->student->name }}<br>
                    <strong>Submitted:</strong> {{ $submission->submitted_at->format('F d, Y \a\t H:i') }}
                </div>

                <form method="POST" action="{{ route('submissions.update', $submission) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="grade" class="form-label">Grade (0-100) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('grade') is-invalid @enderror" 
                               id="grade" name="grade" value="{{ old('grade', $submission->grade) }}" 
                               min="0" max="100" step="0.01" required>
                        @error('grade')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="feedback" class="form-label">Feedback (Optional)</label>
                        <textarea class="form-control @error('feedback') is-invalid @enderror" 
                                  id="feedback" name="feedback" rows="5" 
                                  placeholder="Provide feedback to the student...">{{ old('feedback', $submission->feedback) }}</textarea>
                        @error('feedback')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('submissions.show', $submission) }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-2"></i>Save Grade
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

