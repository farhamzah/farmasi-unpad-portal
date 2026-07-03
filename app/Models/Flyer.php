<?php

namespace App\Models;

use Database\Factories\FlyerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Flyer extends Model
{
    /** @use HasFactory<FlyerFactory> */
    use HasFactory;

    protected $fillable = [
        'event_id',
        'flyer_template_id',
        'generated_by_user_id',
        'title',
        'content_snapshot',
        'status',
        'file_path',
        'generated_at',
    ];

    protected function casts(): array
    {
        return [
            'content_snapshot' => 'array',
            'generated_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Event, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * @return BelongsTo<FlyerTemplate, $this>
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(FlyerTemplate::class, 'flyer_template_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function generator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by_user_id');
    }
}
