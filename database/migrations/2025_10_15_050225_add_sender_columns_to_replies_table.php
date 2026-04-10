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
    Schema::table('replies', function (Blueprint $table) {
        $table->string('sender_type')->nullable(); // 'donor' or 'healthcare'
        $table->unsignedBigInteger('sender_id')->nullable();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down()
{
    Schema::table('replies', function (Blueprint $table) {
        $table->dropColumn(['sender_type', 'sender_id']);
    });
}

};
