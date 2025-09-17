<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hospital_inventories', function (Blueprint $table) {
            $table->id();
            $table->string('hospital_name');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->integer('supply_a')->default(0);
            $table->integer('supply_b')->default(0);
            $table->integer('supply_o')->default(0);
            $table->integer('supply_ab')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospital_inventories');
    }
};
