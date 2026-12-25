<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    protected $fillable = ['school_class_id', 'title', 'description'];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function meetings()
    {
        return $this->hasMany(Meeting::class)->orderBy('meeting_number');
    }

    public function materials()
    {
        return $this->hasMany(LearningMaterial::class);
    }
}