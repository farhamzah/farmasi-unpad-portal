<?php

namespace App\Models;

use Database\Factories\GuidanceLogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GuidanceLog extends Model
{
    /** @use HasFactory<GuidanceLogFactory> */
    use HasFactory;

    protected $fillable = [
        'student_id',
        'created_by_user_id',
        'reviewed_by_lecturer_id',
        'reviewed_by_user_id',
        'meeting_date',
        'meeting_mode',
        'topic',
        'summary',
        'supervisor_direction',
        'action_items',
        'deadline',
        'status',
        'submitted_at',
        'reviewed_at',
        'review_notes',
    ];

    protected function casts(): array
    {
        return [
            'meeting_date' => 'date',
            'deadline' => 'date',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /**
     * @return BelongsTo<Lecturer, $this>
     */
    public function reviewedByLecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class, 'reviewed_by_lecturer_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by_user_id');
    }

    /**
     * @return HasMany<GuidanceLogDocumentLink, $this>
     */
    public function documentLinks(): HasMany
    {
        return $this->hasMany(GuidanceLogDocumentLink::class);
    }

    /**
     * @return HasMany<GuidanceLogComment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(GuidanceLogComment::class);
    }
}
