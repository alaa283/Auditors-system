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
        Schema::create('environmental', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_auditor');
            $table->foreign('id_auditor')->references('id')->on('users')->onDelete('cascade');

            $table->enum('CPA', LeadAuditor::lead_auditor())->nullable();
            $table->enum('ICS', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Auchan', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Higg_FEM_General_Verifier', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Higg_FEM_Chemical_specialist', LeadAuditor::lead_auditor())->nullable();
            $table->enum('ETP_Audit', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Cr6_Audit', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Energy_auditor', LeadAuditor::lead_auditor())->nullable();
            $table->enum('amfori_BEPI_env', LeadAuditor::lead_auditor())->nullable();
            $table->enum('amfori_BEPI_Chemical_Mgmt', LeadAuditor::lead_auditor())->nullable();
            $table->enum('ZDHC_CM', LeadAuditor::lead_auditor())->nullable();
            $table->enum('ZDHC_top_10_issues', LeadAuditor::lead_auditor())->nullable();
            $table->enum('HUGO_BOSS', LeadAuditor::lead_auditor())->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('environmental');
    }
};
