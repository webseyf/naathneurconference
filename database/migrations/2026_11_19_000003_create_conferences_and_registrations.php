<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conferences', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('edition')->nullable();
            $table->string('theme')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('location'); // Addis Ababa, Ethiopia
            $table->string('venue')->nullable(); // Configurable placeholder until confirmed
            $table->longText('description')->nullable();
            $table->enum('status', ['upcoming', 'ongoing', 'completed', 'postponed', 'cancelled'])->default('upcoming');
            $table->boolean('registration_open')->default(true);
            $table->boolean('is_featured')->default(true);
            $table->timestamps();
        });

        Schema::create('conference_agendas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conference_id')->constrained()->cascadeOnDelete();
            $table->integer('day_number')->default(1);
            $table->date('session_date')->nullable();
            $table->string('start_time')->nullable();
            $table->string('end_time')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('speaker_name')->nullable();
            $table->string('venue_room')->nullable();
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });

        Schema::create('conference_speakers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conference_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('title')->nullable();
            $table->string('organization')->nullable();
            $table->text('bio')->nullable();
            $table->string('photo_path')->nullable();
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });

        Schema::create('delegate_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conference_id')->constrained()->cascadeOnDelete();
            $table->string('reference_no')->unique(); // e.g. CONF-2026-XXXX
            $table->string('full_name');
            $table->string('email');
            $table->string('telephone');
            $table->string('country');
            $table->string('organization')->nullable();
            $table->string('delegate_category')->default('General Delegate');
            $table->text('message')->nullable();
            $table->boolean('privacy_consent')->default(true);
            $table->enum('status', ['pending', 'approved', 'rejected', 'attended'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delegate_registrations');
        Schema::dropIfExists('conference_speakers');
        Schema::dropIfExists('conference_agendas');
        Schema::dropIfExists('conferences');
    }
};
