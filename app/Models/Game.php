<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    protected $fillable = [
        'school_class_id',
        'created_by',
        'title',
        'mode',
        'description',
        'game_url',
        'points_per_question',
        'is_finished',
        'has_timer',
        'duration_minutes',
    ];

    protected $casts = [
        'is_finished' => 'boolean',
        'has_timer' => 'boolean',
    ];

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(GameQuestion::class, 'game_id')->orderBy('id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(GameAttempt::class, 'game_id')->orderByDesc('submitted_at');
    }

    public function isInteractive(): bool
    {
        return ($this->mode ?? 'interactive_quiz') === 'interactive_quiz';
    }
}