<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risk_matrices', function (Blueprint $table) {
            $table->id();
            $table->string('version', 20)->default('1.0');
            $table->string('name');
            $table->json('likelihood_levels');
            $table->json('severity_levels');
            $table->json('matrix_rules'); // thresholds for Low, Medium, High, Extreme
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('hiras', function (Blueprint $table) {
            $table->id();
            $table->string('document_number', 50)->unique();
            $table->string('title');
            $table->foreignId('work_type_id')->nullable()->constrained('work_types')->nullOnDelete();
            $table->foreignId('area_id')->nullable()->constrained('areas')->nullOnDelete();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->foreignId('risk_matrix_id')->nullable()->constrained('risk_matrices')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('status', 50)->default('Draft'); // Draft, Diajukan, Dalam Review HSSE, Perlu Revisi, Disetujui, Ditolak
            $table->unsignedInteger('version')->default(1);
            $table->foreignId('parent_hira_id')->nullable()->constrained('hiras')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('revision_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('hira_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hira_id')->constrained('hiras')->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(1);
            $table->string('activity');
            $table->text('hazard');
            $table->text('impact');
            $table->unsignedTinyInteger('initial_likelihood');
            $table->unsignedTinyInteger('initial_severity');
            $table->unsignedInteger('initial_risk_score');
            $table->string('initial_risk_level', 30);
            $table->unsignedTinyInteger('residual_likelihood')->nullable();
            $table->unsignedTinyInteger('residual_severity')->nullable();
            $table->unsignedInteger('residual_risk_score')->nullable();
            $table->string('residual_risk_level', 30)->nullable();
            $table->timestamps();
        });

        Schema::create('hira_controls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hira_item_id')->constrained('hira_items')->cascadeOnDelete();
            $table->enum('control_type', ['eliminasi', 'substitusi', 'rekayasa', 'administrasi', 'apd'])->default('administrasi');
            $table->text('description');
            $table->string('pic')->nullable();
            $table->timestamps();
        });

        Schema::create('hira_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hira_id')->constrained('hiras')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role_name', 100);
            $table->enum('decision', ['approved', 'revision', 'rejected']);
            $table->text('comments')->nullable();
            $table->timestamp('decided_at');
            $table->timestamps();
        });

        Schema::create('jsas', function (Blueprint $table) {
            $table->id();
            $table->string('document_number', 50)->unique();
            $table->string('title');
            $table->foreignId('work_type_id')->nullable()->constrained('work_types')->nullOnDelete();
            $table->foreignId('area_id')->nullable()->constrained('areas')->nullOnDelete();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->foreignId('hira_id')->nullable()->constrained('hiras')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('status', 50)->default('Draft'); // Draft, Diajukan, Dalam Review HSSE, Perlu Revisi, Disetujui, Ditolak
            $table->unsignedInteger('version')->default(1);
            $table->foreignId('parent_jsa_id')->nullable()->constrained('jsas')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('revision_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('jsa_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jsa_id')->constrained('jsas')->cascadeOnDelete();
            $table->unsignedInteger('step_number');
            $table->text('step_description');
            $table->timestamps();
        });

        Schema::create('jsa_hazards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jsa_step_id')->constrained('jsa_steps')->cascadeOnDelete();
            $table->text('hazard_description');
            $table->string('risk_level', 30)->default('Medium');
            $table->text('potential_impact')->nullable();
            $table->timestamps();
        });

        Schema::create('jsa_controls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jsa_hazard_id')->constrained('jsa_hazards')->cascadeOnDelete();
            $table->text('control_measure');
            $table->string('responsible_person')->nullable();
            $table->timestamps();
        });

        Schema::create('jsa_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jsa_id')->constrained('jsas')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role_name', 100);
            $table->enum('decision', ['approved', 'revision', 'rejected']);
            $table->text('comments')->nullable();
            $table->timestamp('decided_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jsa_approvals');
        Schema::dropIfExists('jsa_controls');
        Schema::dropIfExists('jsa_hazards');
        Schema::dropIfExists('jsa_steps');
        Schema::dropIfExists('jsas');
        Schema::dropIfExists('hira_approvals');
        Schema::dropIfExists('hira_controls');
        Schema::dropIfExists('hira_items');
        Schema::dropIfExists('hiras');
        Schema::dropIfExists('risk_matrices');
    }
};
