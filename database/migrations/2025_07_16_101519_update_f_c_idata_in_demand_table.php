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
    $table->string('status')->default('demand_generated')->change();
});

        Schema::table('demands', function (Blueprint $table) {
            $table->dropForeign(['fci_id']);
            $table->unsignedBigInteger('fci_id')->change();
            $table->foreign('fci_id')->references('id')->on('users')->onDelete('cascade');
        });
        Schema::dropIfExists('fcis');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('demand', function (Blueprint $table) {
            //
        });
    }
};