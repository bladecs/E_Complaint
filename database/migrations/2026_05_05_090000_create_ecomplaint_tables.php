<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_units', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('code', 60)->unique();
            $table->text('description')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->foreignId('manager_id')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('complaint_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_unit_id')->nullable()->constrained('service_units')->cascadeOnUpdate()->nullOnDelete();
            $table->string('name', 150);
            $table->string('code', 80)->unique();
            $table->text('description')->nullable();
            $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');
            $table->unsignedSmallInteger('sla_hours')->default(72);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['service_unit_id', 'is_active']);
        });

        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 100)->unique();
            $table->foreignId('reported_by')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('complaint_category_id')->constrained('complaint_categories')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('service_unit_id')->nullable()->constrained('service_units')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->string('title', 200);
            $table->longText('description');
            $table->string('location', 200)->nullable();
            $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');
            $table->enum('status', ['submitted', 'routed', 'in_progress', 'waiting_response', 'resolved', 'closed', 'rejected', 'escalated'])->default('submitted');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->timestamp('first_responded_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->unsignedTinyInteger('satisfaction_score')->nullable();
            $table->text('satisfaction_note')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['reported_by', 'status']);
            $table->index(['service_unit_id', 'status']);
            $table->index(['complaint_category_id', 'submitted_at']);
            $table->index(['status', 'due_at']);
        });

        Schema::create('complaint_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('complaint_id')->constrained('complaints')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type', 100);
            $table->unsignedBigInteger('file_size');
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('complaint_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('complaint_id')->constrained('complaints')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('from_status', 40)->nullable();
            $table->string('to_status', 40);
            $table->foreignId('changed_by')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->text('change_note')->nullable();
            $table->timestamp('created_at');

            $table->index(['complaint_id', 'created_at']);
        });

        Schema::create('complaint_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('complaint_id')->constrained('complaints')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('responder_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->longText('message');
            $table->enum('visibility', ['public', 'internal'])->default('public');
            $table->string('status_after', 40)->nullable();
            $table->timestamps();

            $table->index(['complaint_id', 'visibility']);
        });

        Schema::create('complaint_escalations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('complaint_id')->constrained('complaints')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('from_unit_id')->nullable()->constrained('service_units')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('to_unit_id')->nullable()->constrained('service_units')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('escalated_to')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('escalated_by')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->unsignedTinyInteger('level')->default(1);
            $table->text('reason')->nullable();
            $table->timestamp('escalated_at');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['complaint_id', 'level']);
            $table->index('escalated_at');
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->json('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('complaint_escalations');
        Schema::dropIfExists('complaint_responses');
        Schema::dropIfExists('complaint_status_histories');
        Schema::dropIfExists('complaint_attachments');
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('complaint_categories');
        Schema::dropIfExists('service_units');
    }
};
