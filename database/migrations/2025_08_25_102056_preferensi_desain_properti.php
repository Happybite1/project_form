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
        Schema::create('preferensi_desain_properti', function (Blueprint $table) {
            $table->string('name')->primary();
            $table->string('developer_1')->nullable();
            $table->string('developer_2')->nullable();
            $table->string('developer_3')->nullable();
            $table->string('developer_4')->nullable();
            $table->string('developer_5')->nullable();
            $table->string('developer_6')->nullable();
            $table->string('developer_7')->nullable();
            $table->string('developer_8')->nullable();
            $table->string('developer_9')->nullable();
            $table->string('developer_10')->nullable();
            $table->string('developer_value1')->nullable();
            $table->string('developer_value2')->nullable();
            $table->string('developer_value3')->nullable();
            $table->string('developer_value4')->nullable();
            $table->string('developer_value5')->nullable();
            $table->string('developer_value6')->nullable();
            $table->string('developer_value7')->nullable();
            $table->string('developer_value8')->nullable();
            $table->string('developer_value9')->nullable();
            $table->string('developer_value10')->nullable();
            $table->string('developer_properti1')->nullable();
            $table->string('developer_properti2')->nullable();
            $table->string('developer_properti3')->nullable();
            $table->string('developer_properti4')->nullable();
            $table->string('developer_properti5')->nullable();
            $table->string('developer_properti6')->nullable();
            $table->string('developer_properti7')->nullable();
            $table->string('developer_properti8')->nullable();
            $table->string('developer_properti9')->nullable();
            $table->string('developer_properti10')->nullable();
            $table->string('developer_properti_value1')->nullable();
            $table->string('developer_properti_value2')->nullable();
            $table->string('developer_properti_value3')->nullable();
            $table->string('developer_properti_value4')->nullable();
            $table->string('developer_properti_value5')->nullable();
            $table->string('developer_properti_value6')->nullable();
            $table->string('developer_properti_value7')->nullable();
            $table->string('developer_properti_value8')->nullable();
            $table->string('developer_properti_value9')->nullable();
            $table->string('developer_properti_value10')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preferensi_desain_properti');
    }
};
