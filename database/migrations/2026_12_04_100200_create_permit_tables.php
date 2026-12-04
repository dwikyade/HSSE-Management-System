<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permit_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique(); // general, hot_work, painting, confined_space, working_at_height, excavation
            $table->string('name');
            $table->enum('category', ['general', 'special'])->default('special');
            $table->boolean('requires_gas_test')->default(false);
            $table->unsignedInteger('gas_interval_minutes')->default(120);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('permit_form_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permit_type_id')->constrained('permit_types')->cascadeOnDelete();
            $table->string('document_number', 100); // e.g. HSSE.013.TRD.00
            $table->string('revision', 20)->default('00');
            $table->date('effective_date')->nullable();
            $table->string('language', 20)->default('id-en');
            $table->string('title');
            $table->string('source_document')->nullable();
            $table->json('approval_matrix')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('permit_form_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('permit_form_templates')->cascadeOnDelete();
            $table->string('code', 50);
            $table->string('title');
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('permit_form_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_id')->constrained('permit_form_sections')->cascadeOnDelete();
            $table->string('field_key', 100);
            $table->string('label');
            $table->string('field_type', 30)->default('text'); // text, textarea, select, checkbox, date, time, number
            $table->json('options')->nullable();
            $table->boolean('is_required')->default(false);
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('permit_checklist_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('permit_form_templates')->cascadeOnDelete();
            $table->string('category', 100)->default('General Safety');
            $table->string('item_code', 50);
            $table->text('question_text');
            $table->boolean('allow_na')->default(true);
            $table->boolean('block_on_no')->default(true);
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('permits', function (Blueprint $table) {
            $table->id();
            $table->string('permit_number', 50)->unique();
            $table->foreignId('permit_type_id')->constrained('permit_types')->restrictOnDelete();
            $table->foreignId('template_id')->nullable()->constrained('permit_form_templates')->nullOnDelete();
            $table->foreignId('parent_permit_id')->nullable()->constrained('permits')->nullOnDelete();
            $table->string('project_reference')->nullable();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->foreignId('area_id')->constrained('areas')->restrictOnDelete();
            $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->string('exact_location')->nullable();
            $table->foreignId('work_type_id')->nullable()->constrained('work_types')->nullOnDelete();
            $table->foreignId('jsa_id')->nullable()->constrained('jsas')->nullOnDelete();
            $table->foreignId('hira_id')->nullable()->constrained('hiras')->nullOnDelete();
            $table->foreignId('applicant_id')->constrained('users')->restrictOnDelete();
            $table->string('vendor_pic_name')->nullable();
            $table->string('vendor_supervisor_name')->nullable();
            $table->string('user_department')->nullable();
            $table->foreignId('job_owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('work_title');
            $table->text('work_description');
            $table->date('start_date');
            $table->date('end_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->json('work_classifications')->nullable();
            $table->json('ppe_facilities')->nullable();
            $table->boolean('pic_declaration_accepted')->default(false);
            $table->string('pic_declaration_name')->nullable();
            $table->timestamp('pic_declaration_at')->nullable();
            $table->string('status', 50)->default('Draft');
            $table->string('pdf_path')->nullable();
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->text('closure_notes')->nullable();
            $table->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'start_date', 'end_date']);
        });

        Schema::create('permit_related_permits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('general_permit_id')->constrained('permits')->cascadeOnDelete();
            $table->foreignId('special_permit_id')->constrained('permits')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['general_permit_id', 'special_permit_id'], 'permit_related_unique');
        });

        Schema::create('permit_form_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permit_id')->constrained('permits')->cascadeOnDelete();
            $table->foreignId('field_id')->nullable()->constrained('permit_form_fields')->nullOnDelete();
            $table->string('field_key', 100);
            $table->text('field_value')->nullable();
            $table->timestamps();
        });

        Schema::create('permit_checklist_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permit_id')->constrained('permits')->cascadeOnDelete();
            $table->foreignId('checklist_item_id')->constrained('permit_checklist_templates')->cascadeOnDelete();
            $table->enum('answer', ['Yes', 'No', 'N/A'])->default('Yes');
            $table->text('notes')->nullable();
            $table->foreignId('exception_approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('exception_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('permit_workers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permit_id')->constrained('permits')->cascadeOnDelete();
            $table->foreignId('worker_id')->constrained('workers')->cascadeOnDelete();
            $table->string('role_in_work', 100)->nullable(); // Pekerja, Standby Attendant, Gas Tester, Operator
            $table->timestamps();
        });

        Schema::create('permit_equipment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permit_id')->constrained('permits')->cascadeOnDelete();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('permit_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permit_id')->constrained('permits')->cascadeOnDelete();
            $table->string('document_type', 100)->default('supporting');
            $table->string('file_name');
            $table->string('file_path');
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('permit_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permit_id')->constrained('permits')->cascadeOnDelete();
            $table->string('stage', 50); // job_owner, hsse_review, spv_area, closure
            $table->foreignId('approver_id')->constrained('users')->cascadeOnDelete();
            $table->string('role_name', 100);
            $table->string('decision', 30); // approved, revision, rejected, noted, suspended, closed
            $table->text('comments')->nullable();
            $table->timestamp('decided_at');
            $table->timestamps();
        });

        Schema::create('permit_signatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permit_id')->constrained('permits')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role_name', 100);
            $table->string('signer_name');
            $table->timestamp('signed_at');
            $table->string('signature_hash', 128);
            $table->timestamps();
        });

        Schema::create('permit_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permit_id')->constrained('permits')->cascadeOnDelete();
            $table->unsignedInteger('revision_number')->default(1);
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->text('notes');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('permit_extensions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permit_id')->constrained('permits')->cascadeOnDelete();
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->date('old_end_date');
            $table->time('old_end_time')->nullable();
            $table->date('new_end_date');
            $table->time('new_end_time')->nullable();
            $table->text('reason');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->text('decision_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('permit_gas_readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permit_id')->constrained('permits')->cascadeOnDelete();
            $table->enum('reading_phase', ['initial', 'periodic', 'post_suspend'])->default('periodic');
            $table->timestamp('measured_at');
            $table->decimal('o2_percent', 5, 2)->nullable();
            $table->decimal('lel_percent', 5, 2)->nullable();
            $table->decimal('co_ppm', 8, 2)->nullable();
            $table->decimal('h2s_ppm', 8, 2)->nullable();
            $table->string('instrument_model')->nullable();
            $table->string('instrument_serial')->nullable();
            $table->date('instrument_calibrated_date')->nullable();
            $table->string('tester_name');
            $table->foreignId('tester_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_safe')->default(true);
            $table->text('action_taken')->nullable();
            $table->timestamps();
        });

        Schema::create('permit_monitoring_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permit_id')->constrained('permits')->cascadeOnDelete();
            $table->string('log_type', 50); // gas_reminder, fire_watch, inspection, suspend, resume
            $table->timestamp('logged_at');
            $table->foreignId('logged_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permit_monitoring_logs');
        Schema::dropIfExists('permit_gas_readings');
        Schema::dropIfExists('permit_extensions');
        Schema::dropIfExists('permit_revisions');
        Schema::dropIfExists('permit_signatures');
        Schema::dropIfExists('permit_approvals');
        Schema::dropIfExists('permit_attachments');
        Schema::dropIfExists('permit_equipment');
        Schema::dropIfExists('permit_workers');
        Schema::dropIfExists('permit_checklist_answers');
        Schema::dropIfExists('permit_form_submissions');
        Schema::dropIfExists('permit_related_permits');
        Schema::dropIfExists('permits');
        Schema::dropIfExists('permit_checklist_templates');
        Schema::dropIfExists('permit_form_fields');
        Schema::dropIfExists('permit_form_sections');
        Schema::dropIfExists('permit_form_templates');
        Schema::dropIfExists('permit_types');
    }
};
