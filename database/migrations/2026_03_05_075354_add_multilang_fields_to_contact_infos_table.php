<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_infos', function (Blueprint $table) {
            // لو الأعمدة مش موجودة، نضيفها
            $table->string('company_name_en')->nullable()->after('company_name');
            $table->string('company_name_ar')->nullable()->after('company_name_en');

            $table->string('address_en')->nullable()->after('location_text');
            $table->string('address_ar')->nullable()->after('address_en');
        });
    }

    public function down(): void
    {
        Schema::table('contact_infos', function (Blueprint $table) {
            $table->dropColumn([
                'company_name_en',
                'company_name_ar',
                'address_en',
                'address_ar',
            ]);
        });
    }
};
