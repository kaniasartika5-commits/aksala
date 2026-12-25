<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ForumMessage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'forum_session_id',
        'user_id',
        'body',
        'media_link',
        'attachment_file',
        'voice_file',
        'edited_at',
    ];

    protected $casts = [
        'edited_at' => 'datetime',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(ForumSession::class, 'forum_session_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}