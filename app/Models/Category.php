<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'description',
        'sort_order',
        'active',
    ];
    //
    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function faqs()
    {
        return $this->hasMany(Faq::class);
    }

    public function pricingTiers()
    {
        return $this->hasMany(PricingTier::class);
    }
}
