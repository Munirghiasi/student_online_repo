@extends('layouts.bootstrap')

@section('title', 'System Reports')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="mb-1 fw-bold text-dark">
                <i class="bi bi-graph-up-arrow me-2 text-primary"></i>System Reports
            </h2>
            <p class="text-muted mb-0">High-level overview of platform activity and engagement</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-speedometer2 me-2"></i>Admin Dashboard
            </a>
            <button class="btn btn-outline-secondary" onclick="window.print()">
                <i class="bi bi-printer me-2"></i>Print Snapshot
            </button>
        </div>
    </div>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #4C6EF5;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1">Total Users</p>
                        <h3 class="fw-bold text-dark mb-0">{{ number_format($totals['users']) }}</h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-2 rounded-circle">
                        <i class="bi bi-people text-primary fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #10B981;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1">Total Projects</p>
                        <h3 class="fw-bold text-dark mb-0">{{ number_format($totals['projects']) }}</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-2 rounded-circle">
                        <i class="bi bi-folder text-success fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #F59E0B;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1">Total Submissions</p>
                        <h3 class="fw-bold text-dark mb-0">{{ number_format($totals['submissions']) }}</h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-2 rounded-circle">
                        <i class="bi bi-file-earmark-arrow-up text-warning fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #EC4899;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1">Graded Submissions</p>
                        <h3 class="fw-bold text-dark mb-0">{{ $totals['graded_percentage'] }}%</h3>
                        <small class="text-muted">of all submissions</small>
                    </div>
                    <div class="bg-danger bg-opacity-10 p-2 rounded-circle">
                        <i class="bi bi-clipboard-check text-danger fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-activity me-2 text-primary"></i>Submission Trend (Last 14 Days)
                    </h5>
                </div>
            </div>
            <div class="card-body">
                <canvas id="submissionTrendChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-pie-chart me-2 text-success"></i>User Role Breakdown
                </h5>
            </div>
            <div class="card-body">
                <canvas id="roleBreakdownChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tables Row -->
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-award me-2 text-warning"></i>Top Performing Teachers
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Teacher</th>
                                <th class="text-center">Projects Assigned</th>
                                <th class="text-center">Students Engaged</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topTeachers as $teacher)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: 600;">
                                                {{ strtoupper(substr($teacher->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <strong>{{ $teacher->name }}</strong>
                                                <p class="text-muted small mb-0">{{ $teacher->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                            {{ $teacher->assigned_projects_count }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        {{ $teacher->engaged_students }}
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('projects.index') }}?teacher={{ $teacher->id }}" class="btn btn-outline-primary btn-sm">
                                            View Projects
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        No teacher activity recorded yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-speedometer2 me-2 text-danger"></i>Grading Efficiency
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-4">
                    <div class="display-5 fw-bold text-danger me-3">
                        {{ $gradingEfficiency }}h
                    </div>
                    <div>
                        <p class="mb-1 fw-semibold text-dark">Average review time</p>
                        <p class="text-muted mb-0 small">Measured from submission to grade completion.</p>
                    </div>
                </div>

                <div class="alert alert-info border-0 bg-info bg-opacity-10">
                    <div class="d-flex align-items-start">
                        <i class="bi bi-lightbulb me-3 text-info fs-4"></i>
                        <div>
                            <h6 class="fw-semibold mb-1">Efficiency Tip</h6>
                            <p class="mb-1 small">Encourage teachers to grade submissions within 24 hours to keep momentum high.</p>
                            <p class="mb-0 small">Use the upcoming bulk feedback feature to accelerate grading.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h6 class="fw-semibold mb-2">Next actions</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex align-items-center mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Review teachers with backlog
                        </li>
                        <li class="d-flex align-items-center mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Announce grading SLAs to staff
                        </li>
                        <li class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Monitor weekly efficiency trend
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const submissionTrendCtx = document.getElementById('submissionTrendChart');
    if (submissionTrendCtx) {
        new Chart(submissionTrendCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($submissionTrend->pluck('date')->map(fn($date) => \Carbon\Carbon::parse($date)->format('M j'))) !!},
                datasets: [{
                    label: 'Submissions',
                    data: {!! json_encode($submissionTrend->pluck('count')) !!},
                    fill: true,
                    backgroundColor: 'rgba(76, 110, 245, 0.15)',
                    borderColor: '#4C6EF5',
                    borderWidth: 2,
                    tension: 0.35,
                    pointRadius: 4,
                    pointBackgroundColor: '#4C6EF5'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 5
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

    const roleBreakdownCtx = document.getElementById('roleBreakdownChart');
    if (roleBreakdownCtx) {
        new Chart(roleBreakdownCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode(array_map('ucfirst', array_keys($roleBreakdown))) !!},
                datasets: [{
                    data: {!! json_encode(array_values($roleBreakdown)) !!},
                    backgroundColor: ['#4C6EF5', '#22C55E', '#F97316'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
});
</script>
@endpush
@endsection

