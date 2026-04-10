<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('donations')) {
            Schema::table('donations', function (Blueprint $table) {
                if (!Schema::hasColumn('donations', 'donated_at')) {
                    $table->dateTime('donated_at')->nullable()->after('quantity');
                }

                if (!Schema::hasColumn('donations', 'expiry_date')) {
                    $table->dateTime('expiry_date')->nullable()->after('donated_at');
                }

                if (!Schema::hasColumn('donations', 'hospital_id')) {
                    $table->unsignedBigInteger('hospital_id')->nullable()->after('expiry_date');
                }

                if (!Schema::hasColumn('donations', 'hospital_name')) {
                    $table->string('hospital_name')->nullable()->after('hospital_id');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('donations')) {
            Schema::table('donations', function (Blueprint $table) {
                if (Schema::hasColumn('donations', 'hospital_name')) {
                    $table->dropColumn('hospital_name');
                }

                if (Schema::hasColumn('donations', 'hospital_id')) {
                    $table->dropColumn('hospital_id');
                }

                if (Schema::hasColumn('donations', 'expiry_date')) {
                    $table->dropColumn('expiry_date');
                }

                if (Schema::hasColumn('donations', 'donated_at')) {
                    $table->dropColumn('donated_at');
                }
            });
        }
    }
};