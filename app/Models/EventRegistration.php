<?php

namespace App\Models;

use Database\Factories\EventRegistrationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventRegistration extends Model
{
    /** @use HasFactory<EventRegistrationFactory> */
    use HasFactory;

    protected $fillable = [
        'event_id',
        'student_id',
        'submitted_by_user_id',
        'title',
        'presentation_type',
        'journal_title',
        'journal_url',
        'doi',
        'abstract',
        'document_drive_link',
        'presentation_drive_link',
        'notes',
        'primary_supervisor_id',
        'status',
        'submitted_at',
        'supervisor_approved_at',
        'department_head_approved_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'supervisor_approved_at' => 'datetime',
            'department_head_approved_at' => 'datetime',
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
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by_user_id');
    }

    /**
     * @return BelongsTo<Lecturer, $this>
     */
    public function primarySupervisor(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class, 'primary_supervisor_id');
    }

    /**
     * @return HasMany<EventRegistrationApproval, $this>
     */
    public function approvals(): HasMany
    {
        return $this->hasMany(EventRegistrationApproval::class);
    }
}
