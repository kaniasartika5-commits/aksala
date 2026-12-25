<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeachingJournal extends Model
{
    protected $fillable = [
        'user_id',
        'school_class_id',
        'journal_date',
        'meeting_number',
        'material_topic',
        'file_reference',
        'progress_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'journal_date' => 'date',
        ];
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }
}