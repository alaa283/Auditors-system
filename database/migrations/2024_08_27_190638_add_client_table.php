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
        Schema::table('finding_addeds', function (Blueprint $table) {
            //

            $table->unsignedBigInteger('client')->nullable();
            $table->foreign('client')->references('id')->on('clients')->onDelete('cascade');
           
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
