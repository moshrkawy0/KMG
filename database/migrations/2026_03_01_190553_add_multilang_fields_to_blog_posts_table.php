<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->string('title_en')->nullable()->after('title');
            $table->string('title_ar')->nullable()->after('title_en');

            $table->text('excerpt_en')->nullable()->after('excerpt');
            $table->text('excerpt_ar')->nullable()->after('excerpt_en');

            $table->longText('body_en')->nullable()->after('body');
            $table->longText('body_ar')->nullable()->after('body_en');
        });
    }

    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropColumn([
                'title_en',
                'title_ar',
                'excerpt_en',
                'excerpt_ar',
                'body_en',
                'body_ar',
            ]);
        });
    }
};
