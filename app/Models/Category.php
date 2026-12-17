<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public const DEFAULT_COLOR = 'secondary';

    public const PALETTE = [
        'primary' => 'Blue',
        'success' => 'Green',
        'danger' => 'Red',
        'warning' => 'Amber',
        'info' => 'Cyan',
        'secondary' => 'Gray',
    ];

    protected $fillable = ['name', 'color'];

    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }

    public function resolvedColor(): string
    {
        $color = $this->color ?? self::DEFAULT_COLOR;

        return array_key_exists($color, self::PALETTE) ? $color : self::DEFAULT_COLOR;
    }

    public function badgeClasses(): string
    {
        $color = $this->resolvedColor();

        return "bg-{$color}-subtle text-{$color}-emphasis border border-{$color}-subtle";
    }
}
