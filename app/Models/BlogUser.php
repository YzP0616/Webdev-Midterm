<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogUser extends Model
{
    use SoftDeletes;

    protected $table = 'blogusers';

    protected $primaryKey = 'blogusers_id';

    public $timestamps = false;

    protected $fillable = ['name', 'email', 'status_id'];

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id')->withDefault([
            'name' => 'no status',
            'display_name' => 'No status',
        ]);
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class, 'author_id', 'blogusers_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'user_id', 'blogusers_id');
    }
}
