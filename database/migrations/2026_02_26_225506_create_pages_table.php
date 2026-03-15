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
    Schema::create('pages', function (Blueprint $table) {
        $table->id();

        // أساسي
        $table->string('title');
        $table->string('slug')->unique();

        // WhatsApp
        $table->string('whatsapp_number')->nullable();

        // Hero
        $table->string('hero_heading')->nullable();
        $table->text('hero_intro')->nullable();
        $table->string('hero_image')->nullable();

        // About
        $table->longText('about_block')->nullable();
        $table->string('about_image')->nullable();

        // Partners
        $table->text('partners_intro')->nullable();
        $table->json('partners')->nullable();

        // Manufacturing & Investment
        $table->longText('manufacturing_block')->nullable();
        $table->string('manufacturing_image')->nullable();
        $table->longText('investment_block')->nullable();
        $table->string('investment_image')->nullable();

        // Vision & Values
        $table->text('vision')->nullable();
        $table->text('mission')->nullable();
        $table->json('values')->nullable();

        // Board Message
        $table->longText('board_message')->nullable();
        $table->string('board_image')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
