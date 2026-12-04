<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspection_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique(); // forklift, crane, excavator, wire_rope, web_sling, apar, p3k, apd
            $table->string('name');
            $table->string('category', 50)->default('equipment'); // equipment, facility, ppe
            $table->boolean('requires_sio')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('inspection_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_type_id')->constrained('inspection_types')->cascadeOnDelete();
            $table->string('document_number', 100); // e.g. 005.HSSE-46.TRD
            $table->string('revision', 20)->default('00');
            $table->date('effective_date')->nullable();
            $table->string('frequency', 30)->default('bulanan'); // pra-pakai, mingguan, bulanan, triwulanan
            $table->string('title');
            $table->string('source_document')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('inspection_template_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('inspection_templates')->cascadeOnDelete();
            $table->string('section', 100)->default('Umum');
            $table->string('item_code', 50);
            $table->text('item_description');
            $table->json('allowed_options')->nullable(); // ["Sesuai", "Tidak Sesuai", "Tidak Berlaku"] or ["Y", "N", "NA"]
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('inspection_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_type_id')->constrained('inspection_types')->restrictOnDelete();
            $table->foreignId('equipment_id')->nullable()->constrained('equipment')->nullOnDelete();
            $table->foreignId('area_id')->nullable()->constrained('areas')->nullOnDelete();
            $table->string('asset_code', 50)->unique();
            $table->string('name');
            $table->string('brand_model')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('capacity')->nullable();
            $table->string('location_detail')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('inspection_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_asset_id')->constrained('inspection_assets')->cascadeOnDelete();
            $table->foreignId('template_id')->constrained('inspection_templates')->cascadeOnDelete();
            $table->date('next_due_date');
            $table->string('frequency', 30)->default('bulanan');
            $table->foreignId('assigned_inspector_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->string('inspection_number', 50)->unique();
            $table->foreignId('inspection_type_id')->constrained('inspection_types')->restrictOnDelete();
            $table->foreignId('template_id')->constrained('inspection_templates')->restrictOnDelete();
            $table->foreignId('inspection_asset_id')->nullable()->constrained('inspection_assets')->nullOnDelete();
            $table->foreignId('area_id')->nullable()->constrained('areas')->nullOnDelete();
            $table->date('inspection_date');
            $table->string('period_label', 50)->nullable();
            $table->foreignId('inspector_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('operator_worker_id')->nullable()->constrained('workers')->nullOnDelete();
            $table->string('operator_name')->nullable();
            $table->string('sio_number', 100)->nullable();
            $table->date('sio_expiry_date')->nullable();
            $table->string('hm_km', 50)->nullable();
            $table->string('overall_result', 30)->default('Layak'); // Layak, Layak dengan Catatan, Tidak Layak
            $table->boolean('has_findings')->default(false);
            $table->text('notes')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->string('status', 30)->default('Selesai'); // Draft, Selesai, Diverifikasi
            $table->timestamps();
        });

        Schema::create('inspection_item_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_id')->constrained('inspections')->cascadeOnDelete();
            $table->foreignId('template_item_id')->constrained('inspection_template_items')->cascadeOnDelete();
            $table->string('result', 30);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('inspection_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_id')->constrained('inspections')->cascadeOnDelete();
            $table->string('file_name');
            $table->string('file_path');
            $table->string('caption')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('safety_observations', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_code', 30)->unique();
            $table->string('reporter_name')->nullable();
            $table->string('reporter_contact', 100)->nullable();
            $table->string('category', 50)->default('Kondisi Tidak Aman'); // Kondisi Tidak Aman, Perilaku Tidak Aman, Near Miss, Positif
            $table->foreignId('area_id')->nullable()->constrained('areas')->nullOnDelete();
            $table->string('location_text');
            $table->text('description');
            $table->timestamp('observed_at')->nullable();
            $table->string('status', 30)->default('Baru'); // Baru, Ditinjau, Ditindaklanjuti, Selesai, Tidak Valid
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->string('submitter_ip', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('observation_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('safety_observation_id')->constrained('safety_observations')->cascadeOnDelete();
            $table->string('file_name');
            $table->string('file_path');
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->timestamps();
        });

        Schema::create('findings', function (Blueprint $table) {
            $table->id();
            $table->string('finding_number', 50)->unique();
            $table->string('source_type', 50); // inspection, safety_observation, audit
            $table->foreignId('inspection_id')->nullable()->constrained('inspections')->nullOnDelete();
            $table->foreignId('safety_observation_id')->nullable()->constrained('safety_observations')->nullOnDelete();
            $table->foreignId('area_id')->nullable()->constrained('areas')->nullOnDelete();
            $table->string('title');
            $table->text('description');
            $table->enum('priority', ['Low', 'Medium', 'High', 'Critical'])->default('Medium');
            $table->string('status', 40)->default('Open'); // Open, Assigned, In Progress, Submitted for Verification, Rework, Closed
            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('corrective_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('finding_id')->constrained('findings')->cascadeOnDelete();
            $table->string('action_number', 50)->unique();
            $table->text('action_description');
            $table->foreignId('pic_user_id')->constrained('users')->restrictOnDelete();
            $table->date('due_date');
            $table->string('status', 40)->default('Assigned'); // Open, Assigned, In Progress, Submitted for Verification, Rework, Closed
            $table->text('completion_notes')->nullable();
            $table->string('evidence_path')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('corrective_action_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('corrective_action_id')->constrained('corrective_actions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('status_from', 40)->nullable();
            $table->string('status_to', 40);
            $table->text('notes')->nullable();
            $table->string('attachment_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('corrective_action_updates');
        Schema::dropIfExists('corrective_actions');
        Schema::dropIfExists('findings');
        Schema::dropIfExists('observation_attachments');
        Schema::dropIfExists('safety_observations');
        Schema::dropIfExists('inspection_attachments');
        Schema::dropIfExists('inspection_item_results');
        Schema::dropIfExists('inspections');
        Schema::dropIfExists('inspection_schedules');
        Schema::dropIfExists('inspection_assets');
        Schema::dropIfExists('inspection_template_items');
        Schema::dropIfExists('inspection_templates');
        Schema::dropIfExists('inspection_types');
    }
};
