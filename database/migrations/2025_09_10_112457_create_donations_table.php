<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
// 2025_09_10_112457_create_donations_table.php

public function up()
{
    Schema::create('donations', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('donor_id');
        $table->unsignedBigInteger('hospital_id'); // reference hospital
        $table->string('blood_type');
        $table->integer('quantity');
        $table->timestamps();

        // Relationships
        $table->foreign('donor_id')->references('id')->on('donors')->onDelete('cascade');
        $table->foreign('hospital_id')->references('id')->on('hospital_inventories')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};

