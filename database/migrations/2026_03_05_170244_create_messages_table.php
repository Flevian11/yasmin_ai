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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();

            $table->enum('role', ['user', 'assistant'])->index();
            $table->longText('content')->nullable();

            // For file uploads (store paths + metadata)
            $table->json('attachments')->nullable();

            // status helps offline sync & streaming later
            $table->enum('status', ['sent', 'pending', 'failed'])->default('sent')->index();

            $table->timestamps();

            $table->index(['conversation_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
