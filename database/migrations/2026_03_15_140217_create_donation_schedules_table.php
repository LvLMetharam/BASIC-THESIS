<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Donor info
            $table->string('full_name');
            $table->unsignedInteger('age');
            $table->string('sex', 20);
            $table->string('blood_type', 20)->nullable()->default('Unknown');
            $table->string('contact_number');
            $table->string('email');
            $table->text('home_address');

            // Schedule info
            $table->enum('donation_type', ['walk_in', 'home_service']);
            $table->string('hospital_name')->nullable(); // for walk-in
            $table->date('preferred_date');
            $table->time('preferred_time');
            $table->text('collection_address')->nullable(); // for home service

            // Health info
            $table->boolean('donated_last_3_months')->default(false);
            $table->boolean('has_medical_conditions')->default(false);
            $table->string('medical_condition_details')->nullable();
            $table->boolean('taking_medications')->default(false);
            $table->string('medication_details')->nullable();

            // Extra
            $table->text('additional_notes')->nullable();

            // Workflow
            $table->enum('status', ['pending', 'approved', 'completed', 'cancelled'])->default('pending');

            $table->timestamps();

            $table->index(['preferred_date', 'preferred_time']);
            $table->index(['donation_type', 'preferred_date', 'preferred_time']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_schedules');
    }
};