<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_infos', function (Blueprint $table) {
            if (!Schema::hasColumn('contact_infos', 'section_image')) {
                $table->string('section_image')->nullable()->after('email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contact_infos', function (Blueprint $table) {
            if (Schema::hasColumn('contact_infos', 'section_image')) {
                $table->dropColumn('section_image');
            }
        });
    }
};
