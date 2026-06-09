<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'blog_name',
        'bio',
        'avatar_path',
        'background_color',
        'text_color',
        'accent_color',
        'font_family',
    ];
}
