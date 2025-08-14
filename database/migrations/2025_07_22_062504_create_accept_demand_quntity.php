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
        Schema::table('user_details', function (Blueprint $table) {
            $table->unsignedBigInteger('awc_id')->nullable()->after('user_id');
            $table->unsignedBigInteger('supervisor_id')->nullable()->after('awc_id');

            $table->foreign('awc_id')->references('id')->on('awc')->onDelete('cascade');
            $table->foreign('supervisor_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('accept_demand_awc_quantity', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('demand_id');
            $table->unsignedBigInteger('awc_id');
            $table->unsignedBigInteger('demand_awc_id');
            $table->unsignedBigInteger('created_by');
            $table->foreign('demand_id')->references('id')->on('demands')->onDelete('cascade');
            $table->foreign('demand_awc_id')->references('id')->on('demand_awc')->onDelete('cascade');
            $table->foreign('awc_id')->references('id')->on('awc')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->string('hcm')->nullable();
            $table->string('hcm_unit')->nullable();
            $table->string('thr')->nullable();
            $table->string('thr_unit')->nullable();
            $table->string('status')->nullable();
            $table->string('remark')->nullable();
            $table->timestamps();
        });

        Schema::table('demands', function (Blueprint $table) {
            $table->string('status')->default('demand_generated')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accept_demand_awc_quantity');
    }
};