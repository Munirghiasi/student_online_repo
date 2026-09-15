@extends('layouts.bootstrap')

@section('title', 'My Analytics')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="mb-1 fw-bold text-dark">
                <i class="bi bi-graph-up-arrow me-2 text-primary"></i>My Class Analytics
            </h2>
            <p class="text-muted mb-0">Engagement and performance across your projects.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Avg. hours before submission</p>
                <h3 class="fw-bold {{ $avgHoursBefore < 0 ? 'text-danger' : 'text-success' }}">
                    {{ $avgHoursBefore }}h
                </h3>
                <small class="text-muted">Positive = early; Negative = late</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Avg. grading latency</p>
                <h3 class="fw-bold text-primary">{{ $gradingLatencyHours }}h</h3>
                <small class="text-muted">Average time to grade after submission</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-2">
                <h6 class="mb-0 fw-bold"><i class="bi bi-people me-2 text-warning"></i>Struggling Students</h6>
            </div>
            <div class="card-body">
                @if($strugglers->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($strugglers as $s)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ optional($s->student)->name ?? 'Student #'.$s->student_id }}</span>
                                <span class="badge bg-danger">{{ number_format($s->avg_grade, 1) }}%</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-center text-muted py-2">
                        <small>No strugglers detected.</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-graph-up me-2 text-primary"></i>Login Frequency (Platform)</h6>
            </div>
            <div class="card-body">
                <canvas id="loginChart" height="140"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-activity me-2 text-success"></i>Grade Trend (Recent)</h6>
            </div>
            <div class="card-body">
                <canvas id="gradeChart" height="140"></canvas>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const loginCtx = document.getElementById('loginChart');
    if (loginCtx) {
        new Chart(loginCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($loginLabels) !!},
                datasets: [{
                    label: 'Logins',
                    data: {!! json_encode($loginCounts) !!},
                    backgroundColor: 'rgba(59, 130, 246, 0.6)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    const gradeCtx = document.getElementById('gradeChart');
    if (gradeCtx) {
        new Chart(gradeCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($gradeLabels) !!},
                datasets: [{
                    label: 'Grade (%)',
                    data: {!! json_encode($gradeValues) !!},
                    borderColor: 'rgba(16, 185, 129, 1)',
                    backgroundColor: 'rgba(16, 185, 129, 0.15)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, max: 100 }
                },
                plugins: { legend: { display: false } }
            }
        });
    }
});
</script>
@endpush
@endsection

