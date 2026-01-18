<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificate_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resident_id')->constrained()->onDelete('cascade');
            $table->string('certificate_type'); // barangay_clearance, residency, indigency
            $table->string('control_number')->nullable();
            $table->timestamp('issued_at')->useCurrent();
            $table->string('issued_by')->nullable();
            $table->string('pdf_path');
            $table->timestamps();
        });



    }

    public function down(): void
    {
        Schema::dropIfExists('certificate_logs');
    }
};
