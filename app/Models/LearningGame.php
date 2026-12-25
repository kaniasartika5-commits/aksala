<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningGame extends Model
{
    protected $fillable = ['school_class_id', 'title', 'game_url', 'description'];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }
}