@extends('layouts.bootstrap')

@section('title', 'Edit Announcement')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Announcement</h4>
                <a href="{{ route('teacher.announcements.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('teacher.announcements.update', $announcement) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold text-dark">Title</label>
                        <input type="text"
                               id="title"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $announcement->title) }}"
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
                            <option value="all" {{ old('audience', $announcement->audience) === 'all' ? 'selected' : '' }}>All users</option>
                            <option value="students" {{ old('audience', $announcement->audience) === 'students' ? 'selected' : '' }}>Students</option>
                            <option value="teachers" {{ old('audience', $announcement->audience) === 'teachers' ? 'selected' : '' }}>Teachers</option>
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
                                  required>{{ old('body', $announcement->body) }}</textarea>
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
                               value="{{ old('expires_at', optional($announcement->expires_at)->format('Y-m-d\TH:i')) }}">
                        @error('expires_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('teacher.announcements.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Update announcement
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

