<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('categories') && ! Schema::hasColumn('categories', 'color')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->string('color', 30)->nullable()->after('name');
            });

            $defaults = [
                'laravel' => 'danger',
                'php' => 'primary',
                'tutorial' => 'success',
            ];

            foreach ($defaults as $name => $color) {
                DB::table('categories')
                    ->whereRaw('LOWER(name) = ?', [$name])
                    ->whereNull('color')
                    ->update(['color' => $color]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('categories') && Schema::hasColumn('categories', 'color')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn('color');
            });
        }
    }
};
