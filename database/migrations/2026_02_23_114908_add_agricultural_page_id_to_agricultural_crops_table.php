<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('agricultural_crops', function (Blueprint $table) {
        $table->unsignedBigInteger('agricultural_page_id')->nullable()->after('id');

        $table->foreign('agricultural_page_id')
            ->references('id')
            ->on('agricultural_page')
            ->cascadeOnDelete();
    });
}

public function down()
{
    Schema::table('agricultural_crops', function (Blueprint $table) {
        $table->dropForeign(['agricultural_page_id']);
        $table->dropColumn('agricultural_page_id');
    });
}

};
