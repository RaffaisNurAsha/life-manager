<?php

namespace App\Modules\Finance\Enums;

enum SavingsTxType: string
{
    case Deposit = 'deposit';
    case Withdrawal = 'withdrawal';
}
