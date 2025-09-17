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
    Schema::table('hospitals', function (Blueprint $table) {
        $table->string('name')->nullable();
        $table->string('address')->nullable();
        $table->string('phone')->nullable();
        $table->string('hours')->nullable();
        $table->string('image')->nullable(); // hospital photo
        $table->decimal('latitude', 10, 7)->nullable();
        $table->decimal('longitude', 10, 7)->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hospitals', function (Blueprint $table) {
            //
        });
    }
};
