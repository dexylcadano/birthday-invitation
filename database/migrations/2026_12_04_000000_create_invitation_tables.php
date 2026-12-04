<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('celebrant_name');
            $table->unsignedSmallInteger('age')->nullable();
            $table->string('eyebrow')->default('An iconic birthday celebration');
            $table->string('headline')->default('Own the night');
            $table->text('description')->nullable();
            $table->dateTime('event_at');
            $table->string('timezone')->default('Asia/Manila');
            $table->dateTime('rsvp_deadline')->nullable();
            $table->string('venue_name');
            $table->text('venue_address');
            $table->text('maps_url')->nullable();
            $table->string('dress_code_title')->default('Pop icon after dark');
            $table->text('dress_code_body')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('hero_image_alt')->nullable();
            $table->unsignedTinyInteger('portrait_x')->default(50);
            $table->unsignedTinyInteger('portrait_y')->default(35);
            $table->decimal('portrait_scale', 3, 2)->default(1.00);
            $table->string('accent_color', 7)->default('#f6c453');
            $table->string('secondary_color', 7)->default('#ef2f82');
            $table->string('invitation_subject')->default("You're invited to an iconic birthday night");
            $table->text('invitation_message')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('program_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('time_label');
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('rsvp_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('prompt');
            $table->enum('type', ['text', 'textarea', 'select', 'radio', 'checkbox'])->default('text');
            $table->json('options')->nullable();
            $table->boolean('is_required')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->string('email');
            $table->string('token', 64)->unique();
            $table->text('notes')->nullable();
            $table->timestamp('invitation_sent_at')->nullable();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->timestamps();
            $table->unique(['event_id', 'email']);
        });

        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('guest_id')->nullable()->constrained()->nullOnDelete();
            $table->string('full_name');
            $table->string('email');
            $table->enum('attendance', ['attending', 'maybe', 'declined']);
            $table->unsignedTinyInteger('guest_count')->default(1);
            $table->text('message')->nullable();
            $table->boolean('email_consent')->default(false);
            $table->string('submission_fingerprint', 64)->nullable();
            $table->timestamps();
            $table->unique(['event_id', 'guest_id']);
            $table->index(['event_id', 'email']);
        });

        Schema::create('rsvp_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rsvp_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rsvp_question_id')->constrained()->cascadeOnDelete();
            $table->json('answer')->nullable();
            $table->timestamps();
            $table->unique(['rsvp_id', 'rsvp_question_id']);
        });

        Schema::create('reminder_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('kind', ['weekly', 'days_before']);
            $table->unsignedTinyInteger('days_before')->nullable();
            $table->unsignedTinyInteger('weekday')->nullable();
            $table->time('send_at')->default('09:00');
            $table->string('subject');
            $table->text('body');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('guest_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('rsvp_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('reminder_rule_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('type', ['invitation', 'reminder']);
            $table->string('recipient');
            $table->string('subject');
            $table->enum('status', ['queued', 'sent', 'failed'])->default('queued');
            $table->string('unique_key')->unique();
            $table->timestamp('sent_at')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_logs');
        Schema::dropIfExists('reminder_rules');
        Schema::dropIfExists('rsvp_answers');
        Schema::dropIfExists('rsvps');
        Schema::dropIfExists('guests');
        Schema::dropIfExists('rsvp_questions');
        Schema::dropIfExists('program_items');
        Schema::dropIfExists('events');
    }
};
