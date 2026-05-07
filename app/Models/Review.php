<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Review extends Model
{
    //
      protected $fillable = [
        'name',
        'location',
        'service',
        'rating',
        'body',
        'active',
    ];
 
    protected $casts = [
        'active' => 'boolean',
    ];
 
    // Scope used in HomeController: Review::active()->take(3)->get()
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }
}
