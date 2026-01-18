<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add indexes and optimize certificate_logs table.
     */
    public function up(): void
    {
        Schema::table('certificate_logs', function (Blueprint $table) {
            $table->index('certificate_type');
            $table->index('control_number');
            $table->index('created_at');
            $table->index(['resident_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certificate_logs', function (Blueprint $table) {
            $table->dropIndex(['certificate_type']);
            $table->dropIndex(['control_number']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['resident_id', 'created_at']);
        });
    }
};
