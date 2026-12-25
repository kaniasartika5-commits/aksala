<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $fillable = ['teacher_id', 'name'];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'class_user')
            ->where('role', 'murid')
            ->withTimestamps();
    }

    public function chapters()
    {
        return $this->hasMany(Chapter::class);
    }
}