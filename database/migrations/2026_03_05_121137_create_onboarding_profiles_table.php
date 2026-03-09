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
        Schema::create('onboarding_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();

            $table->string('purpose'); // e.g. coding, school, business, etc
            $table->string('tone')->default('balanced'); // friendly, professional, balanced
            $table->string('detail_level')->default('normal'); // short, normal, deep
            $table->string('language')->default('en'); // en, sw, etc

            $table->json('meta')->nullable(); // anything extra later
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('onboarding_profiles');
    }
};
