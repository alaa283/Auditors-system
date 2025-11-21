<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\ResultWitnessAuditStatus;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('audit_program_and_id_auditors', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_auditor')->nullable();
            $table->foreign('id_auditor')
            ->references('id')
            ->on('users')
            ->onDelete('cascade')
            ->onUpdate('cascade');

            $table->unsignedBigInteger('id_audit_program')->nullable();  
            $table->foreign('id_audit_program')
            ->references('id')
            ->on('audit_program')
            ->onDelete('cascade')
            ->onUpdate('cascade');

            $table->enum('lead_auditor', ResultWitnessAuditStatus::result_witness_audit_status())->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_program_and_id_auditors');
    }
};
