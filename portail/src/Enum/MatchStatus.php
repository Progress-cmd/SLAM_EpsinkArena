<?php

namespace App\Enum;

enum MatchStatus: string
{
    case Scheduled = 'scheduled';
    case Ongoing = 'ongoing';
    case Finished = 'finished';
}
