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
        Schema::table('demand_lab_reports', function (Blueprint $table) {
            $table->enum('status', [
                'pass',
                'failed',

            ])->default('failed')->after('remarks');
        });
        Schema::create('demand_batch', function (Blueprint $table) {
            $table->id();
            $table->BigInteger('batch_no')->unique();
            $table->BigInteger('no_of_pkt');
            $table->date('manufctr_date');
            $table->date('expiry_date');
            $table->string('remark')->nullable();
            $table->unsignedBigInteger('demand_id');
            $table->unsignedBigInteger('created_by');
            $table->foreign('demand_id')->references('id')->on('demands')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');

            $table->timestamps();
        });
        Schema::create('demand_dispatch', function (Blueprint $table) {
            $table->id();
            $table->BigInteger('no_of_pkt');
            $table->string('remark')->nullable();
            $table->unsignedBigInteger('demand_id');
            $table->unsignedBigInteger('created_by');
            $table->foreign('demand_id')->references('id')->on('demands')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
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
