<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('blogusers')) {
            return;
        }

        Schema::table('blogusers', function (Blueprint $table) {
            $table->string('name', 255)->change();
            $table->string('email', 255)->change();
        });

        $indexes = Schema::getIndexes('blogusers');
        $hasEmailUnique = false;
        foreach ($indexes as $index) {
            if (($index['unique'] ?? false) && in_array('email', $index['columns'] ?? [], true)) {
                $hasEmailUnique = true;
                break;
            }
        }

        if (! $hasEmailUnique) {
            Schema::table('blogusers', function (Blueprint $table) {
                $table->unique('email');
            });
        }

        Schema::table('blogusers', function (Blueprint $table) {
            if (! Schema::hasColumn('blogusers', 'status_id')) {
                $table->integer('status_id')->nullable()->after('email');
                $table->foreign('status_id')
                    ->references('id')
                    ->on('statuses')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('blogusers', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('blogusers')) {
            return;
        }

        Schema::table('blogusers', function (Blueprint $table) {
            if (Schema::hasColumn('blogusers', 'status_id')) {
                $table->dropForeign(['status_id']);
                $table->dropColumn('status_id');
            }

            if (Schema::hasColumn('blogusers', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
