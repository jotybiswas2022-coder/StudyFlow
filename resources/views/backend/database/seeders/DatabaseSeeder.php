<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Note;
use App\Models\StudyPlan;
use App\Models\StudySession;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with a demo student and realistic records.
     */
    public function run(): void
    {
        $demoEmail = 'demo@studyflow.test';

        if (User::where('email', $demoEmail)->exists()) {
            $this->command?->info('Demo account already exists — skipping seed.');

            return;
        }

        DB::transaction(function () use ($demoEmail) {
            $user = User::create([
                'name' => 'Alex Morgan',
                'email' => $demoEmail,
                'password' => Hash::make('password123'),
                'theme' => 'light',
                'daily_study_goal_minutes' => 120,
                'notification_preferences' => User::DEFAULT_NOTIFICATION_PREFERENCES,
            ]);

            $today = Carbon::today();
            $now = Carbon::now();

            // ---------- Subjects ----------
            $subjects = [];
            $subjectDefs = [
                ['Mathematics', 'MATH101', 'Calculus, linear algebra and discrete mathematics.', '#6366F1'],
                ['Computer Science', 'CS201', 'Data structures, algorithms and web development.', '#8B5CF6'],
                ['Physics', 'PHY110', 'Mechanics, waves and electromagnetism.', '#10B981'],
                ['English', 'ENG105', 'Academic writing, reading and communication skills.', '#F59E0B'],
                ['World History', 'HIS120', 'Modern world history and political movements.', '#EF4444'],
            ];
            foreach ($subjectDefs as [$name, $code, $description, $color]) {
                $subjects[$code] = $user->subjects()->create([
                    'name' => $name,
                    'code' => $code,
                    'description' => $description,
                    'color' => $color,
                ]);
            }

            // ---------- Assignments ----------
            $assignments = [
                // Overdue
                ['Calculus Problem Set 4', 'MATH101', 'Solve integration problems from chapter 7 (exercises 1–25). Show all steps.', $now->copy()->subDays(2)->setTime(23, 59), 'high', 'in_progress', null],
                ['Physics Lab Report', 'PHY110', 'Write the lab report for the pendulum experiment. Include graphs and error analysis.', $now->copy()->subDay()->setTime(17, 0), 'medium', 'pending', null],
                // Due soon
                ['Essay: The Industrial Revolution', 'ENG105', 'A 1500-word essay analysing the social impact of the Industrial Revolution.', $now->copy()->addDay()->setTime(23, 59), 'high', 'pending', null],
                ['Binary Search Tree Implementation', 'CS201', 'Implement insert, delete and traversal operations for a binary search tree in the language of your choice.', $now->copy()->addDays(2)->setTime(23, 59), 'high', 'in_progress', null],
                ['Linear Algebra Quiz Preparation', 'MATH101', 'Review eigenvalues, eigenvectors and diagonalisation before the quiz.', $now->copy()->addDays(3)->setTime(12, 0), 'medium', 'pending', null],
                // Later
                ['Electromagnetism Worksheet', 'PHY110', 'Complete problems 1–10 on Gauss\'s law.', $now->copy()->addDays(5)->setTime(23, 59), 'medium', 'pending', null],
                ['History Presentation Slides', 'HIS120', 'Prepare 10 slides about the Cold War and the Berlin Wall.', $now->copy()->addDays(7)->setTime(18, 0), 'low', 'pending', null],
                ['Database Normalization Exercise', 'CS201', 'Normalise the given schema up to the third normal form.', $now->copy()->addDays(9)->setTime(23, 59), 'medium', 'pending', null],
                // Completed
                ['Reading Response: Hamlet', 'ENG105', 'Write a response to Act 3 of Hamlet.', $now->copy()->subDays(4)->setTime(23, 59), 'low', 'completed', $now->copy()->subDays(4)->setTime(16, 30)],
                ['Calculus Problem Set 3', 'MATH101', 'Solve differentiation problems from chapter 5.', $now->copy()->subDays(7)->setTime(23, 59), 'high', 'completed', $now->copy()->subDays(6)->setTime(20, 15)],
                ['Linked List Lab', 'CS201', 'Implement a singly linked list with basic operations.', $now->copy()->subDays(9)->setTime(23, 59), 'medium', 'completed', $now->copy()->subDays(8)->setTime(19, 0)],
                ['History Reading Notes', 'HIS120', 'Summarise chapters 1–3 of the textbook.', $now->copy()->subDays(12)->setTime(23, 59), 'low', 'completed', $now->copy()->subDays(11)->setTime(18, 45)],
            ];
            foreach ($assignments as [$title, $code, $desc, $due, $priority, $status, $completedAt]) {
                $user->assignments()->create([
                    'subject_id' => $subjects[$code]->id,
                    'title' => $title,
                    'description' => $desc,
                    'due_date' => $due,
                    'priority' => $priority,
                    'status' => $status,
                    'completed_at' => $completedAt,
                ]);
            }

            // ---------- Study plans ----------
            $plans = [
                // Past
                [$today->copy()->subDays(2), '09:00', '10:30', 'Calculus revision', 'MATH101', 'Review integration techniques and solve practice problems.', true],
                [$today->copy()->subDay(), '18:00', '19:30', 'Essay drafting', 'ENG105', 'Write the first draft of the Industrial Revolution essay.', true],
                // Today
                [$today->copy(), '08:00', '09:00', 'Morning calculus review', 'MATH101', 'Practice integration by parts.', true],
                [$today->copy(), '14:00', '15:30', 'Data structures study', 'CS201', 'Work on the binary search tree assignment.', false],
                [$today->copy(), '19:00', '20:00', 'Physics lab report', 'PHY110', 'Finish the analysis section and conclusion.', false],
                // Tomorrow
                [$today->copy()->addDay(), '10:00', '11:30', 'Calculus problem set', 'MATH101', 'Solve exercises 10–25 of chapter 7.', false],
                [$today->copy()->addDay(), '16:00', '17:00', 'Physics revision', 'PHY110', 'Review Gauss\'s law before the worksheet.', false],
                // Later this week
                [$today->copy()->addDays(2), '09:00', '10:30', 'Essay final edit', 'ENG105', 'Proofread and submit the essay.', false],
                [$today->copy()->addDays(3), '15:00', '16:30', 'History presentation prep', 'HIS120', 'Build slides for the Cold War presentation.', false],
            ];
            foreach ($plans as [$date, $start, $end, $title, $code, $desc, $done]) {
                $user->studyPlans()->create([
                    'subject_id' => $subjects[$code]->id,
                    'title' => $title,
                    'description' => $desc,
                    'study_date' => $date->toDateString(),
                    'start_time' => $start.':00',
                    'end_time' => $end.':00',
                    'is_completed' => $done,
                    'completed_at' => $done ? Carbon::parse($date->toDateString().' '.$end) : null,
                ]);
            }

            // ---------- Exams ----------
            $exams = [
                ['Calculus Midterm Exam', 'MATH101', $today->copy()->addDays(6), '09:00', 'Hall A, Building 2', 'Covers chapters 1–7: limits, derivatives and integration.'],
                ['Data Structures Final', 'CS201', $today->copy()->addDays(12), '13:30', 'Computer Lab 3', 'Written exam plus a short programming task.'],
                ['Physics Midterm', 'PHY110', $today->copy()->addDays(20), '10:00', 'Hall B, Building 1', 'Mechanics and electromagnetism. Formula sheet provided.'],
                ['History Quiz', 'HIS120', $today->copy()->addDays(7), '11:00', 'Room 204', 'Short quiz on the Industrial Revolution and World War I.'],
                ['English Oral Presentation', 'ENG105', $today->copy()->subDays(9), '10:00', 'Room 105', 'Presented the analysis of Hamlet.'],
                ['Calculus Quiz 2', 'MATH101', $today->copy()->subDays(18), '09:00', 'Hall A, Building 2', 'Derivatives and applications.'],
            ];
            foreach ($exams as [$title, $code, $date, $time, $location, $desc]) {
                $user->exams()->create([
                    'subject_id' => $subjects[$code]->id,
                    'title' => $title,
                    'exam_date' => $date->toDateString(),
                    'exam_time' => $time.':00',
                    'location' => $location,
                    'description' => $desc,
                ]);
            }

            // ---------- Notes ----------
            $notes = [
                ['Integration by Parts — Quick Guide', 'MATH101', "Formula: ∫u dv = uv − ∫v du\n\nSteps:\n1. Pick u using LIATE (Log, Inverse trig, Algebraic, Trig, Exponential).\n2. Let dv be the rest.\n3. Differentiate u and integrate dv.\n4. Apply the formula and simplify.\n\nExample: ∫x·e^x dx → u = x, dv = e^x dx → x·e^x − e^x + C", true],
                ['Binary Search Tree Operations', 'CS201', "Insert: compare with the current node, go left if smaller, right if larger.\nDelete: three cases — leaf, one child, two children (replace with in-order successor).\nTraversals:\n• In-order → sorted order\n• Pre-order → copy of the tree\n• Post-order → deletion", true],
                ['Industrial Revolution — Key Ideas', 'ENG105', "Thesis: The Industrial Revolution reshaped society through urbanisation, new class structures, and changing labour conditions.\n\nKey points to cover:\n- Factory system and working conditions\n- Rise of the middle class\n- Child labour reforms\n- Long-term environmental effects", false],
                ['Gauss\'s Law Summary', 'PHY110', "The electric flux through a closed surface is proportional to the enclosed charge.\n\n∮E·dA = Q_enc / ε₀\n\nUseful for spherical, cylindrical and planar symmetry problems.", false],
                ['Cold War Timeline', 'HIS120', "1945 — End of WWII, Yalta and Potsdam conferences\n1948 — Berlin Blockade\n1961 — Berlin Wall built\n1962 — Cuban Missile Crisis\n1989 — Fall of the Berlin Wall\n1991 — Dissolution of the Soviet Union", false],
            ];
            foreach ($notes as [$title, $code, $content, $pinned]) {
                $user->notes()->create([
                    'subject_id' => $subjects[$code]->id,
                    'title' => $title,
                    'content' => $content,
                    'is_pinned' => $pinned,
                ]);
            }

            // ---------- Study sessions (last 30 days) ----------
            $sessionDefs = [
                // [daysAgo, subjectCode|null, minutes, startHour]
                [27, 'MATH101', 50, 9], [26, 'CS201', 75, 15], [25, 'PHY110', 45, 18],
                [23, 'ENG105', 60, 10], [22, 'MATH101', 50, 14], [21, 'CS201', 75, 16], [20, 'HIS120', 40, 20],
                [18, 'MATH101', 45, 9], [17, 'PHY110', 50, 17], [16, 'CS201', 50, 15], [16, 'ENG105', 30, 19],
                [15, 'MATH101', 75, 10], [13, 'CS201', 50, 14], [12, 'HIS120', 45, 18],
                [11, 'MATH101', 50, 9], [10, 'ENG105', 75, 16], [9, 'CS201', 50, 15], [9, 'MATH101', 25, 20],
                [8, 'PHY110', 50, 17], [7, 'MATH101', 75, 10], [6, 'CS201', 50, 14],
                [5, 'ENG105', 50, 18], [4, 'MATH101', 50, 9], [4, 'HIS120', 25, 20],
                [3, 'CS201', 75, 15], [3, 'PHY110', 25, 19],
                [2, 'MATH101', 50, 10], [2, 'ENG105', 50, 16],
                [1, 'CS201', 75, 15], [1, 'MATH101', 45, 19],
                [0, 'MATH101', 50, 8],
            ];
            foreach ($sessionDefs as [$daysAgo, $code, $minutes, $hour]) {
                $startedAt = $today->copy()->subDays($daysAgo)->setTime($hour, 0);
                $user->studySessions()->create([
                    'subject_id' => $subjects[$code]->id,
                    'started_at' => $startedAt,
                    'ended_at' => $startedAt->copy()->addMinutes($minutes),
                    'duration_minutes' => $minutes,
                    'session_type' => 'focus',
                    'completed' => true,
                ]);
            }

            // An incomplete session: must NOT count toward study time
            $user->studySessions()->create([
                'subject_id' => $subjects['PHY110']->id,
                'started_at' => $now->copy()->subHours(2),
                'ended_at' => null,
                'duration_minutes' => 25,
                'session_type' => 'focus',
                'completed' => false,
            ]);
        });

        $this->command?->info('Seeded demo account: demo@studyflow.test / password123');
    }
}
