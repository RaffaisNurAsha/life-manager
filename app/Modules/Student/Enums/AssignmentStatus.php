<?php

namespace App\Modules\Student\Enums;

enum AssignmentStatus: string
{
    case Todo = 'todo';
    case InProgress = 'in_progress';
    case Done = 'done';

    public function label(): string
    {
        return match ($this) {
            self::Todo => 'Belum dikerjakan',
            self::InProgress => 'Sedang dikerjakan',
            self::Done => 'Selesai',
        };
    }
}
