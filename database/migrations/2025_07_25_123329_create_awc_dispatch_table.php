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
        Schema::create('awc_distributes_packets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('demand_id');
            $table->integer('hcm_numbers')->default(0);
            $table->integer('thr_numbers')->default(0);
            $table->timestamps();
            $table->foreign('demand_id')->references('id')->on('demands')->onDelete('cascade');
        });

        Schema::create('awc_distributes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('demand_id');
            $table->unsignedBigInteger('sub_lot_id');
            $table->unsignedBigInteger('beneficiary_id');
            $table->unsignedBigInteger('packets_id');

            $table->timestamps();

            // Foreign keys
            $table->foreign('demand_id')->references('id')->on('demands')->onDelete('cascade');
            $table->foreign('sub_lot_id')->references('id')->on('cdpo_to_awc_dispatches')->onDelete('cascade');
            $table->foreign('packets_id')->references('id')->on('awc_distributes_packets')->onDelete('cascade');
            $table->foreign('beneficiary_id')->references('id')->on('beneficery_masters')->onDelete('cascade');
        });

        Schema::table('beneficery_masters', function (Blueprint $table) {
            $table->unsignedBigInteger('awc_id')->nullable()->after('name');
            $table->foreign('awc_id')->references('id')->on('awc')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('awc_dispatch');
    }
};
