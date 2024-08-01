<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'short_description',
        'content',
        'featured_image',
        'is_active',
        'is_featured',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(PostCategory::class);
    }
}
