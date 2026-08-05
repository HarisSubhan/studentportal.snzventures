<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('student_portal')->create('portal_users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->string('phone')->nullable();
            $t->string('password');
            $t->enum('role', ['student', 'counselor', 'admin', 'super_admin'])->default('student');
            $t->foreignId('counselor_id')->nullable()->constrained('portal_users')->nullOnDelete();
            $t->string('status')->default('new'); // new, follow_up, prospect, negotiation, won_lost, rejected
            $t->timestamp('consent_accepted_at')->nullable();
            $t->rememberToken();
            $t->timestamps();
        });

        Schema::connection('student_portal')->create('portal_applications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('portal_users')->cascadeOnDelete();
            $t->unsignedTinyInteger('current_stage')->default(1);
            $t->boolean('completed')->default(false);
            $t->json('data')->nullable();
            $t->timestamps();
        });

        Schema::connection('student_portal')->create('portal_documents', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('portal_users')->cascadeOnDelete();
            $t->string('slug');         // e.g. "passport", "visa_police_clearance"
            $t->string('label');
            $t->string('category');     // "admission" or "visa"
            $t->string('path');
            $t->string('original_name');
            $t->timestamps();
        });

        Schema::connection('student_portal')->create('portal_tags', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('portal_users')->cascadeOnDelete();
            $t->foreignId('counselor_id')->nullable()->constrained('portal_users')->nullOnDelete();
            $t->string('label');
            $t->string('color')->default('navy');
            $t->timestamps();
        });

        Schema::connection('student_portal')->create('portal_messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('from_id')->constrained('portal_users')->cascadeOnDelete();
            $t->foreignId('to_id')->constrained('portal_users')->cascadeOnDelete();
            $t->text('body');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });

        Schema::connection('student_portal')->create('portal_notifications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('portal_users')->cascadeOnDelete();
            $t->string('title');
            $t->text('body')->nullable();
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('student_portal')->dropIfExists('portal_notifications');
        Schema::connection('student_portal')->dropIfExists('portal_messages');
        Schema::connection('student_portal')->dropIfExists('portal_tags');
        Schema::connection('student_portal')->dropIfExists('portal_documents');
        Schema::connection('student_portal')->dropIfExists('portal_applications');
        Schema::connection('student_portal')->dropIfExists('portal_users');
    }
};
