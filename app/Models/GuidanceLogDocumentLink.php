<?php

namespace App\Models;

use Database\Factories\GuidanceLogDocumentLinkFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuidanceLogDocumentLink extends Model
{
    /** @use HasFactory<GuidanceLogDocumentLinkFactory> */
    use HasFactory;

    protected $fillable = [
        'guidance_log_id',
        'title',
        'document_type',
        'drive_url',
        'notes',
        'version_label',
    ];

    /**
     * @return BelongsTo<GuidanceLog, $this>
     */
    public function guidanceLog(): BelongsTo
    {
        return $this->belongsTo(GuidanceLog::class);
    }
}
