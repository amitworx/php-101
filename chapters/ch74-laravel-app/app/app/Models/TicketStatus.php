<?php

declare(strict_types=1);

namespace App\Models;

enum TicketStatus: string
{
    case Open = 'open';
    case Closed = 'closed';
}
