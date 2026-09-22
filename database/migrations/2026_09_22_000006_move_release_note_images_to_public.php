<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $imageMap = [
        'release_notes/rating.svg'           => 'images/release-notes/rating.svg',
        'release_notes/comment-image.svg'    => 'images/release-notes/comment-image.svg',
        'release_notes/platform-phase.svg'   => 'images/release-notes/platform-phase.svg',
        'release_notes/rejection.svg'        => 'images/release-notes/rejection.svg',
        'release_notes/design.svg'           => 'images/release-notes/design.svg',
    ];

    public function up(): void
    {
        foreach ($this->imageMap as $old => $new) {
            DB::table('release_notes')
                ->where('image_path', $old)
                ->update(['image_path' => $new]);
        }
    }

    public function down(): void
    {
        foreach ($this->imageMap as $old => $new) {
            DB::table('release_notes')
                ->where('image_path', $new)
                ->update(['image_path' => $old]);
        }
    }
};