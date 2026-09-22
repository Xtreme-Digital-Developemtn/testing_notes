<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;

class ReleaseNote extends Model
{
    protected $fillable = [
        'version',
        'title',
        'description',
        'image_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function imageUrl(): ?string
    {
        if (!$this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, 'release_notes/')) {
            return Route::has('releaseNotes.image')
                ? route('releaseNotes.image', $this->id)
                : null;
        }

        return asset($this->image_path);
    }
}