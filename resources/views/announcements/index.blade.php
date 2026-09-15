@extends('layouts.bootstrap')

@section('title', 'Announcements')

@section('content')
@php use Illuminate\Support\Str; @endphp
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="mb-1 fw-bold text-dark">
                <i class="bi bi-megaphone me-2 text-primary"></i>Your Announcements
            </h2>
            <p class="text-muted mb-0">Post updates for your students or fellow educators.</p>
        </div>
        <a href="{{ route('teacher.announcements.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Create announcement
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Audience</th>
                        <th>Published</th>
                        <th>Expires</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($announcements as $announcement)
                        @php
                            $isExpired = $announcement->expires_at && $announcement->expires_at->isPast();
                            $isScheduled = $announcement->published_at && $announcement->published_at->isFuture();
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $announcement->title }}</strong>
                                <p class="text-muted small mb-0">
                                    {{ Str::limit(strip_tags($announcement->body), 90) }}
                                </p>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary text-capitalize">
                                    {{ $announcement->audience }}
                                </span>
                            </td>
                            <td>
                                {{ $announcement->published_at ? $announcement->published_at->format('M d, Y H:i') : '—' }}
                            </td>
                            <td>
                                {{ $announcement->expires_at ? $announcement->expires_at->format('M d, Y H:i') : '—' }}
                            </td>
                            <td>
                                @if($isExpired)
                                    <span class="badge bg-secondary">Expired</span>
                                @elseif($isScheduled)
                                    <span class="badge bg-warning text-dark">Scheduled</span>
                                @else
                                    <span class="badge bg-success">Active</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('teacher.announcements.edit', $announcement) }}" class="btn btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('teacher.announcements.destroy', $announcement) }}" method="POST" onsubmit="return confirm('Delete this announcement?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-chat-square-text display-5 d-block mb-3"></i>
                                You have not posted any announcements yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $announcements->links() }}
        </div>
    </div>
</div>
@endsection

