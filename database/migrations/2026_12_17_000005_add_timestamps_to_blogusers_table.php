<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('blogusers')) {
            Schema::table('blogusers', function (Blueprint $table) {
                if (! Schema::hasColumn('blogusers', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (! Schema::hasColumn('blogusers', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable();
                }
            });

            DB::table('blogusers')
                ->whereNull('created_at')
                ->update([
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('blogusers')) {
            Schema::table('blogusers', function (Blueprint $table) {
                if (Schema::hasColumn('blogusers', 'created_at')) {
                    $table->dropColumn('created_at');
                }
                if (Schema::hasColumn('blogusers', 'updated_at')) {
                    $table->dropColumn('updated_at');
                }
            });
        }
    }
};
