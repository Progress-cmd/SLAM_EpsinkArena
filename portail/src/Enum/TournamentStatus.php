<?php

namespace App\Enum;

enum TournamentStatus: string
{
    case Draft = 'draft';
    case Registration = 'registration';
    case Closed = 'closed';
    case Ongoing = 'ongoing';
    case Finished = 'finished';
    case Cancelled = 'cancelled';
}
