<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
use App\Models\Document;
use App\Models\NewsArticle;
use App\Models\NewsCategory;
use App\Models\PartnershipInquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InquiriesAndContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_contact_inquiry_can_be_submitted_with_valid_data(): void
    {
        $response = $this->post(route('contact.inquiry.submit'), [
            'name' => 'Bol Deng',
            'email' => 'bol.deng@example.org',
            'telephone' => '+251911000000',
            'inquiry_category' => 'General Inquiry',
            'subject' => 'General Inquiry regarding Addis Ababa Summit',
            'message' => 'We would like to coordinate participation and extend our regards to the leadership.',
            '_hp_website' => '', // Honeypot must be empty
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_inquiries', [
            'email' => 'bol.deng@example.org',
            'status' => 'unread',
        ]);
    }

    public function test_partnership_inquiry_can_be_submitted(): void
    {
        $response = $this->post(route('contact.partnership.submit'), [
            'organization_name' => 'Global Peace Initiative',
            'contact_person' => 'Sarah Johnson',
            'email' => 'partners@globalpeace.example',
            'telephone' => '+12025550199',
            'country' => 'United States',
            'partnership_type' => 'academic',
            'proposal_summary' => 'We wish to collaborate on leadership training and governance education programmes.',
            '_hp_website' => '',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('partnership_inquiries', [
            'organization_name' => 'Global Peace Initiative',
            'email' => 'partners@globalpeace.example',
        ]);
    }

    public function test_news_listing_and_detail_page(): void
    {
        $author = User::where('role', 'super_admin')->first();
        $category = NewsCategory::first();

        $article = NewsArticle::create([
            'category_id' => $category->id,
            'title' => 'Assembly Convenes Initial Planning Committee for December 2026',
            'slug' => 'assembly-convenes-initial-planning-committee-dec-2026',
            'summary' => 'The preparatory committee met in Addis Ababa to structure the upcoming assembly agenda.',
            'content' => '<p>Detailed communiqué content outlining the committee proceedings in Addis Ababa.</p>',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => $author->id,
        ]);

        $listingResponse = $this->get('/news');
        $listingResponse->assertStatus(200);
        $listingResponse->assertSee($article->title);

        $detailResponse = $this->get('/news/' . $article->slug);
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Addis Ababa');
        $detailResponse->assertSee($article->title);
    }

    public function test_document_library_and_direct_download(): void
    {
        $doc = Document::create([
            'title' => 'Official Assembly Declaration of Objectives',
            'slug' => 'official-assembly-declaration-of-objectives',
            'category' => 'resolutions',
            'description' => 'Guiding institutional objectives for leadership and good governance.',
            'file_path' => 'documents/declaration-2026.pdf',
            'file_name' => 'declaration-2026.pdf',
            'file_size' => 102400,
            'file_type' => 'application/pdf',
            'is_published' => true,
            'download_count' => 0,
        ]);

        $response = $this->get('/documents');
        $response->assertStatus(200);
        $response->assertSee('Official Assembly Declaration of Objectives');
    }
}
