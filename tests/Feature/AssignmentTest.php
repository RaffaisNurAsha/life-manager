<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Student\Enums\AssignmentStatus;
use App\Modules\Student\Models\Assignment;
use App\Modules\Student\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssignmentTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
        $this->course = Course::create(['name' => 'Basis Data']);
    }

    public function test_deadline_is_three_days_after_input_when_none_given(): void
    {
        $a = Assignment::create(['course_id' => $this->course->id, 'title' => 'Laporan']);

        $this->assertTrue($a->due_at_is_auto);
        $this->assertSame(3, (int) round($a->assigned_at->diffInDays($a->due_at)));
    }

    public function test_overdue_is_computed_and_cleared_when_done(): void
    {
        $a = Assignment::create([
            'course_id' => $this->course->id,
            'title' => 'Quiz',
            'due_at' => now()->subHour(),
        ]);

        $this->assertTrue($a->isOverdue());
        $this->assertSame(1, Assignment::overdue()->count());

        $a->update(['status' => AssignmentStatus::Done]);

        $this->assertFalse($a->fresh()->isOverdue());
        $this->assertNotNull($a->fresh()->completed_at);
    }

    public function test_assignments_do_not_leak_between_users(): void
    {
        Assignment::create(['course_id' => $this->course->id, 'title' => 'Milik A']);

        $this->actingAs(User::factory()->create());

        $this->assertSame(0, Assignment::count());
    }
}