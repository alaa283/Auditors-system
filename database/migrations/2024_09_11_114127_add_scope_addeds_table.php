<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\AuditType;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('finding_addeds', function (Blueprint $table) {
            //

            $table->unsignedBigInteger('audit_scope')->nullable();
            $table->foreign('audit_scope')->references('id')->on('lead_auditor')->onDelete('cascade');

            $table->unsignedBigInteger('audit_protocol')->nullable();
            $table->foreign('audit_protocol')->references('id')->on('audit_program')->onDelete('cascade');
           
            $table->enum('audit_type', AuditType::audit_type())->nullable();


            $table->string('comment')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finding_addeds', function (Blueprint $table) {
            //
        });
    }
};
