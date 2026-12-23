<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('actor_role', 20);
            $table->string('actor_name', 100);
            $table->string('target_role', 20)->default('All');
            $table->string('category', 40);
            $table->string('action', 30);
            $table->string('title', 150);
            $table->text('message');
            $table->string('reference_type', 50)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->json('metadata')->nullable();
            $table->boolean('is_read_owner')->default(false);
            $table->boolean('is_read_kasir')->default(false);
            $table->timestamps();

            $table->index(['target_role', 'created_at']);
            $table->index(['category', 'created_at']);
            $table->index('is_read_owner');
            $table->index('is_read_kasir');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_notifications');
    }
};
