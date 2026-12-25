<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameQuestion extends Model
{
    protected $fillable = [
        'game_id',
        'question_text',
        'question_image',
        'question_type',
        'options',
        'correct_answer',
        'points',
    ];

    protected $casts = [
        'options' => 'array',
    ];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class, 'game_id');
    }

    public function effectivePoints(): int
    {
        if (!is_null($this->points) && (int) $this->points > 0) {
            return (int) $this->points;
        }

        return (int) ($this->game->points_per_question ?? 10);
    }
}