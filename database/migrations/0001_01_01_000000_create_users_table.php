<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Enums\SocialAuditor;
use App\Enums\ActiveAuditor;
use App\Enums\StatusAuditor;
use App\Enums\UserType;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nickname')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();

            $table->enum('type', UserType::user_type())->nullable();

            $table->unsignedBigInteger('city')->nullable();
            $table->foreign('city')->references('id')->on('country')->onDelete('cascade');

            $table->unsignedBigInteger('cluster')->nullable();
            $table->foreign('cluster')->references('id')->on('country')->onDelete('cascade');

            $table->unsignedBigInteger('country')->nullable();
            $table->foreign('country')->references('id')->on('country')->onDelete('cascade');

            $table->enum('social_auditor', SocialAuditor::social_auditor())->nullable();
            $table->enum('active_auditor', ActiveAuditor::Active_auditor())->nullable();
            $table->enum('status_auditor', StatusAuditor::status_auditor())->nullable();

            $table->foreignId('current_team_id')->nullable();
            $table->string('profile_photo_path', 2048)->nullable();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
