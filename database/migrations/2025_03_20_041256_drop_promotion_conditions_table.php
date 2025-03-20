<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::dropIfExists('promotion_conditions');
    }

    public function down()
    {
        // If you want to recreate the table in case of rollback
        Schema::create('promotion_conditions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vg_promotion_id');
            $table->string('xz_condition_type');
            $table->string('xz_condition_value');
            $table->timestamps();
        });
    }
};
