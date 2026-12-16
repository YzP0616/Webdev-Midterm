<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'idblogs';
    protected $fillable = ['author_id', 'category_id', 'title', 'desccription','body'];

    public function author()    {return $this->belongsTo(User::class, 'author_id'); }
    public function category()    {return $this->belongsTo(Category::class); }
    public function tags()    {return $this->belongsToMany(Tag::class, 'blog_tag', 'blog_id', 'tag_id'); }
}

