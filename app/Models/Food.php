<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Food extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'price', 'description', 'image', 'category_id'];
    
    protected $appends = ['image_url'];

    protected $hidden = ['image'];

    public function carts()
    {
        return $this->hasMany(Cart::class, 'food_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute($value)
    {
        if (!isset($this->attributes['image'])) {
            return null;
        }

        return asset('foodimage/' . $this->attributes['image']);
    }

    public function getImagePathAttribute()
    {
        return Str::startsWith($this->image, 'http')
            ? $this->image
            : asset('foodimage/' . $this->image);
    }

    public function getTitleAttribute($value)
    {
        return ucwords(strtolower($value));
    }


}
