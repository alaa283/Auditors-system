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
        Schema::create('social', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_auditor');
            $table->foreign('id_auditor')->references('id')->on('users')->onDelete('cascade');

            $table->enum('ICS', LeadAuditor::lead_auditor())->nullable();
            $table->enum('COC', LeadAuditor::lead_auditor())->nullable();
            $table->enum('BSCI', LeadAuditor::lead_auditor())->nullable();
            $table->enum('SMETA', LeadAuditor::lead_auditor())->nullable();
            $table->enum('SLCP', LeadAuditor::lead_auditor())->nullable();
            $table->enum('PSCI', LeadAuditor::lead_auditor())->nullable();
            $table->enum('MSA_S', LeadAuditor::lead_auditor())->nullable();
            $table->enum('WRAP', LeadAuditor::lead_auditor())->nullable();
            $table->enum('RPA', LeadAuditor::lead_auditor())->nullable();




            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social');
    }
};
