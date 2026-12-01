<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestNoteReply extends Model
{
    protected $table = 'test_note_replies';

    protected $fillable = [
        'test_note_id',
        'user_id',
        'admin_id',
        'body',
        'image_path',
    ];

    public function testNote()
    {
        return $this->belongsTo(TestNote::class, 'test_note_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
