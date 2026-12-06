<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rsvps', function (Blueprint $table): void {
            $table->dropColumn([
                'guest_count',
                'message',
                'email_consent',
                'submission_fingerprint',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('rsvps', function (Blueprint $table): void {
            $table->unsignedTinyInteger('guest_count')->default(1)->after('attendance');
            $table->text('message')->nullable()->after('guest_count');
            $table->boolean('email_consent')->default(false)->after('message');
            $table->string('submission_fingerprint', 64)->nullable()->after('email_consent');
        });
    }
};
