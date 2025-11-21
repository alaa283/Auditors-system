<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\StatusFinding;
use App\Enums\Rating;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('finding_addeds', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('id_auditor');
            $table->foreign('id_auditor')->references('id')->on('users')->onDelete('cascade');

            $table->unsignedBigInteger('id_category')->nullable();
            $table->foreign('id_category')->references('id')->on('categories')->onDelete('cascade');

            $table->unsignedBigInteger('id_sub_category')->nullable();
            $table->foreign('id_sub_category')->references('id')->on('sub_categories')->onDelete('cascade');

            $table->unsignedBigInteger('id_issue')->nullable();
            $table->foreign('id_issue')->references('id')->on('issues')->onDelete('cascade');

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            $table->unsignedBigInteger('id_factory');
            $table->foreign('id_factory')->references('id')->on('factories')->onDelete('cascade');

            $table->string('audit_program');

            $table->enum('status', StatusFinding::status_finding())->defult('pending')->nullable();
            $table->enum('rating', Rating::rating())->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finding_addeds');
    }
};
