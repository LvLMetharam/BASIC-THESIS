<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            // Drop old foreign key if it exists
            $table->dropForeign(['hospital_id']);
            
            // Add new foreign key referencing hospital_blood_inventory
            $table->foreign('hospital_id')
                  ->references('id')
                  ->on('hospital_blood_inventory')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropForeign(['hospital_id']);
            
            // Optional: revert to original (if you ever had hospitals table)
            $table->foreign('hospital_id')
                  ->references('id')
                  ->on('hospitals')
                  ->onDelete('cascade');
        });
    }
};
