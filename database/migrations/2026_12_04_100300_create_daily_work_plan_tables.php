<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_work_plans', function (Blueprint $table) {
            $table->id();
            $table->string('plan_number', 50)->unique();
            $table->date('plan_date');
            $table->foreignId('area_id')->constrained('areas')->restrictOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->string('status', 30)->default('Draft'); // Draft, Direncanakan, Berlangsung, Selesai, Dibatalkan
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['plan_date', 'area_id', 'status']);
        });

        Schema::create('daily_work_plan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_work_plan_id')->constrained('daily_work_plans')->cascadeOnDelete();
            $table->foreignId('permit_id')->nullable()->constrained('permits')->nullOnDelete();
            $table->foreignId('work_type_id')->nullable()->constrained('work_types')->nullOnDelete();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->string('job_title');
            $table->text('description')->nullable();
            $table->string('pic_name')->nullable();
            $table->unsignedInteger('planned_workers_count')->default(0);
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('status', 30)->default('Direncanakan'); // Draft, Direncanakan, Berlangsung, Selesai, Dibatalkan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_work_plan_items');
        Schema::dropIfExists('daily_work_plans');
    }
};
