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
        Schema::create('witness_audit_statuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_auditor');
            $table->date('most_recent_witnessed_audit_date')->nullable();
            $table->enum('most_recent_witnessed_audit_result', ResultWitnessAuditStatus::result_witness_audit_status())->nullable();
            $table->enum('need_follow_up', ResultWitnessAuditStatus::result_witness_audit_status())->nullable();
            $table->date('planned_witnessed_audit_date')->nullable();

            $table->foreign('id_auditor')->references('id')->on('users')->onDelete('cascade');
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('witness_audit_statuses');
    }
};
