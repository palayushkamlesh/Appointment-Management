<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('users_id');
            $table->bigInteger('doctors_id');
            $table->bigInteger('slots_id');
            $table->date('date');
            $table->string('symptons', 255);
            $table->string('status', 255);
            $table->string('location', 255);
            $table->string('description', 255);
            $table->bigInteger('contact');
            $table->string('attachment', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
