@extends('layouts.bootstrap')

@section('title', 'Create Announcement')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-megaphone text-primary me-2"></i>New Announcement</h4>
                <a href="{{ route('teacher.announcements.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('teacher.announcements.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold text-dark">Title</label>
                        <input type="text"
                               id="title"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               placeholder="e.g. Deadline extended for Final Project"
                               value="{{ old('title') }}"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="audience" class="form-label fw-semibold text-dark">Audience</label>
                        <select id="audience"
                                name="audience"
                                class="form-select @error('audience') is-invalid @enderror"
                                required>
                            <option value="all" {{ old('audience') === 'all' ? 'selected' : '' }}>All users</option>
                            <option value="students" {{ old('audience') === 'students' ? 'selected' : '' }}>Students</option>
                            <option value="teachers" {{ old('audience') === 'teachers' ? 'selected' : '' }}>Teachers</option>
                        </select>
                        @error('audience')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="body" class="form-label fw-semibold text-dark">Announcement</label>
                        <textarea id="body"
                                  name="body"
                                  rows="6"
                                  class="form-control @error('body') is-invalid @enderror"
                                  placeholder="Include all relevant information, dates, and context."
                                  required>{{ old('body') }}</textarea>
                        @error('body')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="expires_at" class="form-label fw-semibold text-dark">Expires On (optional)</label>
                        <input type="datetime-local"
                               id="expires_at"
                               name="expires_at"
                               class="form-control @error('expires_at') is-invalid @enderror"
                               value="{{ old('expires_at') }}">
                        @error('expires_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Leave blank to keep the announcement visible indefinitely.</small>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('teacher.announcements.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send-fill me-1"></i>Publish now
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

