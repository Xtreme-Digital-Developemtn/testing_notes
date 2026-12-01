<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExtremeNoteMediaFile extends Model
{
    protected $table = 'extreme_note_media_files';

    protected $fillable = [
        'user_id',
        'extreme_note_id',
        'type',
        'path',
        'original_name',
        'size',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function extremeNote()
    {
        return $this->belongsTo(ExtremeNote::class, 'extreme_note_id');
    }
}
