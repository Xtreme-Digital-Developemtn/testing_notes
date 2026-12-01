<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestNote extends Model
{
    protected $table = 'test_notes';

    protected $fillable = [
        'user_id',
        'admin_id',
        'title',
        'description',
        'priority',
        'platform',
        'phase',
        'status',
        'client_rating',
        'reject_reason',
        'image_path',
        'video_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function solver()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function mediaFiles()
    {
        return $this->hasMany(TestNoteMediaFile::class, 'test_note_id');
    }

    public function replies()
    {
        return $this->hasMany(TestNoteReply::class, 'test_note_id')->with(['user', 'admin'])->oldest();
    }
}
