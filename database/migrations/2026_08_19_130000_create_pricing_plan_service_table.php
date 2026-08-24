<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pricing_plan_service')) {
            return;
        }

        Schema::create('pricing_plan_service', function (Blueprint $table): void {
            $table->foreignId('pricing_plan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->primary(['pricing_plan_id', 'service_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing_plan_service');
    }
};
