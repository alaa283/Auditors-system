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
        Schema::table('factory', function (Blueprint $table) {
            //
            $table->integer('number of workers');

            $table->unsignedBigInteger('industry');
            $table->foreign('industry')->references('id')->on('industry')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('factory', function (Blueprint $table) {
            //
        });
    }
};
