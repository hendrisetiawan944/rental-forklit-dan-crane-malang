<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Testimonial extends Model {
    protected $fillable = ['name','company','content','is_published'];
    protected $casts = ['is_published' => 'boolean'];
}
