<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'active',
    ];

    public function services()
    {
        return $this->belongsToMany(Service::class);
    }

    public function neighborhoods()
    {
        return $this->hasMany(CityNeighborhood::class);
    }

    public function nearbyCities()
    {
        return $this->belongsToMany(
            City::class,
            'city_nearby',
            'city_id',
            'nearby_city_id'
        );
    }
}
