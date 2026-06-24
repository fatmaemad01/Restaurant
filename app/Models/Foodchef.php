<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class Foodchef extends Model
{
    protected $fillable = ['name', 'speciality', 'image'];

    protected $appends = ['image_url'];

    protected $hidden = ['image'];

    public function getImageUrlAttribute($value)
    {
        if (!isset($this->attributes['image'])) {
            return null;
        }

        return asset('chefimage/' . $this->attributes['image']);
    }

    public function getImagePathAttribute()
    {
        $image = $this->attributes['image'] ?? null;

        if (!$image) {
            return null;
        }

        return Str::startsWith($image, 'http')
            ? $image
            : asset('chefimage/' . $image);
    }

    public function getNameAttribute($value)
    {
        return ucwords(strtolower($value));
    }

}
