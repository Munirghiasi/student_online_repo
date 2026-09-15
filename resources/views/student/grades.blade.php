@extends('layouts.bootstrap')

@section('title', 'My Grades')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mb-0"><i class="bi bi-star me-2"></i>My Grades</h2>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>
    </div>
</div>

<!-- Performance Overview Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm text-center" style="border-left: 4px solid #667eea;">
            <div class="card-body">
                <h6 class="text-muted mb-2">Average Grade</h6>
                <h2 class="fw-bold text-primary mb-0">{{ number_format($average_grade, 1) }}%</h2>
                <small class="text-muted">Overall Performance</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm text-center" style="border-left: 4px solid #38b2ac;">
            <div class="card-body">
                <h6 class="text-muted mb-2">Total Submissions</h6>
                <h2 class="fw-bold text-success mb-0">{{ $total_submissions }}</h2>
                <small class="text-muted">All Projects</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm text-center" style="border-left: 4px solid #9f7aea;">
            <div class="card-body">
                <h6 class="text-muted mb-2">Graded</h6>
                <h2 class="fw-bold text-info mb-0">{{ $graded_count }}</h2>
                <small class="text-muted">Completed</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm text-center" style="border-left: 4px solid #ed8936;">
            <div class="card-body">
                <h6 class="text-muted mb-2">Pending</h6>
                <h2 class="fw-bold text-warning mb-0">{{ $pending_count }}</h2>
                <small class="text-muted">Awaiting Grade</small>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-pie-chart me-2 text-primary"></i>Grade Distribution
                </h5>
            </div>
            <div class="card-body">
                <canvas id="gradeDistributionChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-line-chart me-2 text-success"></i>Performance Trend
                </h5>
            </div>
            <div class="card-body">
                <canvas id="performanceChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Grades Timeline -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-clock-history me-2 text-info"></i>Grades Timeline
                </h5>
            </div>
            <div class="card-body">
                @if($graded_submissions->count() > 0)
                    <div class="timeline-grades">
                        @foreach($graded_submissions as $submission)
                            <div class="timeline-item-grade mb-4">
                                <div class="row align-items-center">
                                    <div class="col-md-2 text-center">
                                        <div class="grade-circle {{ $submission->grade >= 90 ? 'grade-a' : ($submission->grade >= 80 ? 'grade-b' : ($submission->grade >= 70 ? 'grade-c' : ($submission->grade >= 60 ? 'grade-d' : 'grade-f'))) }}">
                                            <h3 class="mb-0 fw-bold">{{ number_format($submission->grade, 0) }}%</h3>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <h6 class="fw-semibold mb-1">{{ $submission->project->title }}</h6>
                                        @if($submission->feedback)
                                            <p class="text-muted small mb-1">{{ Str::limit($submission->feedback, 100) }}</p>
                                        @endif
                                        <small class="text-muted">
                                            <i class="bi bi-calendar me-1"></i>
                                            Graded {{ $submission->updated_at->diffForHumans() }}
                                        </small>
                                    </div>
                                    <div class="col-md-3 text-md-end">
                                        <a href="{{ route('submissions.show', $submission) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i>View Details
                                        </a>
                                    </div>
                                </div>
                                @if(!$loop->last)
                                    <hr class="my-3">
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox display-4 text-muted mb-3"></i>
                        <h5 class="text-muted">No Grades Yet</h5>
                        <p class="text-muted mb-0">Your graded submissions will appear here.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.grade-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    color: white;
    font-size: 1.2rem;
}

.grade-a { background: linear-gradient(135deg, #48bb78, #38a169); }
.grade-b { background: linear-gradient(135deg, #4299e1, #3182ce); }
.grade-c { background: linear-gradient(135deg, #ed8936, #dd6b20); }
.grade-d { background: linear-gradient(135deg, #f56565, #e53e3e); }
.grade-f { background: linear-gradient(135deg, #c53030, #9b2c2c); }

.timeline-item-grade {
    transition: transform 0.2s ease;
}

.timeline-item-grade:hover {
    transform: translateX(5px);
}
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Grade Distribution Chart
    const gradeDistCtx = document.getElementById('gradeDistributionChart');
    if (gradeDistCtx) {
        new Chart(gradeDistCtx, {
            type: 'doughnut',
            data: {
                labels: ['A (90-100%)', 'B (80-89%)', 'C (70-79%)', 'D (60-69%)', 'F (<60%)'],
                datasets: [{
                    data: [
                        {{ $grade_distribution['A'] }},
                        {{ $grade_distribution['B'] }},
                        {{ $grade_distribution['C'] }},
                        {{ $grade_distribution['D'] }},
                        {{ $grade_distribution['F'] }}
                    ],
                    backgroundColor: [
                        'rgba(72, 187, 120, 0.8)',
                        'rgba(66, 153, 225, 0.8)',
                        'rgba(237, 137, 54, 0.8)',
                        'rgba(245, 101, 101, 0.8)',
                        'rgba(197, 48, 48, 0.8)'
                    ],
                    borderColor: [
                        'rgba(72, 187, 120, 1)',
                        'rgba(66, 153, 225, 1)',
                        'rgba(237, 137, 54, 1)',
                        'rgba(245, 101, 101, 1)',
                        'rgba(197, 48, 48, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Performance Trend Chart
    const performanceCtx = document.getElementById('performanceChart');
    if (performanceCtx) {
        const grades = {!! json_encode($graded_submissions->pluck('grade')->reverse()->values()) !!};
        const labels = {!! json_encode($graded_submissions->pluck('project.title')->reverse()->values()) !!};
        
        new Chart(performanceCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Grade (%)',
                    data: grades,
                    borderColor: 'rgba(66, 153, 225, 1)',
                    backgroundColor: 'rgba(66, 153, 225, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Average',
                    data: Array(grades.length).fill({{ number_format($average_grade, 1) }}),
                    borderColor: 'rgba(237, 137, 54, 1)',
                    borderWidth: 2,
                    borderDash: [5, 5],
                    fill: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                }
            }
        });
    }
});
</script>
@endpush
@endsection

