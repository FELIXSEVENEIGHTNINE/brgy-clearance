<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add indexes and optimize residents table.
     */
    public function up(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->index('full_name');
            $table->index('email');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->dropIndex(['full_name']);
            $table->dropIndex(['email']);
            $table->dropIndex(['created_at']);
        });
    }
};
