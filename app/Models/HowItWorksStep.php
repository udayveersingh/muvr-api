<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HowItWorksStep extends Model
{
    //
    protected $fillable = [
        'page_content_id',
        'step_number',
        'title',
        'description',
        'sort_order',
    ];
 
    // Always eager load so ->state() in the table can access it
    protected $with = ['pageContent.category', 'pageContent.city'];
 
    public function pageContent(): BelongsTo
    {
        return $this->belongsTo(PageContent::class);
    }
}
