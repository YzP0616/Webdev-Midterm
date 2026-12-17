<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['blog_id', 'user_id', 'body'];

    public function blog()
    {
        return $this->belongsTo(Blog::class, 'blog_id', 'idblogs');
    }

    public function author()
    {
        return $this->belongsTo(BlogUser::class, 'user_id', 'blogusers_id')->withTrashed();
    }
}
