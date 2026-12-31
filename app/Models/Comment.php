<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'user_id',
        'post_id',
        'comment',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function getBadgeAttribute()
    {
        return match ($this->status) {
            'approved' => '<span class="badge bg-success rounded-pill">Approved</span>',
            'pending' => '<span class="badge bg-warning rounded-pill">Pending</span>',
            'rejected' => '<span class="badge bg-danger rounded-pill">Rejected</span>',
            default => '<span class="badge bg-secondary rounded-pill">Unknown</span>',
        };
    }
}
