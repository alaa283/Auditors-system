<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('certifications', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_auditor');
            $table->foreign('id_auditor')->references('id')->on('users')->onDelete('cascade');
            
            $table->date('SA8000_Basic')->nullable();
            $table->date('SA8000_advanced')->nullable();
            $table->date('ISO_9001')->nullable();
            $table->date('ISO_14001')->nullable();
            $table->date('ISO_50001')->nullable();
            $table->date('OHSAS_18001')->nullable();
            $table->date('ISO_26000')->nullable();
            $table->date('Other_qualifications')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certifications');
    }
};
