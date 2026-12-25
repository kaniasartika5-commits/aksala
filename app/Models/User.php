<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'nis',
        'role',
        'school_class_id',
        'password',
        'login_count',
        'last_seen_at',
        'last_material_viewed_at',
        'last_viewed_material_title',
        'last_submitted_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'last_seen_at' => 'datetime',
            'last_material_viewed_at' => 'datetime',
            'last_submitted_at' => 'datetime',
        ];
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function classes()
    {
        return $this->belongsToMany(SchoolClass::class, 'class_user')->withTimestamps();
    }

    public function ownedClasses()
    {
        return $this->hasMany(SchoolClass::class, 'teacher_id');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function attendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function teachingJournals()
    {
        return $this->hasMany(TeachingJournal::class);
    }

    public function forumSessions()
    {
    return $this->hasMany(ForumSession::class, 'created_by');
    }
    
    public function forumMessages()
    {
    return $this->hasMany(ForumMessage::class, 'user_id');
    }
    
    public function privateVoices()
    {
    return $this->hasMany(PrivateVoice::class, 'user_id');
    }
}