<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $table = 'posts';

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        "yt_iframe",
        'meta_title',
        'meta_description',
        'meta_keyword',
        'status',
        'created_by',
    ];


    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * status: 1 = published (visible on the site), 0 = hidden.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 1);
    }
}
