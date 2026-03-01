<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')
                ->constrained()
                ->cascadeOnDelete();

            // Pour les +1 / +2
            $table->foreignId('parent_registration_id')
                ->nullable()
                ->constrained('registrations')
                ->cascadeOnDelete();

            // Token unique pour invitation / annulation
            $table->string('invite_token')->unique();

            // ⚠️ IMPORTANT : nullable pour permettre les +1/+2 "sièges"
            $table->string('guest_email')->nullable();

            $table->string('guest_name')->nullable();

            $table->enum('status', [
                'INVITED',
                'REGISTERED',
                'CANCELLED'
            ])->default('INVITED');

            $table->boolean('is_attending')->default(false);

            $table->text('dietary_info')->nullable();

            $table->timestamp('email_sent_at')->nullable();
            $table->timestamp('registered_at')->nullable();

            $table->timestamps();

            // 🔒 Empêche doublon email sur un même event
            $table->unique(['event_id', 'guest_email'], 'registrations_event_email_unique');

            $table->index(['event_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};