<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentVoice extends Model
{
    protected $fillable = [
        'school_class_id',
        'user_id',
        'visibility',
        'subject',
        'message',
        'attachment_file',
        'teacher_reply',
    ];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}