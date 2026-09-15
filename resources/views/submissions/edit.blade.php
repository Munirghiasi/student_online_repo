@extends('layouts.bootstrap')

@section('title', 'Edit Submission')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Submission</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Project:</strong> {{ $submission->project->title }}<br>
                    <strong>Deadline:</strong> {{ $submission->project->deadline->format('F d, Y \a\t H:i') }}
                </div>

                <form method="POST" action="{{ route('submissions.update', $submission) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="submitted_file" class="form-label">Upload New File (Optional)</label>
                        <input type="file" class="form-control @error('submitted_file') is-invalid @enderror" 
                               id="submitted_file" name="submitted_file">
                        @error('submitted_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Leave empty to keep current file. Max 20MB.</small>
                    </div>

                    <div class="mb-3">
                        <label for="submission_text" class="form-label">Description</label>
                        <textarea class="form-control @error('submission_text') is-invalid @enderror" 
                                  id="submission_text" name="submission_text" rows="4">{{ old('submission_text', $submission->submission_text) }}</textarea>
                        @error('submission_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('submissions.show', $submission) }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Update Submission
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

