<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('user_engagement_reminders')) {
            Schema::create('user_engagement_reminders', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('interest_key', 80);
                $table->string('title');
                $table->text('message');
                $table->json('data')->nullable();
                $table->timestamp('due_at');
                $table->timestamp('sent_at')->nullable();
                $table->timestamp('last_opened_at')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'interest_key']);
                $table->index(['due_at', 'sent_at']);

                $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_engagement_reminders');
    }
};
