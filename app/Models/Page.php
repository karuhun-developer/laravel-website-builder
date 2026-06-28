<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Page extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'html',
        'css',
        'js',
        'gjsData',
        'thumbnail',
        'status',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'gjsData' => 'array',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Page $page) {
            if (empty($page->slug)) {
                $page->slug = Str::slug($page->name);
            }
        });

        static::updating(function (Page $page) {
            if ($page->isDirty('name') && ! $page->isDirty('slug')) {
                $page->slug = Str::slug($page->name);
            }
        });
    }

    public function media(): HasMany
    {
        return $this->hasMany(PageMedia::class);
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }
}
