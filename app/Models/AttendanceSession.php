<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceSession extends Model
{
    protected $fillable = ['school_class_id', 'meeting_number', 'session_date', 'topic'];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function records()
    {
        return $this->hasMany(AttendanceRecord::class);
    }
}