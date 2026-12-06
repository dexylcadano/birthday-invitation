<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table): void {
            $table->dropColumn(['dress_code_title', 'dress_code_body']);
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table): void {
            $table->string('dress_code_title')->default('Pop icon after dark')->after('maps_url');
            $table->text('dress_code_body')->nullable()->after('dress_code_title');
        });
    }
};
