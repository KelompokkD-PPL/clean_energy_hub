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
        Schema::create('energy_analysis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->decimal('estimated_consumption',12,2)->nullable();
            $table->json('recommended_solution')->nullable();
            $table->decimal('installation_cost',12,2)->nullable();
            $table->decimal('savings_estimation',12,2)->nullable();
            $table->decimal('carbon_reduction',12,2)->nullable();
            $table->timestamp('created_at')->useCurrent()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('energy_analysis');
    }
};
