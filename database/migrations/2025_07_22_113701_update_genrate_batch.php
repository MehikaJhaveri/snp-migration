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
        // \DB::statement("ALTER TABLE `demand_batch` CHANGE `no_of_pkt` `hcm_no_of_pkt` BIGINT NOT NULL;");
        // \DB::statement("ALTER TABLE `demand_batch` CHANGE `remark` `remark` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL;");
        // \DB::statement("ALTER TABLE `demand_batch` CHANGE `manufctr_date` `hcm_manufctr_date` DATE NOT NULL;");
        // \DB::statement("ALTER TABLE `demand_batch` CHANGE `expiry_date` `hcm_expiry_date` DATE NOT NULL;");

        // Schema::table('demand_batch', function (Blueprint $table) {
        //     $table->integer('hcm_no_of_pkt')->nullable()->after('demand_id')->change();
        //     $table->date('hcm_manufctr_date')->nullable()->after('demand_id')->change();
        //     $table->date('hcm_expiry_date')->nullable()->after('demand_id')->change();
        //     $table->string('thr_no_of_pkt')->nullable()->after('demand_id');
        //     $table->date('thr_manufctr_date')->nullable()->after('demand_id');
        //     $table->date('thr_expiry_date')->nullable()->after('demand_id');
        //     $table->dropColumn('batch_no');
        // });

        Schema::table('demand_dispatch', function (Blueprint $table) {
            $table->integer('hcm_no_of_pkt')->nullable()->after('demand_id');
            $table->string('thr_no_of_pkt')->nullable()->after('demand_id');
            // $table->unsignedBigInteger('batch_id')->nullable()->after('demand_id');
            // $table->unsignedBigInteger('block_id')->nullable()->after('demand_id');
            // $table->foreign('block_id')->references('id')->on('blocks')->onDelete('cascade');
            // $table->foreign('batch_id')->references('id')->on('demand_batch')->onDelete('cascade');
        });
        //
        // Schema::dropIfExists('accept_demand_awc_quantity');
        // Schema::create('cdpo_acceptances', function (Blueprint $table) {
        //     $table->id();
        //     $table->unsignedBigInteger('demand_id');
        //     $table->unsignedBigInteger('batch_id');
        //     $table->unsignedBigInteger('lot_id');
        //     $table->unsignedBigInteger('block_id');
        //     $table->unsignedBigInteger('created_by');
        //     $table->foreign('demand_id')->references('id')->on('demands')->onDelete('cascade');
        //     $table->foreign('batch_id')->references('id')->on('demand_batch')->onDelete('cascade');
        //     $table->foreign('lot_id')->references('id')->on('demand_dispatch')->onDelete('cascade');
        //     $table->foreign('block_id')->references('id')->on('blocks')->onDelete('cascade');
        //     $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
        //     $table->string('recieved_hcm')->nullable();
        //     $table->string('recieved_thr')->nullable();
        //     $table->string('remark')->nullable();
        //     $table->timestamps();
        // });
    }

    /**
     * Reverse the migrations.cdpo_to_awc_dispatches
     */
    public function down(): void
    {
        //
    }
};
