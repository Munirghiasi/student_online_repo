@extends('layouts.bootstrap')

@section('title', 'Manage Submissions')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-0"><i class="bi bi-file-earmark-arrow-up me-2"></i>Manage Submissions</h2>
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
                                <th>Project</th>
                                <th>Student</th>
                                <th>Teacher</th>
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
                                    <td>{{ $submission->student->name }}</td>
                                    <td>{{ $submission->project->teacher->name }}</td>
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
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Beautiful Pagination -->
                @if($submissions->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted">
                        Showing {{ $submissions->firstItem() }} to {{ $submissions->lastItem() }} of {{ $submissions->total() }} submissions
                    </div>
                    <nav aria-label="Submission pagination">
                        <ul class="pagination mb-0">
                            {{-- Previous Page Link --}}
                            <li class="page-item {{ $submissions->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $submissions->previousPageUrl() }}" aria-label="Previous">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            </li>

                            {{-- Pagination Elements --}}
                            @foreach ($submissions->getUrlRange(1, $submissions->lastPage()) as $page => $url)
                                @if($page == $submissions->currentPage())
                                    <li class="page-item active">
                                        <span class="page-link">{{ $page }}</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endif
                            @endforeach

                            {{-- Next Page Link --}}
                            <li class="page-item {{ !$submissions->hasMorePages() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $submissions->nextPageUrl() }}" aria-label="Next">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.pagination .page-link {
    border: 1px solid #dee2e6;
    color: #667eea;
    font-weight: 500;
    transition: all 0.3s ease;
}

.pagination .page-link:hover {
    background-color: #667eea;
    border-color: #667eea;
    color: white;
    transform: translateY(-1px);
}

.pagination .page-item.active .page-link {
    background-color: #667eea;
    border-color: #667eea;
    color: white;
}

.pagination .page-item.disabled .page-link {
    color: #6c757d;
    pointer-events: none;
    background-color: #f8f9fa;
}

.pagination .page-link i {
    font-size: 0.875rem;
}
</style>
@endsection