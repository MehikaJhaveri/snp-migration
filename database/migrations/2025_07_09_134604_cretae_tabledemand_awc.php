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
        Schema::create('demand_awc', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('demand_id');
            $table->unsignedBigInteger('awc_id');

            $table->foreign('demand_id')->references('id')->on('demands')->onDelete('cascade');
            $table->foreign('awc_id')->references('id')->on('awc')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
