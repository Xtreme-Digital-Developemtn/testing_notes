<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestNoteMediaFile extends Model
{
    protected $table = 'test_note_media_files';

    protected $fillable = [
        'user_id',
        'test_note_id',
        'type',
        'path',
        'original_name',
        'size',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function testNote()
    {
        return $this->belongsTo(TestNote::class, 'test_note_id');
    }
}
