<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Service extends Model {
    protected $fillable = ['title','category','brand_model','slug','excerpt','description','specifications','capacity','price_label','daily_rate','operator_daily_rate','delivery_fee','pickup_fee','image','is_published','views'];
    protected $casts = ['is_published' => 'boolean'];

    public function getDisplayImageAttribute(): ?string
    {
        if ($this->image) {
            return $this->image;
        }

        $label = strtolower(implode(' ', array_filter([
            $this->category,
            $this->title,
            $this->brand_model,
            $this->capacity,
        ])));

        return match (true) {
            str_contains($label, 'forklift') => 'content/EzCUXUWK2SgfRJKz08sNmdCblIeLaedo6pBgUCzU.jpg',
            str_contains($label, 'truck crane') => 'content/YySYKbcMLJCrmqlOK2w3L7Q1kpJpslgwb2T6Zox1.jpg',
            str_contains($label, 'crane') => 'content/f3HcYR4RsizpO708uTl6L9ssnTMHWvq5kEVJQX8A.webp',
            default => null,
        };
    }
}
