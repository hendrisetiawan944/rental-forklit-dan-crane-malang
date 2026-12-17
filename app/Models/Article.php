<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Article extends Model {
    protected $fillable = ['title','slug','excerpt','content','category_id','image','seo_title','meta_description','status','published_at','views'];
    protected $casts = ['published_at' => 'datetime'];
    public function category() { return $this->belongsTo(Category::class); }
}
