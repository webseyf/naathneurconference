<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membership_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('eligibility_criteria')->nullable();
            $table->text('benefits')->nullable();
            $table->string('fee_display')->default('To be announced upon Assembly formal adoption');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('membership_applications', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no')->unique(); // e.g. MEM-2026-XXXX
            $table->foreignId('category_id')->nullable()->constrained('membership_categories')->nullOnDelete();
            $table->string('full_name');
            $table->string('email');
            $table->string('telephone');
            $table->string('country');
            $table->string('city')->nullable();
            $table->string('occupation')->nullable();
            $table->text('statement_of_intent')->nullable();
            $table->boolean('privacy_consent')->default(true);
            $table->enum('status', ['pending', 'under_review', 'approved', 'rejected', 'suspended', 'archived'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->nullable()->constrained('membership_applications')->nullOnDelete();
            $table->string('membership_no')->unique(); // e.g. NGA-MBR-0001
            $table->foreignId('category_id')->nullable()->constrained('membership_categories')->nullOnDelete();
            $table->string('full_name');
            $table->string('email');
            $table->string('telephone')->nullable();
            $table->string('country');
            $table->enum('status', ['active', 'inactive', 'suspended', 'archived'])->default('active');
            $table->date('joined_date')->nullable();
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category'); // Constitutions, Policies, Reports, Resolutions, Publications, Conference Materials, Forms, General Announcements
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->string('file_name');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('file_mime')->nullable();
            $table->boolean('is_public')->default(true);
            $table->unsignedInteger('download_count')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('news_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('news_articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('news_categories')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('featured_image')->nullable();
            $table->string('author_name')->default('Secretariat Information Bureau');
            $table->string('department')->default('General Secretary');
            $table->enum('status', ['draft', 'pending_review', 'published', 'archived'])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('media_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('media_type', ['image', 'video_url'])->default('image');
            $table->string('file_path')->nullable();
            $table->string('external_url')->nullable();
            $table->string('event_name')->nullable();
            $table->text('caption')->nullable();
            $table->boolean('is_published')->default(true);
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });

        Schema::create('contact_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('telephone')->nullable();
            $table->string('inquiry_category')->default('General Inquiry');
            $table->string('subject');
            $table->text('message');
            $table->enum('status', ['unread', 'read', 'replied', 'archived'])->default('unread');
            $table->text('admin_response')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
        });

        Schema::create('partnership_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('organization_name');
            $table->string('contact_person');
            $table->string('email');
            $table->string('telephone')->nullable();
            $table->string('country');
            $table->string('partnership_type')->default('Institutional Cooperation');
            $table->text('proposal_summary');
            $table->enum('status', ['pending', 'under_review', 'accepted', 'declined'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partnership_inquiries');
        Schema::dropIfExists('contact_inquiries');
        Schema::dropIfExists('media_items');
        Schema::dropIfExists('news_articles');
        Schema::dropIfExists('news_categories');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('members');
        Schema::dropIfExists('membership_applications');
        Schema::dropIfExists('membership_categories');
    }
};
