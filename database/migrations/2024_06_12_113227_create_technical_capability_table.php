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
        Schema::create('technical_capability', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_auditor');
            $table->foreign('id_auditor')->references('id')->on('users')->onDelete('cascade');

            $table->enum('Claimed', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Approved', LeadAuditor::lead_auditor())->nullable();
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('technical_capability');
    }
};
