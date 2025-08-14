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
        Schema::create('cdpo_to_awc_dispatches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('demand_id');
            $table->unsignedBigInteger('batch_id');
            $table->unsignedBigInteger('lot_id');
            $table->unsignedBigInteger('awc_id');
            $table->unsignedBigInteger('block_id');
            $table->unsignedBigInteger('created_by');
            $table->foreign('demand_id')->references('id')->on('demands')->onDelete('cascade');
            $table->foreign('batch_id')->references('id')->on('demand_batch')->onDelete('cascade');
            $table->foreign('lot_id')->references('id')->on('demand_dispatch')->onDelete('cascade');
            $table->foreign('awc_id')->references('id')->on('awc')->onDelete('cascade');
            $table->foreign('block_id')->references('id')->on('blocks')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->string('recieved_hcm')->nullable();
            $table->string('recieved_thr')->nullable();
            $table->string('remark')->nullable();
            $table->timestamps();
        });

        Schema::create('awc_acceptances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('demand_id');
            $table->unsignedBigInteger('batch_id');
            $table->unsignedBigInteger('lot_id');
            $table->unsignedBigInteger('sub_lot_id');
            $table->unsignedBigInteger('awc_id');
            $table->unsignedBigInteger('block_id');
            $table->unsignedBigInteger('created_by');
            $table->foreign('demand_id')->references('id')->on('demands')->onDelete('cascade');
            $table->foreign('batch_id')->references('id')->on('demand_batch')->onDelete('cascade');
            $table->foreign('lot_id')->references('id')->on('demand_dispatch')->onDelete('cascade');
            $table->foreign('sub_lot_id')->references('id')->on('cdpo_to_awc_dispatches')->onDelete('cascade');
            $table->foreign('awc_id')->references('id')->on('awc')->onDelete('cascade');
            $table->foreign('block_id')->references('id')->on('blocks')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->string('recieved_hcm')->nullable();
            $table->string('recieved_thr')->nullable();
            $table->string('remark')->nullable();
            $table->timestamps();
        });

        Schema::table('demand_ingredient_sources', function (Blueprint $table) {
            $table->string('type')->nullable();
        });

        Schema::table('demand_lab_reports', function (Blueprint $table) {
            $table->string('type')->nullable();
            $table->bigInteger('quantity')->nullable();
            $table->string('status')->default('fail')->change();
        });

        // Optional: enforce allowed values for status
        DB::statement("ALTER TABLE demand_lab_reports ADD CONSTRAINT status_check CHECK (status IN ('pass','fail'));");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('awc_acceptances');
        Schema::dropIfExists('cdpo_to_awc_dispatches');

        Schema::table('demand_ingredient_sources', function (Blueprint $table) {
            $table->dropColumn('type');
        });

        Schema::table('demand_lab_reports', function (Blueprint $table) {
            $table->dropColumn(['type','quantity']);
            // Optionally drop the check constraint
            // DB::statement("ALTER TABLE demand_lab_reports DROP CONSTRAINT status_check;");
        });
    }
};