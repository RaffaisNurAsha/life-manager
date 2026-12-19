<?php

namespace App\Modules\Finance\Enums;

enum GoalStatus: string
{
    case Active = 'active';
    case Achieved = 'achieved';
    case Archived = 'archived';
}
