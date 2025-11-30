<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'address',
        'image_url',
        'avg_rating',
        'rating_count',
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
