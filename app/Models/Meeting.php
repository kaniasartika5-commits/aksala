<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    protected $fillable = [
        'chapter_id',
        'meeting_number',
        'title',
        'due_date',
        'material_summary',
        'material_file',
        'video_link',
        'game_link',
        'assignment_prompt',
    ];

    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}