<?php

namespace App\Modules\Student\Http\Controllers;

use App\Modules\Student\Enums\AssignmentStatus;
use App\Modules\Student\Models\Assignment;
use App\Modules\Student\Models\Schedule;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController
{
    public function __invoke(): Response
    {
        $today = Schedule::query()
            ->with('course.lecturer')
            ->where('day_of_week', now()->dayOfWeekIso)
            ->orderBy('start_time')
            ->get()
            ->map(fn (Schedule $s) => [
                'id' => $s->id,
                'course' => $s->course?->name,
                'lecturer' => $s->course?->lecturer?->name,
                'start' => substr((string) $s->start_time, 0, 5),
                'end' => substr((string) $s->end_time, 0, 5),
                'room' => $s->room,
                'color' => $s->course?->color,
            ]);

        $upcoming = Assignment::query()
            ->open()
            ->with('course')
            ->orderBy('due_at')
            ->limit(5)
            ->get()
            ->map(fn (Assignment $a) => [
                'id' => $a->id,
                'title' => $a->title,
                'course' => $a->course?->name,
                'due_at' => $a->due_at->toIso8601String(),
                'overdue' => $a->isOverdue(),
            ]);

        return Inertia::render('student/dashboard', [
            'stats' => [
                'open' => Assignment::query()->open()->count(),
                'done' => Assignment::query()->where('status', AssignmentStatus::Done->value)->count(),
                'overdue' => Assignment::query()->overdue()->count(),
            ],
            'today' => $today,
            'upcoming' => $upcoming,
        ]);
    }
}
