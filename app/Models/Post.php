<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'category_id',
        'user_id',
        'image',
        'title',
        'description',
        'status',
    ];

    // Relationship: A post belongs to a category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relationship: A post belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // Relationship: A post can have many comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Scope: Get only active posts
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 1);
    }

    // Scope: Get posts of a specific user
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    // Accessor: Status badge
    public function getBadgeAttribute()
    {
        if ($this->status) {
            return '<span class="badge rounded-pill p-2 text-white text-bg-success">Published</span>';
        }

        return '<span class="badge rounded-pill p-2 text-white text-bg-warning">Draft</span>';
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', 1);
    }
}
