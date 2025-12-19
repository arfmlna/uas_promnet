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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('no_identitas')->unique();
            $table->string('name');
            $table->string('username');
            $table->string('image')->default('no_image.jpg');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('levelUser', ['admin', 'ketua prodi', 'dekan', 'wakasek', 'dpl', 'panitia plp', 'gpl', 'mahasiswa'])->default('mahasiswa');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
