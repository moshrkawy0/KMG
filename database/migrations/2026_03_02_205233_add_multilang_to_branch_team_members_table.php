<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('branch_team_members', function (Blueprint $table) {
            if (! Schema::hasColumn('branch_team_members', 'name_en')) {
                $table->string('name_en')->nullable()->after('name');
            }
            if (! Schema::hasColumn('branch_team_members', 'name_ar')) {
                $table->string('name_ar')->nullable()->after('name_en');
            }

            if (! Schema::hasColumn('branch_team_members', 'position_en')) {
                $table->string('position_en')->nullable()->after('position');
            }
            if (! Schema::hasColumn('branch_team_members', 'position_ar')) {
                $table->string('position_ar')->nullable()->after('position_en');
            }
        });
    }

    public function down(): void
    {
        Schema::table('branch_team_members', function (Blueprint $table) {
            $cols = ['name_en', 'name_ar', 'position_en', 'position_ar'];

            foreach ($cols as $col) {
                if (Schema::hasColumn('branch_team_members', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

