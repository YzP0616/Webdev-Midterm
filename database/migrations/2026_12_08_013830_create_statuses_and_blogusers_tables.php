<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('statuses')) {
            Schema::create('statuses', function (Blueprint $table) {
                $table->integer('id', true, false);
                $table->string('name', 45);
                $table->string('display_name', 45);
            });

            DB::table('statuses')->insert([
                ['name' => 'active', 'display_name' => 'Active'],
                ['name' => 'inactive', 'display_name' => 'Inactive'],
                ['name' => 'disable', 'display_name' => 'Disable'],
            ]);
        }

        if (! Schema::hasTable('blogusers')) {
            Schema::create('blogusers', function (Blueprint $table) {
                $table->integer('blogusers_id', true, false);
                $table->string('name', 45);
                $table->string('email', 45);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blogusers');
        Schema::dropIfExists('statuses');
    }
};
