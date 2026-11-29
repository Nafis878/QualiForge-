<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_requests', function (Blueprint $table) {
            $table->id();

            // Customer and company information
            $table->string('company_name');
            $table->string('contact_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('industry')->nullable();
            $table->string('country')->nullable();

            // Subscription requirements
            $table->text('requirements')->nullable();

            // Request review status
            $table->string('status', 30)->default('new');

            // Admin review information
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();

            // Company created from this request
            $table->foreignId('provisioned_company_id')
                ->nullable()
                ->unique()
                ->constrained('companies')
                ->restrictOnDelete();

            $table->timestamps();

            // Inbox filtering and sorting
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_requests');
    }
};
