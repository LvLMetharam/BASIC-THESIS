<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_inventory_batches', function (Blueprint $table) {
            $table->id();
            $table->string('hospital_name');
            $table->string('blood_type');
            $table->integer('quantity')->default(0);
            $table->dateTime('collected_at')->nullable();
            $table->dateTime('expiry_date')->nullable();
            $table->string('status')->default('available'); // available, used, expired
            $table->unsignedBigInteger('donation_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_inventory_batches');
    }
};