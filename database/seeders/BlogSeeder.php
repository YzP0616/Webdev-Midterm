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
        DB::table('categories')->insert([
        ['name' => 'Laravel'],
        ['name' => 'PHP'],
        ['name' => 'Tutorial'],
        ]);

        DB::table('tags')->insert([
        ['name' => 'eloquent'],
        ['name' => 'beginner'],
        ['name' => 'tips'],
        ['name' => 'database'],
    ]);
    }
}
