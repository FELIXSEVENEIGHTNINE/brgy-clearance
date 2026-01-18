<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificate_logs', function (Blueprint $table) {
            $table->string('control_number')->nullable()->after('certificate_type');
        });
    }

    public function down(): void
    {
        Schema::table('certificate_logs', function (Blueprint $table) {
            $table->dropColumn('control_number');
        });
    }
};
