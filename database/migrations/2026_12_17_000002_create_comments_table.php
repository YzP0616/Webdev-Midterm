<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('comments')) {
            Schema::create('comments', function (Blueprint $table) {
                $table->id();
                $table->integer('blog_id');
                $table->integer('user_id');
                $table->text('body');
                $table->timestamps();

                $table->foreign('blog_id')
                    ->references('idblogs')
                    ->on('blogs')
                    ->onDelete('cascade');

                $table->foreign('user_id')
                    ->references('blogusers_id')
                    ->on('blogusers')
                    ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
