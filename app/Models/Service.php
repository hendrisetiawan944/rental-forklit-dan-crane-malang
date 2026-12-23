<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Service extends Model {
    protected $fillable = ['title','category','brand_model','slug','excerpt','description','specifications','capacity','price_label','daily_rate','operator_daily_rate','delivery_fee','pickup_fee','image','is_published','views'];
    protected $casts = ['is_published' => 'boolean'];

    public function getDisplayImageAttribute(): ?string
    {
        return $this->image;
    }

    public function getDisplayImageUrlAttribute(): string
    {
        return \App\Support\ImageUrl::resolve($this->display_image);
    }
}
