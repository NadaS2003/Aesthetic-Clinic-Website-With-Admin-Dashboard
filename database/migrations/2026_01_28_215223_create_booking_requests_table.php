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
        Schema::create('booking_requests', function (Blueprint $table) {
            $table->id();

            $table->string('patient_name');
            $table->string('email')->nullable();
            $table->string('phone');

            $table->foreignId('doctor_id')->nullable()->constrained()->nullOnDelete();
            $table->string('specialty')->nullable();

            $table->text('message')->nullable();

            $table->enum('contact_method', ['email', 'whatsapp'])->default('email');
            $table->enum('status', ['new', 'contacted', 'archived'])->default('new');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_requests');
    }
};
