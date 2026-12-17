<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Laravel', 'PHP', 'Tutorial'] as $category) {
            \App\Models\Category::firstOrCreate(['name' => $category]);
        }

        foreach (['eloquent', 'beginner', 'tips', 'database'] as $tag) {
            \App\Models\Tag::firstOrCreate(['name' => $tag]);
        }
    }
}
