<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('safety_activities', function (Blueprint $table) {
            $table->id();
            $table->string('activity_number', 50)->unique();
            $table->string('title');
            $table->string('activity_type', 50); // toolbox_meeting, safety_induction, training, safety_campaign, drill, other
            $table->foreignId('area_id')->nullable()->constrained('areas')->nullOnDelete();
            $table->string('location_detail')->nullable();
            $table->dateTime('scheduled_start');
            $table->dateTime('scheduled_end')->nullable();
            $table->text('material_summary')->nullable();
            $table->foreignId('pic_user_id')->constrained('users')->restrictOnDelete();
            $table->string('status', 30)->default('Terjadwal'); // Draft, Terjadwal, Berlangsung, Selesai, Dibatalkan
            $table->timestamps();
        });

        Schema::create('activity_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('safety_activity_id')->constrained('safety_activities')->cascadeOnDelete();
            $table->foreignId('worker_id')->nullable()->constrained('workers')->nullOnDelete();
            $table->string('participant_name');
            $table->string('company_name')->nullable();
            $table->string('role_or_department')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('safety_activity_id')->constrained('safety_activities')->cascadeOnDelete();
            $table->foreignId('activity_participant_id')->constrained('activity_participants')->cascadeOnDelete();
            $table->enum('attendance_status', ['Hadir', 'Tidak Hadir', 'Izin'])->default('Hadir');
            $table->timestamp('checked_in_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('safety_activity_id')->constrained('safety_activities')->cascadeOnDelete();
            $table->string('document_type', 50)->default('dokumentasi'); // materi, dokumentasi, daftar_hadir
            $table->string('file_name');
            $table->string('file_path');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('activity_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('safety_activity_id')->constrained('safety_activities')->cascadeOnDelete();
            $table->foreignId('evaluator_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating')->default(5); // 1-5
            $table->text('summary');
            $table->text('recommendations')->nullable();
            $table->timestamps();
        });

        Schema::create('ppe_items', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('category', 50); // head, eye, ear, respiratory, hand, foot, body, fall_protection
            $table->string('unit', 30)->default('pcs');
            $table->string('size', 30)->nullable();
            $table->unsignedInteger('minimum_stock')->default(5);
            $table->integer('current_stock')->default(0); // Always updated via ppe_stock_transactions
            $table->boolean('has_expiry')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('ppe_stock_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ppe_item_id')->constrained('ppe_items')->cascadeOnDelete();
            $table->enum('transaction_type', ['in', 'out', 'adjustment', 'damaged', 'expired']);
            $table->integer('quantity'); // positive for in, negative or absolute tracked with balance_after
            $table->integer('balance_after');
            $table->string('reference_type', 50)->nullable(); // initial, distribution, procurement, inspection
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('batch_number', 100)->nullable();
            $table->date('expiry_date')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('ppe_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number', 50)->unique();
            $table->foreignId('requester_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->foreignId('area_id')->nullable()->constrained('areas')->nullOnDelete();
            $table->text('reason');
            $table->string('status', 40)->default('Diajukan'); // Draft, Diajukan, Disetujui HSSE, Sebagian Terpenuhi, Perlu Pengadaan, Selesai, Ditolak
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('ppe_request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ppe_request_id')->constrained('ppe_requests')->cascadeOnDelete();
            $table->foreignId('ppe_item_id')->constrained('ppe_items')->restrictOnDelete();
            $table->unsignedInteger('requested_qty');
            $table->unsignedInteger('approved_qty')->default(0);
            $table->unsignedInteger('distributed_qty')->default(0);
            $table->unsignedInteger('procurement_qty')->default(0);
            $table->string('recipient_name')->nullable();
            $table->timestamps();
        });

        Schema::create('ppe_distributions', function (Blueprint $table) {
            $table->id();
            $table->string('distribution_number', 50)->unique();
            $table->foreignId('ppe_request_id')->nullable()->constrained('ppe_requests')->nullOnDelete();
            $table->foreignId('ppe_item_id')->constrained('ppe_items')->restrictOnDelete();
            $table->foreignId('worker_id')->nullable()->constrained('workers')->nullOnDelete();
            $table->string('recipient_name');
            $table->unsignedInteger('quantity');
            $table->date('distributed_date');
            $table->string('receipt_proof_path')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('distributed_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('ppe_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ppe_item_id')->constrained('ppe_items')->restrictOnDelete();
            $table->date('inspection_date');
            $table->enum('condition', ['Layak', 'Perlu Perbaikan', 'Rusak', 'Kedaluwarsa'])->default('Layak');
            $table->unsignedInteger('quantity_checked')->default(1);
            $table->unsignedInteger('quantity_damaged')->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('inspector_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppe_inspections');
        Schema::dropIfExists('ppe_distributions');
        Schema::dropIfExists('ppe_request_items');
        Schema::dropIfExists('ppe_requests');
        Schema::dropIfExists('ppe_stock_transactions');
        Schema::dropIfExists('ppe_items');
        Schema::dropIfExists('activity_evaluations');
        Schema::dropIfExists('activity_documents');
        Schema::dropIfExists('activity_attendances');
        Schema::dropIfExists('activity_participants');
        Schema::dropIfExists('safety_activities');
    }
};
