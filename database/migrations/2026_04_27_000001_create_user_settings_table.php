<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->unique();
            $table->string('currency_code', 3)->default('IDR');
            $table->string('tax_country_code', 2)->default('ID');
            $table->string('tax_label', 20)->default('PPN');
            $table->decimal('default_tax_percent', 5, 2)->default(11.00);
            $table->decimal('tax_technical_rate', 5, 2)->nullable();
            $table->decimal('tax_dpp_multiplier', 10, 7)->nullable();
            $table->boolean('use_country_default_tax')->default(true);
            $table->decimal('target_hourly_rate', 15, 2)->default(0);
            $table->decimal('vehicle_cost_per_km', 15, 2)->default(0);
            $table->decimal('monthly_overhead', 15, 2)->default(0);
            $table->unsignedInteger('jobs_per_month')->default(1);
            $table->decimal('assistant_daily_rate', 15, 2)->nullable();
            $table->decimal('assistant_hourly_rate', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
