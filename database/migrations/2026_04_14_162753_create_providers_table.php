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
        Schema::create('providers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('company_name',150)->nullable();
            $table->string('business_type',100)->nullable();
            $table->string('service_area',150)->nullable();
            $table->text('description')->nullable();
            $table->string('whatsapp',20)->nullable();
            $table->string('email',100)->nullable();
            $table->decimal('average_rating',2,1)->default(0.0);
            $table->integer('total_reviews')->default(0);
            $table->timestamp('created_at')->useCurrent()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('providers');
    }
};
