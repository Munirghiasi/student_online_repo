<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Announcement;
use App\Models\Message;
use App\Models\Project;
use App\Models\Submission;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

/**
 * StudentOnlineSeeder
 * 
 * This seeder creates sample data for testing the Student Online system.
 * It creates:
 * - 1 Admin user
 * - 3 Teacher users
 * - 10 Student users
 * - 5 Projects assigned by different teachers
 * - Multiple submissions from students
 */
class StudentOnlineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@kabuluniversity.edu.af',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone_number' => '+93 700 123 456',
        ]);

        // Create Teachers
        $teachers = [];
        $teacherNames = ['Dr. Ahmad Shah', 'Prof. Fatima Zahra', 'Dr. Mohammad Karim'];
        $teacherEmails = ['teacher1@kabuluniversity.edu.af', 'teacher2@kabuluniversity.edu.af', 'teacher3@kabuluniversity.edu.af'];
        
        for ($i = 0; $i < 3; $i++) {
            $teachers[] = User::create([
                'name' => $teacherNames[$i],
                'email' => $teacherEmails[$i],
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'phone_number' => '+93 700 ' . (100 + $i) . ' 000',
            ]);
        }

        // Create Students
        $students = [];
        for ($i = 1; $i <= 10; $i++) {
            $students[] = User::create([
                'name' => 'Student ' . $i,
                'email' => 'student' . $i . '@kabuluniversity.edu.af',
                'password' => Hash::make('password'),
                'role' => 'student',
                'phone_number' => '+93 700 ' . (200 + $i) . ' 000',
            ]);
        }

        // Create Projects
        $projects = [];
        $projectTitles = [
            'Web Development Lab Assignment',
            'Database Design Project',
            'Software Engineering Final Project',
            'Mobile App Development',
            'Data Structures and Algorithms Lab'
        ];
        
        $projectDescriptions = [
            'Create a responsive website using HTML, CSS, and JavaScript. Include at least 5 pages with proper navigation.',
            'Design a database schema for a library management system. Include ER diagrams and normalization.',
            'Develop a complete software application following SDLC principles. Include documentation and testing.',
            'Build a mobile application using Flutter or React Native. Include at least 3 screens with navigation.',
            'Implement common data structures (Stack, Queue, Linked List) and sorting algorithms in your preferred language.'
        ];

        for ($i = 0; $i < 5; $i++) {
            // Assign projects to different teachers
            $teacher = $teachers[$i % count($teachers)];
            
            // Set deadlines: some in the past, some in the future
            $deadline = Carbon::now()->addDays(($i + 1) * 7); // 7, 14, 21, 28, 35 days from now
            
            $projects[] = Project::create([
                'title' => $projectTitles[$i],
                'description' => $projectDescriptions[$i],
                'assigned_by' => $teacher->id,
                'deadline' => $deadline,
            ]);
        }

        // Create Submissions
        // Some students submit for some projects
        $submissionCount = 0;
        foreach ($projects as $projectIndex => $project) {
            // Each project gets submissions from 3-7 random students
            $numSubmissions = rand(3, 7);
            $selectedStudents = collect($students)->random($numSubmissions);
            
            foreach ($selectedStudents as $student) {
                $submittedAt = Carbon::now()->subDays(rand(1, 5));
                
                // Some submissions are graded, some are not
                $isGraded = rand(0, 1) === 1;
                $grade = $isGraded ? rand(60, 100) : null;
                $feedback = $isGraded ? 'Good work! ' . ($grade >= 80 ? 'Excellent submission.' : 'Could be improved.') : null;
                
                Submission::create([
                    'project_id' => $project->id,
                    'student_id' => $student->id,
                    'submitted_file' => 'submissions/sample_file_' . $submissionCount . '.pdf',
                    'submission_text' => 'I completed this project by following the requirements. ' . 
                                       'I implemented all the necessary features and tested them thoroughly.',
                    'submitted_at' => $submittedAt,
                    'grade' => $grade,
                    'feedback' => $feedback,
                ]);
                
                $submissionCount++;
            }
        }

        // Seed project discussion messages
        $teacherCollection = collect($teachers);
        foreach ($projects as $project) {
            $teacher = $teacherCollection->firstWhere('id', $project->assigned_by) ?? $teacherCollection->random();

            Message::create([
                'project_id' => $project->id,
                'sender_id' => $teacher->id,
                'body' => 'Welcome to the discussion board for "' . $project->title . '". Feel free to ask questions or share progress updates.',
            ]);

            $participantStudents = collect($students)->random(2);
            foreach ($participantStudents as $student) {
                Message::create([
                    'project_id' => $project->id,
                    'sender_id' => $student->id,
                    'body' => 'Hello professor, I have started working on this project and will share my draft soon.',
                ]);
            }
        }

        // Seed announcements
        foreach ($teachers as $index => $teacher) {
            Announcement::create([
                'title' => 'Course update #' . ($index + 1),
                'body' => 'Please note that lab hours are available this week for additional assistance. Make sure to check the resource folder for updated materials.',
                'audience' => 'students',
                'created_by' => $teacher->id,
                'published_at' => Carbon::now()->subDays(rand(0, 3)),
                'expires_at' => Carbon::now()->addDays(14),
            ]);
        }

        $this->command->info('Sample data created successfully!');
        $this->command->info('Admin: admin@kabuluniversity.edu.af / password');
        $this->command->info('Teachers: teacher1@kabuluniversity.edu.af, teacher2@kabuluniversity.edu.af, teacher3@kabuluniversity.edu.af / password');
        $this->command->info('Students: student1@kabuluniversity.edu.af to student10@kabuluniversity.edu.af / password');
    }
}
