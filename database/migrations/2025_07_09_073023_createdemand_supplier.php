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
        Schema::create('demand_supervisor', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('demand_id');
            $table->unsignedBigInteger('supervisor_id');

            $table->foreign('demand_id')->references('id')->on('demands')->onDelete('cascade');
            $table->foreign('supervisor_id')->references('id')->on('users')->onDelete('cascade');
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
