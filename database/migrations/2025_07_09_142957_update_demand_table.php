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
            $table->string('quantity_unit')->after('quantity')->nullable();
            $table->string('hcm_unit')->after('hcm_number')->nullable();
            $table->string('thr_unit')->after('thr_number')->nullable();
            $table->dropColumn('awc');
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
