<?php

namespace App\Models;

use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = ['title', 'slug', 'excerpt', 'content', 'category_id', 'image', 'seo_title', 'meta_description', 'status', 'published_at', 'views'];

    protected $casts = ['published_at' => 'datetime'];
<<<<<<< HEAD

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaStorage::url($this->image);
    }
=======
    public function getImageUrlAttribute(): string { return \App\Support\ImageUrl::resolve($this->image); }
    public function category() { return $this->belongsTo(Category::class); }
>>>>>>> origin/main

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
