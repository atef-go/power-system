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
        Schema::create('transformers', function (Blueprint $table) {
        $table->id();
        $table->string('installation_location')->nullable();
        $table->string('installation_date')->nullable();
        $table->string('date_entered_into_service')->nullable();
        $table->string('transformer_type')->nullable();
        $table->string('transformer_capacity_kva')->nullable();
        $table->string('maintenance_date')->nullable();
        $table->string('maintenance_cost')->nullable();
        $table->timestamps();
    });
       
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transformers');
    }
};
