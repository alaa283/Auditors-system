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
        Schema::create('lead_auditor', function (Blueprint $table) {
            $table->id();
            $table->string('name');

            // $table->unsignedBigInteger('id_auditor');
            // $table->foreign('id_auditor')->references('id')->on('users')->onDelete('cascade');

            // $table->enum('social', LeadAuditor::lead_auditor())->nullable();
            // $table->enum('environmental', LeadAuditor::lead_auditor())->nullable();
            // $table->enum('security', LeadAuditor::lead_auditor())->nullable();
            // $table->enum('technical', LeadAuditor::lead_auditor())->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_auditor');
    }
};
