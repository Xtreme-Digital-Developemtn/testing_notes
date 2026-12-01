<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExtremeNoteReply extends Model
{
    protected $table = 'extreme_note_replies';

    protected $fillable = [
        'extreme_note_id',
        'user_id',
        'admin_id',
        'body',
        'image_path',
    ];

    public function extremeNote()
    {
        return $this->belongsTo(ExtremeNote::class, 'extreme_note_id');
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
