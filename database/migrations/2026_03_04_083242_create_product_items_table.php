<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('product_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            
            // معلومات أساسية
            $table->string('sku')->unique(); // رقم القطعة الفريد
            $table->string('name_en');
            $table->string('name_ar')->nullable();
            $table->string('model_number')->nullable(); // رقم الموديل
            
            // المخزون والسعر
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('compare_price', 10, 2)->nullable(); // سعر المقارنة (قبل الخصم)
            $table->integer('stock_quantity')->default(0);
            $table->boolean('in_stock')->default(true);
            
            // الصور والمواصفات
            $table->string('image')->nullable();
            $table->json('attributes')->nullable(); // ألوان، أحجام، مواصفات إضافية JSON
            $table->json('specifications')->nullable(); // مواصفات تقنية
            
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            
            // Indexes
            $table->index('product_id');
            $table->index('sku');
            $table->index('in_stock');
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_items');
    }
};