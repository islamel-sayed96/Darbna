<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'type', 'video_path', 'video_url', 'is_published', 'position'])]
class Reel extends Model
{
    public const TYPE_FILE = 'file';

    public const TYPE_LINK = 'link';

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }
}
