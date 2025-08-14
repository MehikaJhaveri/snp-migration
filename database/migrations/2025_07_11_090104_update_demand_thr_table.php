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
        Schema::table('demands', function (Blueprint $table) {
            $table->dropColumn(['hcm_number', 'hcm_unit', 'thr_number', 'thr_unit']);
        });
        Schema::table('demand_awc', function (Blueprint $table) {
            $table->string('hcm')->after('awc_id')->nullable();
            $table->string('hcm_unit')->after('hcm')->nullable();
            $table->string('thr')->after('hcm_unit')->nullable();
            $table->string('thr_unit')->after('thr')->nullable();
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
