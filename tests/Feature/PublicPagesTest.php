<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_homepage_renders_successfully_with_authoritative_information(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Naath Nuer');
        $response->assertSee('United in Leadership. Connected Through Heritage.');
        $response->assertSee('December 12, 2026');
        $response->assertSee('Addis Ababa, Ethiopia');
        // Verified 3 officeholders
        $response->assertSee('Dr. Rebecca Nyajesus Nyayecu Duen');
        $response->assertSee('Khoat Chuol Kuoth');
        $response->assertSee('James GokGok Pelpel');
    }

    public function test_about_page_renders_with_stated_objectives(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertSee('About the Assembly');
        $response->assertSee('Stated Institutional Objectives');
        $response->assertSee('Addis Ababa, Ethiopia');
    }

    public function test_history_and_heritage_page_renders_with_academic_citations(): void
    {
        $response = $this->get('/history-heritage');

        $response->assertStatus(200);
        $response->assertSee('Naath History', false);
        $response->assertSee('Thok Nath', false);
        $response->assertSee('Tatiana Reid', false);
        $response->assertSee('Shimels Ayele Yalew', false);
    }

    public function test_governance_page_renders(): void
    {
        $response = $this->get('/governance');

        $response->assertStatus(200);
        $response->assertSee('Governance', false);
        $response->assertSee('Executive Office of the President', false);
        $response->assertSee('General Secretariat', false);
    }

    public function test_leadership_page_renders_verified_leaders(): void
    {
        $response = $this->get('/leadership');

        $response->assertStatus(200);
        $response->assertSee('Dr. Rebecca Nyajesus Nyayecu Duen');
        $response->assertSee('Founder and President');
        $response->assertSee('Khoat Chuol Kuoth');
        $response->assertSee('Deputy President');
        $response->assertSee('James GokGok Pelpel');
        $response->assertSee('General Secretary');
    }

    public function test_general_conference_page_renders(): void
    {
        $response = $this->get('/conference');

        $response->assertStatus(200);
        $response->assertSee('General Conference 2026');
        $response->assertSee('December 12, 2026');
        $response->assertSee('Addis Ababa, Ethiopia');
    }

    public function test_membership_page_renders_categories(): void
    {
        $response = $this->get('/membership');

        $response->assertStatus(200);
        $response->assertSee('Assembly Membership');
        $response->assertSee('General Assembly Delegate Member');
    }

    public function test_contact_page_renders_verified_contact_info(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
        $response->assertSee('Addis Ababa, Ethiopia');
        $response->assertSee('Nyajesusnyayecu@gmail.com');
        $response->assertSee('+251 956 364 099');
        $response->assertSee('https://www.naathnuerassembly.com');
    }

    public function test_robots_txt_allows_indexing_and_points_to_sitemap(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $response->assertSee('Allow: /');
        $response->assertSee('Sitemap: https://www.naathnuerassembly.com/sitemap.xml');
        $response->assertSee('Disallow: /admin');
    }

    public function test_production_seo_sets_index_headers_and_meta_robots(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Robots-Tag', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1');
        $response->assertSee('<meta name="robots" content="index, follow', false);
    }

    public function test_admin_routes_are_protected_with_noindex(): void
    {
        $response = $this->get('/admin/login');

        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }

    public function test_sitemap_xml_returns_valid_xml_with_all_sections(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee('<loc>https://www.naathnuerassembly.com/</loc>', false);
        $response->assertSee('<loc>https://www.naathnuerassembly.com/conference</loc>', false);
        $response->assertSee('<loc>https://www.naathnuerassembly.com/books</loc>', false);
        $response->assertSee('<loc>https://www.naathnuerassembly.com/books/queen-of-kings-edition-2</loc>', false);
        $response->assertSee('<loc>https://www.naathnuerassembly.com/books/queen-of-kings-canaan-wakanda</loc>', false);
        $response->assertSee('<loc>https://www.naathnuerassembly.com/gallery</loc>', false);
    }

    public function test_gallery_page_renders_official_seals_and_photos(): void
    {
        $response = $this->get('/gallery');

        $response->assertStatus(200);
        $response->assertSee('Institutional Gallery');
        $response->assertSee('Official Seals');
        $response->assertSee('seal-assembly-council.jpg');
        $response->assertSee('seal-supreme-court.jpg');
        $response->assertSee('seal-flag-paddle.jpg');
        $response->assertSee('Supreme Council Seal');
        $response->assertSee('Council Supreme Court Seal');
        $response->assertSee('National Flag');
    }

    public function test_conference_page_displays_updated_birr_pricing(): void
    {
        $response = $this->get('/conference');

        $response->assertStatus(200);
        $response->assertSee('ETB 925,000'); // VVIP
        $response->assertSee('ETB 370,000'); // VIP
        $response->assertSee('ETB 185,000'); // GOLD
        $response->assertSee('ETB 92,500');  // WHITE
        $response->assertSee('ETB 55,500');  // BLUE & GREEN
        $response->assertSee('ETB 37,000');  // MEDIA
        $response->assertSee('ETB 18,500');  // STAFF
    }

    public function test_books_library_page_renders_with_official_publications(): void
    {
        $response = $this->get('/books');

        $response->assertStatus(200);
        $response->assertSee('Official Books Library');
        $response->assertSee('Dr. Rebecca Nyajesus Nyayecu Duen');
        $response->assertSee('QUEEN OF KINGS');
        $response->assertSee('Empress Nyajesus Nyayecu Elect of God');
        $response->assertSee('Davidic Solomonic Dynasty');
        $response->assertSee('1000221130905'); // CBE Birr
        $response->assertSee('1000811061631'); // CBE USD
        $response->assertSee('18,500');
        $response->assertSee('queen-of-kings-edition-2');
        $response->assertSee('queen-of-kings-canaan-wakanda');
        $response->assertDontSee('https://a.co/d/0aFDncbs');
    }

    public function test_book_detail_pages_render_with_purchase_system(): void
    {
        $response1 = $this->get('/books/queen-of-kings-edition-2');
        $response1->assertStatus(200);
        $response1->assertSee('QUEEN OF KINGS');
        $response1->assertSee('1000221130905');
        $response1->assertSee('1000811061631');
        $response1->assertSee('Place Order', false);
        $response1->assertSee('No automated PDF download', false);

        $response2 = $this->get('/books/queen-of-kings-canaan-wakanda');
        $response2->assertStatus(200);
        $response2->assertSee('QUEEN OF KINGS');
        $response2->assertSee('1000221130905');
        $response2->assertSee('1000811061631');
        $response2->assertSee('Place Order', false);
    }

    public function test_language_switcher_is_removed_keeping_clean_english(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('google_translate_element');
        $response->assertDontSee('switchLanguage');
    }
}
