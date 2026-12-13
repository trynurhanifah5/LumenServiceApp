<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public $timestamps = true;

    protected $table = 'posts';

    protected $fillable = [
        'title',
        'content',
        'slug',
        'status',
        'views_count',
        'user_id',
        'published_at',
        'image',
    ];

    /** ----- Relationship ----- */

    /**
     * Get the user for the blog post.
     * Menghubungkan model Post dengan model User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the comments for the blog post.
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}