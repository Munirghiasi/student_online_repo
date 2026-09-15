@extends('layouts.bootstrap')

@section('title', 'Admin Control Panel')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="bi bi-speedometer2 text-primary me-2"></i>Control Center
            </h2>
            <p class="text-muted mb-0">
                Centralised view of administrative operations, recent activity, and platform health.
            </p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end">
                <small class="text-muted d-block">Last synced</small>
                <span class="badge bg-light text-dark">
                    <i class="bi bi-clock-history me-1"></i>{{ now()->format('M j, g:i A') }}
                </span>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">
                <i class="bi bi-bar-chart-line me-1"></i>View analytics dashboard
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Total Users</h6>
                        <h3 class="fw-bold mb-0">{{ $stats['total_users'] }}</h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary p-2 rounded">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                </div>
                <p class="text-muted small mt-3 mb-0">
                    {{ $stats['total_teachers'] }} teachers • {{ $stats['total_students'] }} students
                </p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Active Projects</h6>
                        <h3 class="fw-bold mb-0">{{ $stats['total_projects'] }}</h3>
                    </div>
                    <div class="bg-info bg-opacity-10 text-info p-2 rounded">
                        <i class="bi bi-kanban fs-3"></i>
                    </div>
                </div>
                <p class="text-muted small mt-3 mb-0">
                    Track assignments created by teachers across all departments.
                </p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Submissions</h6>
                        <h3 class="fw-bold mb-0">{{ $stats['total_submissions'] }}</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success p-2 rounded">
                        <i class="bi bi-arrow-up-right-square fs-3"></i>
                    </div>
                </div>
                <p class="text-muted small mt-3 mb-0">
                    {{ $stats['graded_submissions'] }} graded • {{ $stats['pending_submissions'] }} pending review
                </p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Action Queue</h6>
                        <h3 class="fw-bold mb-0">
                            {{ $stats['pending_submissions'] > 0 ? $stats['pending_submissions'] : 'All clear' }}
                        </h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning p-2 rounded">
                        <i class="bi bi-flag fs-3"></i>
                    </div>
                </div>
                <p class="text-muted small mt-3 mb-0">
                    Monitor outstanding grading tasks and follow up with responsible teachers.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-journal-text me-2 text-primary"></i>Administrative Checklist
                </h5>
                <a href="{{ route('admin.settings') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-gear me-1"></i>Update settings
                </a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 rounded border h-100">
                            <h6 class="fw-semibold mb-2"><i class="bi bi-person-plus me-2 text-primary"></i>User Management</h6>
                            <p class="text-muted small mb-3">
                                Review new registrations and ensure user roles align with faculty assignments.
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('admin.users') }}" class="btn btn-sm btn-primary">
                                    Manage users
                                </a>
                                <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-outline-primary">
                                    Invite account
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded border h-100">
                            <h6 class="fw-semibold mb-2"><i class="bi bi-kanban me-2 text-success"></i>Project Oversight</h6>
                            <p class="text-muted small mb-3">
                                Audit ongoing projects and verify deadlines are synchronised with the academic calendar.
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('admin.projects') }}" class="btn btn-sm btn-success">
                                    Project directory
                                </a>
                                <a href="{{ route('admin.analytics') }}" class="btn btn-sm btn-outline-success">
                                    View analytics
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded border h-100">
                            <h6 class="fw-semibold mb-2"><i class="bi bi-bell me-2 text-warning"></i>Notifications & Alerts</h6>
                            <p class="text-muted small mb-3">
                                Configure announcement feeds and ensure important updates reach the entire platform.
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('admin.reports') }}" class="btn btn-sm btn-warning text-white">
                                    System reports
                                </a>
                                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-warning">
                                    Review announcements
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded border h-100">
                            <h6 class="fw-semibold mb-2"><i class="bi bi-hdd-network me-2 text-info"></i>Platform Health</h6>
                            <p class="text-muted small mb-3">
                                Perform routine checks: storage capacity, login activity, and pending maintenance items.
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('admin.analytics') }}" class="btn btn-sm btn-info text-white">
                                    Engagement metrics
                                </a>
                                <a href="{{ route('admin.settings') }}" class="btn btn-sm btn-outline-info">
                                    Maintenance mode
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-activity me-2 text-danger"></i>Status Alerts
                </h5>
                <span class="badge {{ $stats['pending_submissions'] > 0 ? 'bg-danger' : 'bg-success' }} text-uppercase">
                    {{ $stats['pending_submissions'] > 0 ? 'Attention needed' : 'All clear' }}
                </span>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item border-0 px-0 d-flex align-items-start gap-3">
                        <div class="bg-danger bg-opacity-10 text-danger p-2 rounded">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <div>
                            <h6 class="fw-semibold mb-1">Pending grading</h6>
                            <p class="text-muted small mb-0">
                                {{ $stats['pending_submissions'] }} submissions are awaiting review. Consider notifying responsible instructors.
                            </p>
                        </div>
                    </li>
                    <li class="list-group-item border-0 px-0 d-flex align-items-start gap-3">
                        <div class="bg-primary bg-opacity-10 text-primary p-2 rounded">
                            <i class="bi bi-people"></i>
                        </div>
                        <div>
                            <h6 class="fw-semibold mb-1">New registrations</h6>
                            <p class="text-muted small mb-0">
                                Ensure recent users have verified contact details and correct departmental assignments.
                            </p>
                        </div>
                    </li>
                    <li class="list-group-item border-0 px-0 d-flex align-items-start gap-3">
                        <div class="bg-success bg-opacity-10 text-success p-2 rounded">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div>
                            <h6 class="fw-semibold mb-1">System integrity</h6>
                            <p class="text-muted small mb-0">
                                Authentication, storage, and queue services are operating within normal parameters.
                            </p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-clock-history me-2 text-primary"></i>Latest Platform Activity</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-lg-4">
                        <h6 class="text-muted text-uppercase small mb-3">New Accounts</h6>
                        <div class="list-group list-group-flush">
                            @forelse($recent_users as $user)
                                <div class="list-group-item border-0 px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong>{{ $user->name }}</strong>
                                            <p class="mb-1 text-muted small">{{ $user->email }}</p>
                                            <span class="badge bg-light text-dark text-capitalize">{{ $user->role }}</span>
                                        </div>
                                        <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">No recent user registrations.</p>
                            @endforelse
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <h6 class="text-muted text-uppercase small mb-3">Recent Projects</h6>
                        <div class="list-group list-group-flush">
                            @forelse($recent_projects as $project)
                                <div class="list-group-item border-0 px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong>{{ $project->title }}</strong>
                                            <p class="mb-1 text-muted small">
                                                <i class="bi bi-person me-1"></i>{{ optional($project->teacher)->name ?? 'Unknown' }}
                                            </p>
                                            <span class="badge {{ $project->deadline && $project->deadline->isPast() ? 'bg-secondary' : 'bg-success' }}">
                                                {{ $project->deadline && $project->deadline->isPast() ? 'Closed' : 'Active' }}
                                            </span>
                                        </div>
                                        <small class="text-muted">{{ $project->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">No projects created recently.</p>
                            @endforelse
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <h6 class="text-muted text-uppercase small mb-3">Latest Submissions</h6>
                        <div class="list-group list-group-flush">
                            @forelse($recent_submissions as $submission)
                                <div class="list-group-item border-0 px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong>{{ $submission->student->name }}</strong>
                                            <p class="mb-1 text-muted small">{{ $submission->project->title }}</p>
                                            <span class="badge {{ $submission->isGraded() ? 'bg-info' : 'bg-warning text-dark' }}">
                                                {{ $submission->isGraded() ? 'Graded' : 'Awaiting grade' }}
                                            </span>
                                        </div>
                                        <small class="text-muted">{{ $submission->submitted_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">No submissions recorded in the last few days.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
}
</style>
@endsection
