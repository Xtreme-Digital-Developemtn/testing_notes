<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageAttachment extends Model
{
    protected $table = 'message_attachments';

    protected $fillable = [
        'message_id',
        'path',
        'original_name',
        'size',
    ];

    public function message()
    {
        return $this->belongsTo(Message::class);
    }
}
