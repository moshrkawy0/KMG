<?php

// database/migrations/xxxx_xx_xx_create_agricultural_page_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('agricultural_page', function (Blueprint $table) {
            $table->id();

            // Hero
            $table->string('hero_title')->default('Agricultural Activities');
            $table->string('hero_subtitle')->nullable();
            $table->string('hero_image')->nullable(); // path في storage

            // Overview
            $table->string('overview_title')->nullable();
            $table->text('overview_description')->nullable();
            $table->string('overview_image')->nullable();
            $table->string('overview_feddans')->default('900');
            $table->string('overview_project')->default('1.5M');
            $table->string('overview_since')->default('2022');

            // National Project (West Minya)
            $table->string('national_title')->nullable();
            $table->text('national_description')->nullable();
            $table->string('national_image')->nullable();

            // Forage Export
            $table->string('forage_title')->nullable();
            $table->text('forage_description')->nullable();
            $table->string('forage_image')->nullable();

            // Vision
            $table->text('vision_quote')->nullable();

            $table->timestamps();
        });

        // نضيف صف واحد افتراضي
        DB::table('agricultural_page')->insert([
            'id' => 1,
            'hero_title' => 'Agricultural Activities',
            'hero_subtitle' => 'Sustainable farming and land reclamation',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('agricultural_page');
    }
};

