<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tractor_models', function (Blueprint $table) {
            if (!Schema::hasColumn('tractor_models', 'engine')) {
                $table->string('engine')->nullable()->after('horsepower');
            }

            if (!Schema::hasColumn('tractor_models', 'description')) {
                $table->text('description')->nullable()->after('engine');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tractor_models', function (Blueprint $table) {
            $table->dropColumn(['engine', 'description']);
        });
    }
};
