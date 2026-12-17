<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('blogs')) {
            Schema::create('blogs', function (Blueprint $table) {
                $table->integer('idblogs', true, false);
                $table->integer('author_id');
                $table->unsignedBigInteger('category_id')->nullable();
                $table->string('title');
                $table->string('description')->default('');
                $table->longText('body');
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('author_id')
                    ->references('blogusers_id')
                    ->on('blogusers')
                    ->onDelete('cascade');
            });
        } else {
            Schema::table('blogs', function (Blueprint $table) {
                if (! Schema::hasColumn('blogs', 'category_id')) {
                    $table->unsignedBigInteger('category_id')->nullable()->after('author_id');
                }
                if (! Schema::hasColumn('blogs', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
