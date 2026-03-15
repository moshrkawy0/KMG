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
    Schema::create('branch_contacts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
        $table->enum('type', ['phone', 'whatsapp', 'email', 'fax'])->default('phone');
        $table->string('label')->nullable();  // e.g. "Sales", "Support"
        $table->string('value');              // الرقم أو الإيميل
        $table->integer('sort_order')->default(0);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('branch_contacts');
}

};
