<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;

/**
 * StudentController
 * 
 * This controller handles student-specific operations.
 * In the MVC pattern, this is the Controller layer for student functions.
 */
class StudentController extends Controller
{
    /**
     * Display the student's grades page.
     * 
     * Shows all graded submissions with performance charts.
     * 
     * @return \Illuminate\View\View Student grades view
     */
    public function grades()
    {
        $user = Auth::user();
        
        // Get all submissions with grades
        $graded_submissions = $user->submissions()
            ->whereNotNull('grade')
            ->with('project')
            ->orderBy('submitted_at', 'desc')
            ->get();
        
        // Get all submissions (graded and pending)
        $all_submissions = $user->submissions()
            ->with('project')
            ->orderBy('submitted_at', 'desc')
            ->get();
        
        // Calculate statistics
        $total_submissions = $all_submissions->count();
        $graded_count = $graded_submissions->count();
        $pending_count = $all_submissions->whereNull('grade')->count();
        
        // Calculate average grade
        $average_grade = $graded_submissions->avg('grade') ?? 0;
        
        // Get grade distribution for chart
        $grade_distribution = [
            'A' => $graded_submissions->where('grade', '>=', 90)->count(),
            'B' => $graded_submissions->whereBetween('grade', [80, 89])->count(),
            'C' => $graded_submissions->whereBetween('grade', [70, 79])->count(),
            'D' => $graded_submissions->whereBetween('grade', [60, 69])->count(),
            'F' => $graded_submissions->where('grade', '<', 60)->count(),
        ];
        
        // Get recent grades for timeline
        $recent_grades = $graded_submissions->take(10);
        
        return view('student.grades', compact(
            'graded_submissions',
            'all_submissions',
            'total_submissions',
            'graded_count',
            'pending_count',
            'average_grade',
            'grade_distribution',
            'recent_grades'
        ));
    }
}
