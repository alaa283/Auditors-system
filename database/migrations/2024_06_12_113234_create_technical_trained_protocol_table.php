<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Enums\LeadAuditor;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('technical_trained_protocol', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_auditor');
            $table->foreign('id_auditor')->references('id')->on('users')->onDelete('cascade');

            $table->enum('MSA_T', LeadAuditor::lead_auditor())->nullable();
            $table->enum("Eurofin's_Customer_Audit_Program", LeadAuditor::lead_auditor())->nullable();
            $table->enum("Eurofin's_Customer_Audit_Program_Name", LeadAuditor::lead_auditor())->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('technical_trained_protocol');
    }
};
