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
        Schema::create('demand_lab_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demand_id')->constrained('demands')->onDelete('cascade');
            $table->string('lab_name');
            $table->date('test_report_date');
            $table->string('report');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demand_lab_reports');
    }
};
