<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\StatusAPSCA;
use App\Enums\StatusExam;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('apscas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_auditor');
            $table->enum('status', StatusAPSCA::status_apsca())->nullable();
            $table->integer('Registration_number')->unique()->nullable();
            $table->string('Exam_status');
            
            // $table->enum('Exam_status', StatusExam::status_exam())->nullable();

            $table->foreign('id_auditor')->references('id')->on('users')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apscas');
    }
};
