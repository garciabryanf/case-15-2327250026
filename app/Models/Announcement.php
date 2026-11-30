<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'body', 'image_path', 'image_alt', 'video_path'])]
class Announcement extends Model
{
    public const MAX_IMAGE_KILOBYTES = 2048;

    public const MAX_VIDEO_KILOBYTES = 20480;
}
