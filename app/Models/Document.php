<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    protected $fillable = [
        'title',
        'original_filename',
        'stored_path',
        'source_lang',
        'status',
        'progress',
        'pages',
        'total_chunks',
    ];

    protected $casts = [
        'progress' => 'integer',
        'pages' => 'integer',
        'total_chunks' => 'integer',
    ];

    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class);
    }

    public function chunks(): HasMany
    {
        return $this->hasMany(Chunk::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(Result::class);
    }
}
