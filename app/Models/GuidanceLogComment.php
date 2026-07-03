<?php

namespace App\Models;

use Database\Factories\GuidanceLogCommentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuidanceLogComment extends Model
{
    /** @use HasFactory<GuidanceLogCommentFactory> */
    use HasFactory;

    protected $fillable = [
        'guidance_log_id',
        'user_id',
        'lecturer_id',
        'comment',
        'is_internal',
    ];

    protected function casts(): array
    {
        return [
            'is_internal' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<GuidanceLog, $this>
     */
    public function guidanceLog(): BelongsTo
    {
        return $this->belongsTo(GuidanceLog::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Lecturer, $this>
     */
    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }
}
