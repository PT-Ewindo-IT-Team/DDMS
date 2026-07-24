<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->unsignedBigInteger('last_seen_by')->nullable()->after('created_by');
            $table->timestamp('last_seen_at')->nullable()->after('last_seen_by');
            $table->foreign('last_seen_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropForeign(['last_seen_by']);
            $table->dropColumn(['last_seen_by', 'last_seen_at']);
        });
    }
};
