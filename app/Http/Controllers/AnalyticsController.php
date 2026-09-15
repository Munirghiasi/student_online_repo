<?php

namespace App\Http\Controllers;

use App\Models\LoginActivity;
use App\Models\Project;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class AnalyticsController extends Controller
{
    /**
     * Admin analytics overview.
     */
    public function admin()
    {
        // Login frequency - last 14 days
        $loginSeries = LoginActivity::selectRaw('DATE(logged_in_at) as d, COUNT(*) as c')
            ->where('logged_in_at', '>=', now()->subDays(14))
            ->groupBy('d')
            ->orderBy('d')
            ->get();

        // Build a dense date series for chart labels
        $dates = collect(range(14, 0))->map(fn ($i) => Carbon::today()->subDays($i)->toDateString());
        $loginSeriesMap = $loginSeries->pluck('c', 'd');
        $loginCounts = $dates->map(fn ($d) => (int) ($loginSeriesMap[$d] ?? 0));
        $loginLabels = $dates->map(fn ($d) => Carbon::parse($d)->format('M j'));

        // Average time before submission (all submissions with deadlines)
        $submissions = Submission::with('project')
            ->whereHas('project', fn ($q) => $q->whereNotNull('deadline'))
            ->whereNotNull('submitted_at')
            ->get();

        $avgHoursBefore = $this->avgHoursBeforeSubmission($submissions);

        // Grade trend - last 20 graded submissions
        $graded = Submission::with('project')
            ->whereNotNull('grade')
            ->latest('updated_at')
            ->take(20)
            ->get()
            ->reverse()
            ->values();

        $gradeLabels = $graded->map(fn ($s) => optional($s->updated_at)->format('M j'));
        $gradeValues = $graded->pluck('grade')->map(fn ($g) => (float) $g);

        // Struggling students - avg grade < 60 over last 5 graded submissions
        $strugglers = Submission::selectRaw('student_id, AVG(grade) as avg_grade, COUNT(*) as cnt')
            ->whereNotNull('grade')
            ->groupBy('student_id')
            ->havingRaw('COUNT(*) >= 5')
            ->havingRaw('AVG(grade) < 60')
            ->with('student')
            ->orderBy('avg_grade')
            ->take(10)
            ->get();

        return view('admin.analytics', compact(
            'loginLabels',
            'loginCounts',
            'avgHoursBefore',
            'gradeLabels',
            'gradeValues',
            'strugglers'
        ));
    }

    /**
     * Teacher-specific analytics for their projects.
     */
    public function teacher(Request $request)
    {
        $user = $request->user();
        $projectIds = $user->assignedProjects()->pluck('id');

        // Login frequency of students interacting with teacher projects is complex;
        // show overall platform usage instead (same as admin)
        $loginSeries = LoginActivity::selectRaw('DATE(logged_in_at) as d, COUNT(*) as c')
            ->where('logged_in_at', '>=', now()->subDays(14))
            ->groupBy('d')
            ->orderBy('d')
            ->get();
        $dates = collect(range(14, 0))->map(fn ($i) => Carbon::today()->subDays($i)->toDateString());
        $loginSeriesMap = $loginSeries->pluck('c', 'd');
        $loginCounts = $dates->map(fn ($d) => (int) ($loginSeriesMap[$d] ?? 0));
        $loginLabels = $dates->map(fn ($d) => Carbon::parse($d)->format('M j'));

        // Average time before submission for this teacher's projects
        $submissions = Submission::with('project')
            ->whereIn('project_id', $projectIds)
            ->whereHas('project', fn ($q) => $q->whereNotNull('deadline'))
            ->whereNotNull('submitted_at')
            ->get();
        $avgHoursBefore = $this->avgHoursBeforeSubmission($submissions);

        // Grade trend for this teacher (last 20 graded)
        $graded = Submission::with('project')
            ->whereIn('project_id', $projectIds)
            ->whereNotNull('grade')
            ->latest('updated_at')
            ->take(20)
            ->get()
            ->reverse()
            ->values();

        $gradeLabels = $graded->map(fn ($s) => optional($s->updated_at)->format('M j'));
        $gradeValues = $graded->pluck('grade')->map(fn ($g) => (float) $g);

        // Identify struggling students in this teacher's classes (avg < 60 with at least 3 grades)
        $strugglers = Submission::selectRaw('student_id, AVG(grade) as avg_grade, COUNT(*) as cnt')
            ->whereIn('project_id', $projectIds)
            ->whereNotNull('grade')
            ->groupBy('student_id')
            ->havingRaw('COUNT(*) >= 3')
            ->havingRaw('AVG(grade) < 60')
            ->with('student')
            ->orderBy('avg_grade')
            ->take(10)
            ->get();

        // Average grading latency (submitted_at -> updated_at) in hours
        $gradingLatencyHours = Submission::whereIn('project_id', $projectIds)
            ->whereNotNull('grade')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, submitted_at, updated_at)) as avg_hours')
            ->value('avg_hours');

        $gradingLatencyHours = round((float) ($gradingLatencyHours ?? 0), 1);

        return view('teacher.analytics', compact(
            'loginLabels',
            'loginCounts',
            'avgHoursBefore',
            'gradeLabels',
            'gradeValues',
            'strugglers',
            'gradingLatencyHours'
        ));
    }

    /**
     * Helper: average hours between submission and deadline (positive means early by X hours).
     */
    private function avgHoursBeforeSubmission(Collection $submissions): float
    {
        if ($submissions->isEmpty()) {
            return 0.0;
        }
        $diffs = $submissions->map(function (Submission $s) {
            if (! $s->project || ! $s->project->deadline || ! $s->submitted_at) {
                return null;
            }
            // hours early (if positive) or late (if negative)
            return $s->project->deadline->diffInHours($s->submitted_at, false) * -1;
        })->filter(fn ($v) => $v !== null);

        return round($diffs->avg() ?? 0, 1);
    }
}

