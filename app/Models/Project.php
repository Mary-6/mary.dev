<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['title', 'category', 'description', 'contribution', 'technologies', 'live_url', 'github_url', 'screenshot_path', 'visible', 'sort_order'];

    protected $casts = ['visible' => 'boolean'];
}
