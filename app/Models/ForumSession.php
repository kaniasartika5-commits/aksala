<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ForumSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_class_id',
        'created_by',
        'title',
        'description',
        'vc_link',
        'starts_at',
        'ends_at',
        'is_open',
        'closed_at',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_open' => 'boolean',
        'closed_at' => 'datetime',
    ];

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ForumMessage::class, 'forum_session_id')->oldest();
    }

    public function isCurrentlyActive(): bool
    {
        if (!$this->is_open) {
            return false;
        }

        $now = now();

        return $now->greaterThanOrEqualTo($this->starts_at) && $now->lessThanOrEqualTo($this->ends_at);
    }
}