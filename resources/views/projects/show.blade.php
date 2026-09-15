@extends('layouts.bootstrap')

@section('title', $project->title)

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0">{{ $project->title }}</h2>
                <p class="text-muted mb-0">Assigned by: {{ $project->teacher->name }}</p>
            </div>
            <div>
                @if(auth()->user()->isTeacher() && $project->assigned_by == auth()->id())
                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Edit
                    </a>
                @endif
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card shadow">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Project Details</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Description:</strong>
                    <p class="mt-2">{{ $project->description }}</p>
                </div>
                <div class="mb-3">
                    <strong>Deadline:</strong>
                    <p class="mt-2">
                        {{ $project->deadline ? $project->deadline->format('F d, Y \a\t H:i') : 'Not specified' }}
                        @if(!$project->isPastDeadline())
                            <span class="badge bg-success ms-2">Active</span>
                        @else
                            <span class="badge bg-danger ms-2">Expired</span>
                        @endif
                    </p>
                </div>
                @if($project->attachment)
                    <div class="mb-3">
                        <strong>Attachment:</strong>
                        <p class="mt-2">
                            <a href="{{ asset('storage/' . $project->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-download me-1"></i>Download Attachment
                            </a>
                        </p>
                    </div>
                @endif
                @if(auth()->user()->isStudent() && !$project->isPastDeadline())
                    @php
                        $mySubmission = $submissions->where('student_id', auth()->id())->first();
                    @endphp
                    @if(!$mySubmission)
                        <div class="mt-4">
                            <a href="{{ route('submissions.create', ['project' => $project->id]) }}" class="btn btn-success btn-lg">
                                <i class="bi bi-upload me-2"></i>Submit Your Work
                            </a>
                        </div>
                    @else
                        <div class="alert alert-info mt-4">
                            <i class="bi bi-check-circle me-2"></i>You have already submitted for this project.
                            <a href="{{ route('submissions.show', $mySubmission) }}">View your submission</a>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-clock me-2"></i>Time Remaining</h5>
            </div>
            <div class="card-body text-center">
                @if(!$project->isPastDeadline())
                    <h3 class="countdown" data-deadline="{{ $project->deadline->timestamp }}">
                        Calculating...
                    </h3>
                @else
                    <h3 class="text-danger">Deadline Passed</h3>
                @endif
            </div>
        </div>
    </div>
</div>

@php
    $canParticipate = auth()->user()->isAdmin()
        || auth()->user()->isStudent()
        || (auth()->user()->isTeacher() && $project->assigned_by === auth()->id());
@endphp

@if($canParticipate)
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-chat-text me-2"></i>Project Discussion</h5>
                <span class="badge bg-primary bg-opacity-10 text-primary">{{ $messages->count() }} messages</span>
            </div>
            <div class="card-body p-0">
                <div class="project-chat-window" id="projectChatWindow">
                    @forelse($messages as $message)
                        @php
                            $isCurrentUser = $message->sender_id === auth()->id();
                            $senderRole = $message->sender->role ?? 'student';
                            $roleLabels = [
                                'admin' => 'Admin',
                                'teacher' => 'Teacher',
                                'student' => 'Student',
                            ];
                        @endphp
                        <div class="chat-message {{ $isCurrentUser ? 'chat-message-own' : 'chat-message-peer' }}">
                            <div class="chat-message-meta">
                                <strong>{{ $message->sender->name ?? 'Unknown User' }}</strong>
                                <span class="badge bg-light text-dark ms-2">{{ $roleLabels[$senderRole] ?? 'Member' }}</span>
                                <span class="text-muted ms-3 small">{{ $message->created_at->format('M d, Y H:i') }}</span>
                            </div>
                            <div class="chat-message-body">
                                {!! nl2br(e($message->body)) !!}
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-chat-quote display-6 d-block mb-2"></i>
                            <p class="mb-0">No messages yet. Start the discussion for this project.</p>
                        </div>
                    @endforelse
                </div>

                <div class="project-chat-form border-top p-4">
                    <form method="POST" action="{{ route('projects.messages.store', ['project' => $project->id]) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="message_body" class="form-label fw-semibold text-dark">Send a message</label>
                            <textarea id="message_body"
                                      name="body"
                                      rows="3"
                                      class="form-control @error('body') is-invalid @enderror"
                                      placeholder="Share updates, ask questions, or clarify requirements...">{{ old('body') }}</textarea>
                            @error('body')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send-fill me-1"></i>Post message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@if((auth()->user()->isTeacher() || auth()->user()->isAdmin()) && $submissions->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-file-earmark-arrow-up me-2"></i>Submissions ({{ $submissions->count() }})</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Submitted At</th>
                                <th>Grade</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($submissions as $submission)
                                <tr>
                                    <td>{{ $submission->student->name }}</td>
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
                                        @if(!$submission->isGraded())
                                            <a href="{{ route('submissions.edit', $submission) }}" class="btn btn-sm btn-success">
                                                <i class="bi bi-star"></i> Grade
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
// Countdown Timer
document.addEventListener('DOMContentLoaded', function() {
    const countdownElement = document.querySelector('.countdown');
    if (countdownElement) {
        function updateCountdown() {
            const deadline = parseInt(countdownElement.getAttribute('data-deadline'));
            const now = Math.floor(Date.now() / 1000);
            const diff = deadline - now;
            
            if (diff <= 0) {
                countdownElement.textContent = 'Expired';
                countdownElement.classList.add('text-danger');
                return;
            }
            
            const days = Math.floor(diff / 86400);
            const hours = Math.floor((diff % 86400) / 3600);
            const minutes = Math.floor((diff % 3600) / 60);
            const seconds = diff % 60;
            
            let timeString = '';
            if (days > 0) timeString += days + 'd ';
            if (hours > 0) timeString += hours + 'h ';
            if (minutes > 0) timeString += minutes + 'm ';
            timeString += seconds + 's';
            
            countdownElement.textContent = timeString;
        }
        
        updateCountdown();
        setInterval(updateCountdown, 1000);
    }

    const chatWindow = document.getElementById('projectChatWindow');
    if (chatWindow) {
        chatWindow.scrollTop = chatWindow.scrollHeight;
    }
});
</script>
@endpush

@push('styles')
<style>
.project-chat-window {
    max-height: 360px;
    overflow-y: auto;
    padding: 1.5rem;
    background: linear-gradient(180deg, rgba(248, 250, 252, 0.7) 0%, rgba(226, 232, 240, 0.45) 100%);
}

.chat-message {
    max-width: 80%;
    margin-bottom: 1.25rem;
    padding: 1rem 1.25rem;
    border-radius: 18px;
    background: #ffffff;
    box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
    position: relative;
}

.chat-message-own {
    margin-left: auto;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.85), rgba(118, 75, 162, 0.9));
    color: #fff;
}

.chat-message-own .text-muted {
    color: rgba(255, 255, 255, 0.75) !important;
}

.chat-message-meta {
    display: flex;
    align-items: center;
    margin-bottom: 0.5rem;
}

.chat-message-body {
    white-space: pre-wrap;
}

body.dark-mode .project-chat-window {
    background: linear-gradient(180deg, rgba(30, 41, 59, 0.9) 0%, rgba(15, 23, 42, 0.9) 100%);
}

body.dark-mode .chat-message {
    background: rgba(30, 41, 59, 0.9);
    color: #e2e8f0;
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.4);
}

body.dark-mode .chat-message-own {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.8), rgba(99, 102, 241, 0.9));
}
</style>
@endpush
@endsection

