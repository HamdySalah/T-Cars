<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'city_id',
        'title',
        'brand',
        'model',
        'year',
        'price',
        'status',
        'description',
    ];

    public function user(): Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function city(): Relations\BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function images(): Relations\HasMany
    {
        return $this->hasMany(CarImage::class);
    }

    // Query scopes for filtering
    public function scopeFilterCity($query, $cityId = null)
    {
        return $query->when($cityId, fn($q) => $q->where('city_id', $cityId));
    }

    public function scopeFilterStatus($query, $status = null)
    {
        return $query->when($status, fn($q) => $q->where('status', $status));
    }
}