<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void {
        Schema::table('donors', function (Blueprint $table) {
            $table->integer('bloopy_points')->default(0);
        });
    }
    public function down(): void {
        Schema::table('donors', function (Blueprint $table) {
            $table->dropColumn('bloopy_points');
        });
    }
};
