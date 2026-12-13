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

    /**
     * Extract the YouTube video id from whatever was saved in yt_iframe:
     * a watch/share/shorts/embed URL, or a full <iframe> embed code.
     */
    public static function youtubeId(?string $value): ?string
    {
        if (!$value) {
            return null;
        }
        $pattern = '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:[^"\'\s]*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~';

        return preg_match($pattern, $value, $m) ? $m[1] : null;
    }

    /**
     * Safe embed URL built from the video id only (never the raw input).
     */
    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        $id = self::youtubeId($this->yt_iframe);

        return $id ? 'https://www.youtube-nocookie.com/embed/' . $id : null;
    }
}
