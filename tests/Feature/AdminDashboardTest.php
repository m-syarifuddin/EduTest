<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_live_exam_statistics()
    {
        $now = now();
        $timestamps = [
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $lessonId = DB::table('lessons')->insertGetId(array_merge([
            'title' => 'Matematika',
        ], $timestamps));
        $classroomId = DB::table('classrooms')->insertGetId(array_merge([
            'title' => 'Kelas 1',
        ], $timestamps));
        $studentId = DB::table('students')->insertGetId(array_merge([
            'classroom_id' => $classroomId,
            'nisn' => 1234567890,
            'name' => 'Siswa Contoh',
            'password' => 'password',
            'gender' => 'L',
        ], $timestamps));
        $examId = DB::table('exams')->insertGetId(array_merge([
            'title' => 'Ujian Matematika',
            'lesson_id' => $lessonId,
            'classroom_id' => $classroomId,
            'duration' => 60,
            'description' => 'Ujian contoh',
            'random_question' => 'N',
            'random_answer' => 'N',
            'show_answer' => 'N',
        ], $timestamps));
        $sessionId = DB::table('exam_sessions')->insertGetId(array_merge([
            'exam_id' => $examId,
            'title' => 'Ujian Tengah Semester',
            'start_time' => $now->copy()->subHour(),
            'end_time' => $now->copy()->addHour(),
        ], $timestamps));
        DB::table('questions')->insert(array_merge([
            'exam_id' => $examId,
            'question' => 'Pertanyaan contoh',
            'answer' => 1,
        ], $timestamps));
        DB::table('grades')->insert([
            array_merge([
                'exam_id' => $examId,
                'exam_session_id' => $sessionId,
                'student_id' => $studentId,
                'duration' => 60000,
                'start_time' => $now->copy()->subMinutes(30),
                'end_time' => $now->copy()->subMinutes(10),
                'total_correct' => 8,
                'grade' => 86.5,
            ], $timestamps),
            array_merge([
                'exam_id' => $examId,
                'exam_session_id' => $sessionId,
                'student_id' => $studentId,
                'duration' => 60000,
                'start_time' => $now,
                'end_time' => null,
                'total_correct' => 0,
                'grade' => 0,
            ], $timestamps),
        ]);

        $this->actingAs(User::factory()->create())
            ->get('/admin/dashboard')
            ->assertInertia(function (Assert $page) {
                $page->component('Admin/Dashboard/Index')
                    ->where('stats.active_exams', 1)
                    ->where('stats.participants', 1)
                    ->where('stats.questions', 1)
                    ->where('stats.average_grade', 86.5)
                    ->where('monthlyActivity.5.count', 1)
                    ->where('recentSessions.0.title', 'Ujian Tengah Semester')
                    ->where('recentSessions.0.status', 'active');
            });
    }
}
