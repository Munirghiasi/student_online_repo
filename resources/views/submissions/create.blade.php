@extends('layouts.bootstrap')

@section('title', 'Submit Project')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="bi bi-upload me-2"></i>Submit Your Work</h4>
                </div>
                <div class="card-body">
                    @php
                        $projectId = optional($project)->id;
                        $projectTitle = optional($project)->title ?? 'Unknown Project';
                        $projectDeadline = null;

                        if ($project && $project->deadline) {
                            try {
                                $projectDeadline = \Illuminate\Support\Carbon::parse($project->deadline);
                            } catch (\Exception $e) {
                                $projectDeadline = null;
                            }
                        }
                    @endphp

                    <div class="alert alert-info">
                        <strong>Project:</strong> {{ $projectTitle }}<br>
                        <strong>Deadline:</strong>
                        {{ $projectDeadline ? $projectDeadline->format('F d, Y \a\t H:i') : 'Not specified' }}
                    </div>

                    <form method="POST"
                        action="{{ $projectId ? route('submissions.store', ['project' => $projectId]) : '#' }}"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="submitted_file" class="form-label">Upload File <span
                                    class="text-danger">*</span></label>
                            <input type="file" class="form-control @error('submitted_file') is-invalid @enderror"
                                id="submitted_file" name="submitted_file" required accept=".pdf,.doc,.docx,.zip,.rar">
                            @error('submitted_file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Max 20MB. Allowed: PDF, DOC, DOCX, ZIP, RAR</small>

                            <!-- File Preview -->
                            <div id="filePreview" class="mt-3" style="display: none;">
                                <div class="card border">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="bi bi-file-earmark display-4 text-primary" id="fileIcon"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1" id="fileName">No file selected</h6>
                                                <small class="text-muted" id="fileSize">0 KB</small>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-outline-danger" id="removeFile">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="submission_text" class="form-label">Description (Optional)</label>
                            <textarea class="form-control @error('submission_text') is-invalid @enderror" id="submission_text"
                                name="submission_text" rows="4" placeholder="Describe what you did in this project...">{{ old('submission_text') }}</textarea>
                            @error('submission_text')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            @if ($projectId)
                                <a href="{{ route('projects.show', ['project' => $projectId]) }}"
                                    class="btn btn-secondary">Cancel</a>
                            @else
                                <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
                            @endif
                            <button type="submit" class="btn btn-success" {{ $projectId ? '' : 'disabled' }}>
                                <i class="bi bi-upload me-2"></i>Submit Work
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const fileInput = document.getElementById('submitted_file');
                const filePreview = document.getElementById('filePreview');
                const fileName = document.getElementById('fileName');
                const fileSize = document.getElementById('fileSize');
                const fileIcon = document.getElementById('fileIcon');
                const removeFileBtn = document.getElementById('removeFile');

                // File type icons mapping
                const fileIcons = {
                    'pdf': 'bi-file-earmark-pdf',
                    'doc': 'bi-file-earmark-word',
                    'docx': 'bi-file-earmark-word',
                    'zip': 'bi-file-earmark-zip',
                    'rar': 'bi-file-earmark-zip'
                };

                // Format file size
                function formatFileSize(bytes) {
                    if (bytes === 0) return '0 Bytes';
                    const k = 1024;
                    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                    const i = Math.floor(Math.log(bytes) / Math.log(k));
                    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
                }

                // Get file extension
                function getFileExtension(filename) {
                    return filename.split('.').pop().toLowerCase();
                }

                // Update preview
                function updatePreview(file) {
                    if (file) {
                        const extension = getFileExtension(file.name);
                        const iconClass = fileIcons[extension] || 'bi-file-earmark';

                        fileName.textContent = file.name;
                        fileSize.textContent = formatFileSize(file.size);
                        fileIcon.className = 'bi ' + iconClass + ' display-4 text-primary';
                        filePreview.style.display = 'block';

                        // Show warning if file is too large
                        if (file.size > 20 * 1024 * 1024) {
                            fileSize.innerHTML = '<span class="text-danger">' + formatFileSize(file.size) +
                                ' (Exceeds 20MB limit!)</span>';
                        }
                    } else {
                        filePreview.style.display = 'none';
                    }
                }

                // File input change event
                fileInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    updatePreview(file);
                });

                // Remove file button
                removeFileBtn.addEventListener('click', function() {
                    fileInput.value = '';
                    updatePreview(null);
                });

                // Show toast notification on successful submission
                @if (session('success'))
                    if (typeof showToast === 'function') {
                        showToast('{{ session('success') }}', 'success');
                    }
                @endif
            });
        </script>
    @endpush
@endsection
