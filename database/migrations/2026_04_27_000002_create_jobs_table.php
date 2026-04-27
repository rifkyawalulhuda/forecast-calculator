<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name')->nullable();
            $table->enum('status', ['estimated', 'completed'])->default('estimated');
            $table->string('currency_code', 3)->default('IDR');
            $table->string('tax_country_code', 2)->default('ID');
            $table->string('tax_label', 20)->default('PPN');
            $table->decimal('tax_percent', 5, 2)->default(11.00);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('total_invoice_amount', 15, 2)->default(0);
            $table->decimal('quote_price', 15, 2);
            $table->decimal('target_hourly_rate_used', 15, 2);
            $table->decimal('vehicle_cost_per_km_used', 15, 2);
            $table->decimal('estimated_labor_hours', 10, 2);
            $table->decimal('estimated_materials', 15, 2);
            $table->decimal('estimated_distance_km', 10, 2);
            $table->boolean('use_default_overhead')->default(true);
            $table->decimal('estimated_overhead_cost', 15, 2);
            $table->boolean('assistant_required')->default(false);
            $table->enum('assistant_method', ['daily', 'hourly'])->nullable();
            $table->decimal('assistant_daily_rate_used', 15, 2)->nullable();
            $table->decimal('assistant_hourly_rate_used', 15, 2)->nullable();
            $table->decimal('assistant_estimated_days', 10, 2)->nullable();
            $table->decimal('assistant_estimated_hours', 10, 2)->nullable();
            $table->decimal('estimated_labor_cost', 15, 2);
            $table->decimal('estimated_vehicle_cost', 15, 2);
            $table->decimal('estimated_assistant_cost', 15, 2);
            $table->decimal('estimated_total_cost', 15, 2);
            $table->decimal('estimated_profit', 15, 2);
            $table->decimal('estimated_margin_percent', 8, 2);
            $table->decimal('estimated_hourly_return', 15, 2);
            $table->decimal('actual_labor_hours', 10, 2)->nullable();
            $table->decimal('actual_materials', 15, 2)->nullable();
            $table->decimal('actual_distance_km', 10, 2)->nullable();
            $table->decimal('actual_overhead_cost', 15, 2)->nullable();
            $table->decimal('assistant_actual_days', 10, 2)->nullable();
            $table->decimal('assistant_actual_hours', 10, 2)->nullable();
            $table->decimal('actual_labor_cost', 15, 2)->nullable();
            $table->decimal('actual_vehicle_cost', 15, 2)->nullable();
            $table->decimal('actual_assistant_cost', 15, 2)->nullable();
            $table->decimal('actual_total_cost', 15, 2)->nullable();
            $table->decimal('actual_profit', 15, 2)->nullable();
            $table->decimal('actual_margin_percent', 8, 2)->nullable();
            $table->decimal('actual_hourly_rate', 15, 2)->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
