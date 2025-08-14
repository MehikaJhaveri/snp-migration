<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

       Schema::table('demands', function (Blueprint $table) {
    $table->string('status')->default('demand_generated')->change();
});
        Schema::create('demand_ingredient_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->BigInteger('price');
            $table->BigInteger('quantity');
            $table->string('seller_name');
            $table->string('bill');
            $table->unsignedBigInteger('demand_id');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('unit_id');
            $table->foreign('demand_id')->references('id')->on('demands')->onDelete('cascade');
            $table->foreign('unit_id')->references('id')->on('units')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');

            $table->timestamps();
        });
        Schema::table('demands', function (Blueprint $table) {

            $table->dropColumn([
                'demand_generated_date',
                'supplier_accepted_date',
                'supplier_dispatched_date',
                'cancelled_date',
                'received_at_cdpo_date',
                'received_at_awc_date',
                'distributed_to_beneficiary_date',
            ]);
        });
        Schema::create('demand_status', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('demand_id');
            $table->unsignedBigInteger('created_by');
            $table->foreign('demand_id')->references('id')->on('demands')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->string('status');
            $table->string('reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_demandingredient_sources');
    }
};