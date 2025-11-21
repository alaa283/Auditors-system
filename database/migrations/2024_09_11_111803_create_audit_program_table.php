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
        Schema::create('audit_program', function (Blueprint $table) {
            $table->id();
            $table->string('name');

            // $table->enum('lead', ResultWitnessAuditStatus::result_witness_audit_status())->nullable();

            $table->unsignedBigInteger('lead_scope')->nullable();
            $table->foreign('lead_scope')->references('id')->on('lead_auditor')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_program');
    }
};
