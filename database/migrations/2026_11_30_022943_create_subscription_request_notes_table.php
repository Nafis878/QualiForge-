<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        if (!Schema::hasTable('subscription_request_notes')) {
            Schema::create('subscription_request_notes', function (Blueprint $table) {
                $table->id();

                $table->foreignId('subscription_request_id')
                    ->constrained('subscription_requests')
                    ->cascadeOnDelete();

                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->text('note');

                $table->timestamps();
            });
        }

        Schema::table('subscription_request_notes', function (Blueprint $table) {
            $table->index(
                ['subscription_request_id', 'created_at'],
                'sr_notes_request_created_idx'
            );
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('subscription_request_notes');
    }
};
