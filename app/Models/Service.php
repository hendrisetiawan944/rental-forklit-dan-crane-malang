<?php

namespace App\Models;

use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['title', 'category', 'brand_model', 'slug', 'excerpt', 'description', 'specifications', 'capacity', 'price_label', 'daily_rate', 'operator_daily_rate', 'delivery_fee', 'pickup_fee', 'image', 'is_published', 'views'];

    protected $casts = ['is_published' => 'boolean'];

    public function getImageUrlAttribute(): ?string
    {
        return MediaStorage::url($this->image);
    }

    public function getDisplayImageAttribute(): ?string
    {
<<<<<<< HEAD
        return $this->image_url;
=======
        return $this->image;
    }

    public function getDisplayImageUrlAttribute(): string
    {
        return \App\Support\ImageUrl::resolve($this->display_image);
>>>>>>> origin/main
    }
}
