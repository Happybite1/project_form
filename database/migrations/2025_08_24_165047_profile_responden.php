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
        Schema::create('profile_responden', function (Blueprint $table) {
            $table->string('name')->primary();
            $table->string('phone');
            $table->string('email');
            $table->string('gender');
            $table->string('age');
            $table->string('education');
            $table->string('religion');
            $table->string('status');
            $table->integer('children');
            $table->string('occupation');
            $table->string('address');
            $table->string('business');
            $table->string('business_address');
            $table->integer('revenue');
            $table->string('main_business');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profile_responden');
    }
};
