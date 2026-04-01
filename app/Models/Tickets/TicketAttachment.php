<?php

namespace App\Models\Tickets;

use App\Models;
use Illuminate\Database\Eloquent\Model;

class TicketAttachment extends Model
{
    protected $table = 'ticket_attachments';
    protected $fillable = [
        'ticket_id',
        'file_path',
        'original_name',
    ];
}
