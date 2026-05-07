<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DifferenceCard extends Model
{
    //
    protected $fillable = [
        'page_content_id',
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
