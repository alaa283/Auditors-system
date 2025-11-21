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
        Schema::create('lead_and_id_auditors', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_auditor')->nullable();
            $table->foreign('id_auditor')
            ->references('id')
            ->on('users')
            ->onDelete('cascade')
            ->onUpdate('cascade');

            $table->unsignedBigInteger('id_lead_auditor')->nullable();  
            $table->foreign('id_lead_auditor')
            ->references('id')
            ->on('lead_auditor')
            ->onDelete('cascade')
            ->onUpdate('cascade');

            $table->enum('lead_auditor', LeadAuditor::lead_auditor())->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_and_id_auditors');
    }
};