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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('status')->default('pending'); // pending, cashier_approved, registrar_approved, principal_approved, enrolled, rejected
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('cashier_approved_at')->nullable();
            $table->timestamp('registrar_approved_at')->nullable();
            $table->timestamp('principal_approved_at')->nullable();
            $table->foreignId('cashier_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('registrar_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('principal_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->json('requirements')->nullable(); // for registrar to check
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
