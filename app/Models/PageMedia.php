<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageMedia extends Model
{
    use HasFactory;

    protected $table = 'page_media';

    protected $fillable = [
        'page_id',
        'file_name',
        'file_path',
        'file_url',
        'mime_type',
        'file_type',
        'file_size',
    ];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function isImage(): bool
    {
        return $this->file_type === 'image';
    }

    public function isVideo(): bool
    {
        return $this->file_type === 'video';
    }
}
