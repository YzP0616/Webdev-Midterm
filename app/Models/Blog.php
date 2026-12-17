<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'idblogs';

    protected $fillable = ['author_id', 'category_id', 'title', 'description', 'body'];

    public function author()
    {
        return $this->belongsTo(BlogUser::class, 'author_id', 'blogusers_id')->withTrashed();
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'blog_tag', 'blog_id', 'tag_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'blog_id', 'idblogs');
    }
}
