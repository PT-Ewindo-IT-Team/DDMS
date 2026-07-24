<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            // Stores JSON array of user IDs who are authorized to receive this doc
            $table->text('authorized_users')->nullable()->after('security_level');
            // Stores JSON array of user IDs who have confirmed handover
            $table->text('handover_confirmed_by')->nullable()->after('authorized_users');
            // Timestamp of first access by an authorized user
            $table->timestamp('first_accessed_at')->nullable()->after('handover_confirmed_by');
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['authorized_users', 'handover_confirmed_by', 'first_accessed_at']);
        });
    }
};
