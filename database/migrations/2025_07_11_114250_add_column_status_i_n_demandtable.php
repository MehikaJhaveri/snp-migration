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

            $table->enum('status', [
                'demand_generated',
                'supplier_accepted',
                'supplier_dispatched',
                'cancelled',
                'received_at_cdpo',
                'received_at_awc',
                'distributed_to_beneficiary',
            ])->default('demand_generated')->after('id');

            // Add status date fields (correct 'after' chaining)
            $table->date('demand_generated_date')->nullable()->after('status');
            $table->date('supplier_accepted_date')->nullable()->after('demand_generated_date');
            $table->date('supplier_dispatched_date')->nullable()->after('supplier_accepted_date');
            $table->date('cancelled_date')->nullable()->after('supplier_dispatched_date');
            $table->date('received_at_cdpo_date')->nullable()->after('cancelled_date');
            $table->date('received_at_awc_date')->nullable()->after('received_at_cdpo_date');
            $table->date('distributed_to_beneficiary_date')->nullable()->after('received_at_awc_date');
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
