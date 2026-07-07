<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $table = 'documents';

    protected $fillable = [
        'filename',
        'original_name',
        'file_path',
        'file_size',
        'mime_type',
        'uploaded_by',
        'description',
        'status',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke PortalUser yang mengupload
     */
    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(PortalUser::class, 'uploaded_by');
    }

    /**
     * Relasi ke PortalUser yang me-review
     */
    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(PortalUser::class, 'reviewed_by');
    }
}
