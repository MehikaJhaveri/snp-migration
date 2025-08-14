<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
      public function up(): void
    {
         Schema::create('fci', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('demands', function (Blueprint $table) {
            $table->id();

            $table->date('from_date');
            $table->date('to_date');

            $table->unsignedBigInteger('fci_id');
           $table->unsignedBigInteger('quantity');
            $table->unsignedBigInteger('supplier_id');

            $table->string('hcm_number');
            $table->string('thr_number');
           
            $table->string('awc');
            $table->string('fci_docs')->nullable();
            $table->string('supplier_docs')->nullable();

            $table->timestamps();
            $table->foreign('supplier_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('fci_id')->references('id')->on('fci')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demands');
    }
};
