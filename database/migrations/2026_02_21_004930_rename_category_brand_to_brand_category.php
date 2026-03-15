<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('category_brand', 'brand_category');
    }

    public function down(): void
    {
        Schema::rename('brand_category', 'category_brand');
    }
};
