<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Chunk extends Model
{
    protected $fillable = [
        'document_id',
        'chunk_index',
        'text',
        'summary_text',
        'translated_text',
        'status',
        'tokens_estimate',
        'attempts',
    ];

    protected $casts = [
        'chunk_index' => 'integer',
        'tokens_estimate' => 'integer',
        'attempts' => 'integer',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}
