<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attachment extends Model
{
    //
    const UPDATED_AT = null;
    protected $fillable = [
        'path',
        'original_name',
        'mime_type',
        'size',
        'ticket_id'
    ];

    public function ticket():BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }
}
