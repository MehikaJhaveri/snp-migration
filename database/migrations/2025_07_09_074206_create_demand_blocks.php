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
        Schema::create('demand_block', function (Blueprint $table) {
           $table->id();

            $table->unsignedBigInteger('demand_id');
            $table->unsignedBigInteger('block_id');

            $table->foreign('demand_id')->references('id')->on('demands')->onDelete('cascade');
            $table->foreign('block_id')->references('id')->on('blocks')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demand_blocks');
    }
};
