<?php

namespace Database\Seeders;

use App\Models\Conference;
use App\Models\Document;
use App\Models\InstitutionalPage;
use App\Models\LeadershipProfile;
use App\Models\MembershipCategory;
use App\Models\NewsArticle;
use App\Models\NewsCategory;
use App\Models\Programme;
use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Initial Website Settings
        $settings = [
            ['key' => 'site_name', 'value' => 'Naath Nuer Leadership Global Assembly General Conference', 'group' => 'general', 'type' => 'text', 'label' => 'Website Name'],
            ['key' => 'site_acronym', 'value' => 'NNLGA', 'group' => 'general', 'type' => 'text', 'label' => 'Acronym'],
            ['key' => 'official_domain', 'value' => 'https://www.naathnuerassembly.com', 'group' => 'general', 'type' => 'text', 'label' => 'Canonical Website Domain'],
            ['key' => 'headquarters', 'value' => 'Addis Ababa, Ethiopia', 'group' => 'contact', 'type' => 'text', 'label' => 'Headquarters Location'],
            ['key' => 'official_email', 'value' => 'Nyajesusnyayecu@gmail.com', 'group' => 'contact', 'type' => 'email', 'label' => 'Official Contact Email'],
            ['key' => 'official_phone', 'value' => '+251 956 364 099', 'group' => 'contact', 'type' => 'text', 'label' => 'Official Telephone'],
            ['key' => 'tagline', 'value' => 'United in Leadership. Connected Through Heritage. Working for a Stronger Future.', 'group' => 'general', 'type' => 'text', 'label' => 'Institutional Tagline'],
            ['key' => 'hero_intro', 'value' => 'A global platform dedicated to leadership, unity, cultural heritage, community development and international cooperation.', 'group' => 'general', 'type' => 'textarea', 'label' => 'Hero Introduction'],
            ['key' => 'announcement_enabled', 'value' => '1', 'group' => 'announcement', 'type' => 'boolean', 'label' => 'Enable Announcement Bar'],
            ['key' => 'announcement_text', 'value' => 'Official Notice: Upcoming General Conference on December 12, 2026 in Addis Ababa, Ethiopia. Delegate registration is open.', 'group' => 'announcement', 'type' => 'text', 'label' => 'Announcement Text'],
            ['key' => 'announcement_link', 'value' => '/conference', 'group' => 'announcement', 'type' => 'text', 'label' => 'Announcement Link URL'],
            ['key' => 'indexing_enabled', 'value' => '1', 'group' => 'seo', 'type' => 'boolean', 'label' => 'Enable Search Engine Indexing (Live Search Engines Enabled)'],
            ['key' => 'google_site_verification', 'value' => '', 'group' => 'seo', 'type' => 'text', 'label' => 'Google Search Console Verification Code'],
            ['key' => 'bing_site_verification', 'value' => '', 'group' => 'seo', 'type' => 'text', 'label' => 'Bing Webmaster Tools Verification Code'],
            ['key' => 'meta_description_default', 'value' => 'The official website of the Naath Nuer Leadership Global Assembly, sharing institutional information, leadership, heritage, programmes, conferences and opportunities for community engagement.', 'group' => 'seo', 'type' => 'textarea', 'label' => 'Default SEO Description'],
            ['key' => 'footer_copyright', 'value' => '© ' . date('Y') . ' Naath Nuer Leadership Global Assembly General Conference. All rights reserved.', 'group' => 'general', 'type' => 'text', 'label' => 'Footer Copyright Notice'],
        ];

        foreach ($settings as $setting) {
            WebsiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // 2. Initial Administrative Users
        // Note: Default temporary password set for initial deployment setup; admin should change upon first login.
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@naathnuerassembly.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('AdminNaath2026!'),
                'role' => 'super_admin',
                'phone' => '+251 956 364 099',
                'department' => 'Executive Office of Technology & Records',
                'is_active' => true,
            ]
        );

        $presidentsUser = User::firstOrCreate(
            ['email' => 'presidency@naathnuerassembly.com'],
            [
                'name' => "President's Executive Desk",
                'password' => Hash::make('PresidentDesk2026!'),
                'role' => 'presidents_office',
                'phone' => '+251 956 364 099',
                'department' => "Office of the Founder and President",
                'is_active' => true,
            ]
        );

        $secUser = User::firstOrCreate(
            ['email' => 'secretary@naathnuerassembly.com'],
            [
                'name' => "General Secretariat Office",
                'password' => Hash::make('Secretariat2026!'),
                'role' => 'general_secretary',
                'phone' => '+251 956 364 099',
                'department' => "Office of the General Secretary",
                'is_active' => true,
            ]
        );

        // 3. Verified Leadership Profiles (Strictly the 3 confirmed officeholders)
        $leaders = [
            [
                'name' => 'Dr. Rebecca Nyajesus Nyayecu Duen',
                'position' => 'Founder and President',
                'office_category' => 'presidency',
                'biography' => 'Founder and President of the Naath Nuer Leadership Global Assembly General Conference. Providing executive leadership, institutional vision, and strategic direction for international community dialogue, governance, and unity.',
                'responsibilities' => 'Executive leadership of the Assembly, overall strategic direction, presiding over general conferences, and guiding global institutional engagement.',
                'public_email' => 'Nyajesusnyayecu@gmail.com',
                'public_phone' => '+251 956 364 099',
                'photo_path' => 'images/leaders/rebecca-nyajesus-hd.jpg',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Khoat Chuol Kuoth',
                'position' => 'Deputy President',
                'office_category' => 'presidency',
                'biography' => 'Deputy President of the Naath Nuer Leadership Global Assembly General Conference. Supporting executive oversight, organizational stability, and international delegation coordination.',
                'responsibilities' => 'Assisting the President in executive duties, institutional coordination, community liaison, and delegated executive assignments.',
                'public_email' => null,
                'public_phone' => null,
                'photo_path' => 'images/leaders/khoat-chuol.jpg',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'James GokGok Pelpel',
                'position' => 'General Secretary',
                'office_category' => 'secretariat',
                'biography' => 'General Secretary of the Naath Nuer Leadership Global Assembly General Conference. Managing official secretariat operations, institutional records, resolutions, and general administrative coordination.',
                'responsibilities' => 'Management of official Assembly records, conference resolutions, institutional documentation, administrative notifications, and secretariat correspondence.',
                'public_email' => null,
                'public_phone' => null,
                'photo_path' => 'images/leaders/gokgok-pelpel.jpg',
                'display_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($leaders as $leader) {
            LeadershipProfile::updateOrCreate(['name' => $leader['name']], $leader);
        }

        // 4. Confirmed General Conference (December 12, 2026, Addis Ababa)
        $conference = Conference::updateOrCreate(
            ['slug' => 'general-conference-2026'],
            [
                'title' => 'Naath Nuer Leadership Global Assembly General Conference',
                'edition' => '2026 General Conference',
                'theme' => 'Unity in Leadership, Heritage, and Future Development',
                'start_date' => '2026-12-12',
                'end_date' => '2026-12-14',
                'location' => 'Addis Ababa, Ethiopia',
                'venue' => 'Official Conference Center (To be formally announced upon logistical confirmation)',
                'description' => 'The premier international convening of Naath Nuer community leadership, delegates, scholars, and institutional partners, focusing on leadership development, good governance, community cooperation, cultural preservation, and strategic international partnerships.',
                'status' => 'upcoming',
                'registration_open' => true,
                'is_featured' => true,
            ]
        );

        // Draft Historical Entry: October 12, 2026 Gambella Region conference mention (kept strictly as unpublished draft pending client verification)
        Conference::updateOrCreate(
            ['slug' => 'gambella-conference-draft-2026'],
            [
                'title' => 'Assembly Community Conference (Gambella Region Draft)',
                'edition' => 'Draft Regional Record',
                'theme' => 'Regional Community Dialogue & Leadership Consultations',
                'start_date' => '2026-10-12',
                'end_date' => '2026-10-13',
                'location' => 'Gambella Region, Ethiopia',
                'venue' => 'Regional Assembly Venue (Pending client confirmation)',
                'description' => 'Draft historical record based on preliminary community announcement. Retained internally in administrative drafts pending official institutional verification and documentation.',
                'status' => 'completed',
                'registration_open' => false,
                'is_featured' => false,
            ]
        );

        // 5. Core Focus Programmes
        $programmes = [
            [
                'title' => 'Leadership and Good Governance',
                'slug' => 'leadership-and-good-governance',
                'focus_area' => 'Governance',
                'summary' => 'Fostering institutional integrity, leadership excellence, and collaborative decision-making across global community leadership.',
                'description' => 'The Assembly promotes structured leadership dialogues, consultative governance practices, and ethical community administration to ensure responsive representation across all constituencies.',
                'strategic_objectives' => "- Enhance leadership capabilities and public service ethics.\n- Establish regular forums for consultative governance and community accountability.\n- Strengthen institutional coordination among diaspora and regional leadership bodies.",
                'status' => 'published',
                'display_order' => 1,
            ],
            [
                'title' => 'Unity and Community Cooperation',
                'slug' => 'unity-and-community-cooperation',
                'focus_area' => 'Community',
                'summary' => 'Connecting Naath Nuer communities, diaspora organizations, and regional stakeholders in common purpose and solidarity.',
                'description' => 'Facilitating international bridge-building, diaspora integration, and coordinated social development initiatives that bring together community members regardless of geographical borders.',
                'strategic_objectives' => "- Maintain an active global directory and communication network.\n- Facilitate cross-regional community exchange initiatives.\n- Support collective welfare, social solidarity, and cooperative assistance.",
                'status' => 'published',
                'display_order' => 2,
            ],
            [
                'title' => 'Cultural Heritage and Identity Preservation',
                'slug' => 'cultural-heritage-and-identity',
                'focus_area' => 'Heritage',
                'summary' => 'Safeguarding Thok Nath linguistic heritage, documented historical knowledge, and authentic community traditions.',
                'description' => 'Dedicated to authentic linguistic documentation, oral history preservation, cultural education for youth, and collaboration with academic institutions researching Nuer language and history.',
                'strategic_objectives' => "- Support Thok Nath linguistic study and intergenerational language learning.\n- Document authentic oral traditions while preserving academic distinctions.\n- Partner with recognized researchers and cultural repositories.",
                'status' => 'published',
                'display_order' => 3,
            ],
            [
                'title' => "Women's and Youth Leadership",
                'slug' => 'womens-and-youth-participation',
                'focus_area' => 'Inclusion',
                'summary' => 'Empowering women leaders and emerging youth through education, mentorship, and direct participation in Assembly governance.',
                'description' => 'Ensuring women and young people are central decision-makers in all Assembly conferences, educational committees, and community leadership programmes.',
                'strategic_objectives' => "- Expand youth leadership mentorship and professional development.\n- Institutionalize women's advisory desks in Assembly proceedings.\n- Facilitate higher education scholarships and community academic forums.",
                'status' => 'published',
                'display_order' => 4,
            ],
            [
                'title' => 'Peacebuilding and Humanitarian Cooperation',
                'slug' => 'peacebuilding-and-humanitarian-cooperation',
                'focus_area' => 'Peacebuilding',
                'summary' => 'Supporting non-violent dispute resolution, community reconciliation, and cooperative humanitarian support.',
                'description' => 'Engaging with community elders, international humanitarian organizations, and regional stakeholders to advance peaceful coexistence and humanitarian relief coordination.',
                'strategic_objectives' => "- Facilitate community-level dialogue and conflict resolution workshops.\n- Coordinate humanitarian assessments with international partners.\n- Promote peaceful coexistence and mutual respect across neighboring communities.",
                'status' => 'published',
                'display_order' => 5,
            ],
            [
                'title' => 'International Partnerships and Institutional Engagement',
                'slug' => 'international-partnerships',
                'focus_area' => 'Partnerships',
                'summary' => 'Building credible institutional ties with international bodies, NGOs, academic institutions, and multilateral partners.',
                'description' => 'Developing transparent, mutual-benefit partnerships that support sustainable community development, educational capacity, and international visibility.',
                'strategic_objectives' => "- Establish liaison channels with international non-governmental organizations.\n- Collaborate with academic institutions on linguistic and historical research.\n- Promote transparent institutional cooperation guidelines.",
                'status' => 'published',
                'display_order' => 6,
            ],
        ];

        foreach ($programmes as $programme) {
            Programme::updateOrCreate(['slug' => $programme['slug']], $programme);
        }

        // 6. Configurable Membership Categories
        $categories = [
            [
                'name' => 'General Assembly Delegate Member',
                'slug' => 'general-delegate-member',
                'description' => 'Individual membership for community members and advocates dedicated to supporting the Assembly’s mission and conference deliberations.',
                'eligibility_criteria' => 'Open to adult members and supporters of the Naath Nuer global community who subscribe to the principles of unity, good governance, and cultural preservation.',
                'benefits' => 'Access to Assembly communiqués, participation in public sessions of the General Conference, and voting eligibility in designated member forums as determined by the Assembly charter.',
                'fee_display' => 'To be formally determined by Assembly governance upon constitutional ratification',
                'is_active' => true,
            ],
            [
                'name' => 'Institutional & Community Organization Affiliate',
                'slug' => 'institutional-affiliate',
                'description' => 'Affiliate status for registered community associations, diaspora cultural groups, and mutual-aid societies.',
                'eligibility_criteria' => 'Recognized community organizations, diaspora associations, and non-profit cultural bodies sharing the Assembly’s community development goals.',
                'benefits' => 'Organizational representation in conference sessions, joint initiative consultation, and institutional listing in the Assembly community directory.',
                'fee_display' => 'Subject to institutional charter guidelines',
                'is_active' => true,
            ],
            [
                'name' => 'Youth and Academic Scholar Member',
                'slug' => 'youth-academic-member',
                'description' => 'Special participation tier for students, emerging youth leaders, and researchers engaging in linguistic and cultural studies.',
                'eligibility_criteria' => 'Students, researchers, and young community leaders aged 18–35 with an active commitment to educational advancement and heritage preservation.',
                'benefits' => 'Participation in youth leadership symposia, research collaboration opportunities, and capacity-building workshops.',
                'fee_display' => 'Complimentary or nominal registration upon verification',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            MembershipCategory::updateOrCreate(['slug' => $category['slug']], $category);
        }

        // 7. News Categories
        $newsCats = [
            ['name' => 'Assembly Communiqués & Notices', 'slug' => 'assembly-notices'],
            ['name' => 'General Conference Updates', 'slug' => 'conference-updates'],
            ['name' => 'Cultural Heritage & Language', 'slug' => 'heritage-and-culture'],
            ['name' => 'Community Initiatives', 'slug' => 'community-initiatives'],
        ];

        foreach ($newsCats as $cat) {
            NewsCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 8. Core Institutional Pages (with editable, respectful, fact-based initial content)
        $pages = [
            [
                'slug' => 'about',
                'title' => 'About the Assembly',
                'subtitle' => 'Institutional Identity, Purpose and Stated Objectives',
                'meta_title' => 'About Us | Naath Nuer Leadership Global Assembly',
                'meta_description' => 'Learn about the mission, purpose, leadership, and core objectives of the Naath Nuer Leadership Global Assembly General Conference.',
                'content' => "<h3>Institutional Identity & Stated Purpose</h3>
<p>The <strong>Naath Nuer Leadership Global Assembly General Conference</strong> provides an institutional platform dedicated to leadership development, community unity, cultural heritage preservation, social development, and international cooperation.</p>
<p>Through structured dialogue, community consultation, and collective participation, the Assembly seeks to strengthen connections among Naath Nuer communities and international supporters across South Sudan, the Gambella region of Ethiopia, and the global diaspora.</p>

<h3>Core Stated Objectives</h3>
<ul>
    <li><strong>Connecting Communities:</strong> Linking Naath Nuer communities and supporters internationally to foster mutual understanding and solidarity.</li>
    <li><strong>Leadership and Good Governance:</strong> Promoting integrity, accountability, and ethical governance across community leadership structures.</li>
    <li><strong>Unity and Community Cooperation:</strong> Encouraging harmony, collective welfare, and constructive engagement among community bodies.</li>
    <li><strong>Cultural Heritage & Identity:</strong> Supporting the documentation, preservation, and education of Thok Nath language and traditions.</li>
    <li><strong>Community Development:</strong> Facilitating initiatives that enhance socio-economic well-being, education, and healthcare awareness.</li>
    <li><strong>Women’s & Youth Participation:</strong> Ensuring full, equitable engagement of women and youth in community decision-making.</li>
    <li><strong>Peacebuilding & Humanitarian Cooperation:</strong> Supporting peaceful dispute resolution and coordinating with humanitarian partners.</li>
    <li><strong>International Partnerships:</strong> Cultivating institutional relationships with international organizations and academic institutions.</li>
    <li><strong>General Conferences:</strong> Convening international assemblies to address community challenges and chart strategic pathways.</li>
</ul>

<div class=\"p-4 my-6 bg-ivory rounded-lg border border-gold-300 text-sm\">
    <strong>Note on Institutional Documentation:</strong> The Assembly’s mission, vision, and operational bylaws are presented as working institutional drafts subject to ongoing formal review and adoption by the General Assembly.
</div>",
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'slug' => 'history-heritage',
                'title' => 'Naath/Nuer History & Heritage',
                'subtitle' => 'Linguistic Identity, Cultural Legacy and Academic Documentation',
                'meta_title' => 'History & Cultural Heritage | Naath Nuer Leadership Global Assembly',
                'meta_description' => 'Fact-based, academically grounded cultural and linguistic background on the Naath (Nuer) community, language, and heritage preservation.',
                'content' => "<h3>Who are the Naath?</h3>
<p>The term <strong>Naath</strong> is the authentic self-designation used by the Nuer people to refer to themselves as a community. The language spoken across the community is known as <strong>Thok Nath</strong>.</p>
<p>Geographically and historically, Naath communities have established deep ancestral roots across the plains of South Sudan and the Gambella region of western Ethiopia. Their history, social organization, language, and cultural resilience have earned international recognition in anthropological, historical, and linguistic scholarship.</p>

<h3>Academic Research References</h3>
<p>The Assembly is committed to factual, academically verified cultural representation that clearly distinguishes published scholarly research from oral tradition:</p>
<ul>
    <li><strong>Linguistic Studies:</strong> Tatiana Reid, <em>Nuer</em>, Journal of the International Phonetic Association, Cambridge University Press (2023/2024). <a href=\"https://doi.org/10.1017/S0025100323000191\" target=\"_blank\" class=\"text-primary-600 underline font-semibold\">DOI: 10.1017/S0025100323000191</a>. This scholarship examines the intricate phonological and tonal structures of Thok Nath.</li>
    <li><strong>Historical & Regional Integration:</strong> Shimels Ayele Yalew, <em>Efforts and Challenges of Integrating Peripheral Ethnic Groups into Ethiopia 1902–1974: The Case of Nuer/Naath</em>, Ethiopian Journal of Social Sciences, Bahir Dar University (2022). <a href=\"https://journals.bdu.edu.et/index.php/ejss/article/view/1036\" target=\"_blank\" class=\"text-primary-600 underline font-semibold\">BDU EJSS Archive</a>.</li>
</ul>

<h3>Distinction Between People and Assembly History</h3>
<p>The millennia-long cultural history of the Naath people must be distinguished from the organizational history of this specific Assembly. While the community’s heritage is timeless, the Assembly operates as a modern institutional vehicle designed to convene contemporary leadership dialogues. Full founding documentation of the Assembly will be published as institutional archives are formalized.</p>

<h3>Heritage Preservation for Future Generations</h3>
<p>Preserving Thok Nath for future generations—particularly youth growing up in diaspora communities across North America, Europe, Australia, and urban centers across Africa—remains an essential institutional focus area. The Assembly encourages cultural education, linguistic documentation, and scholarly exchange.</p>",
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'slug' => 'governance',
                'title' => 'Assembly Governance & Structure',
                'subtitle' => 'Institutional Offices, Accountability, and Administrative Procedures',
                'meta_title' => 'Governance & Structure | Naath Nuer Leadership Global Assembly',
                'meta_description' => 'Explore the governance framework, executive leadership, and administrative accountability of the Naath Nuer Leadership Global Assembly.',
                'content' => "<h3>Governance Principles</h3>
<p>The Naath Nuer Leadership Global Assembly is committed to principles of transparent administration, collective consultation, ethical stewardship, and dedicated service to community advancement.</p>

<h3>Executive Leadership Offices</h3>
<ul>
    <li><strong>Office of the Founder and President:</strong> Provides overarching leadership, institutional vision, and foreign institutional representation. Officeholder: <strong>Dr. Rebecca Nyajesus Nyayecu Duen</strong>.</li>
    <li><strong>Office of the Deputy President:</strong> Supports executive governance, organizational continuity, and institutional coordination. Officeholder: <strong>Khoat Chuol Kuoth</strong>.</li>
    <li><strong>General Secretariat:</strong> Oversees official administrative management, conference records, documentation, and institutional communications. Officeholder: <strong>James GokGok Pelpel</strong>.</li>
</ul>

<h3>Administrative Accountability</h3>
<p>All official administrative actions, membership records, financial statements, and conference proceedings are subject to administrative review. Institutional bylaws, reporting procedures, and committee terms of reference are currently under systematic formalization to ensure high international standards.</p>",
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'slug' => 'privacy',
                'title' => 'Privacy Policy & Data Protection Notice',
                'subtitle' => 'Commitment to User Confidentiality and Responsible Record Management',
                'meta_title' => 'Privacy Policy | Naath Nuer Leadership Global Assembly',
                'meta_description' => 'Official privacy policy explaining how delegate and membership information is collected, protected, and processed by the Assembly.',
                'content' => "<h3>1. Introduction</h3>
<p>The Naath Nuer Leadership Global Assembly General Conference (\"the Assembly\", \"we\", \"our\") respects the privacy and confidentiality of delegates, members, applicants, and website visitors. This notice explains what information we collect, how it is handled, and the safeguards applied.</p>

<h3>2. Information We Collect</h3>
<p>We collect only the minimum information necessary to process conference delegate registrations, membership applications, and institutional inquiries:</p>
<ul>
    <li><strong>Conference Delegates:</strong> Full name, email address, telephone number, country of residence, and optional organizational affiliation.</li>
    <li><strong>Membership Applicants:</strong> Full name, contact email, telephone, country, city, occupation, and statement of community intent.</li>
    <li><strong>Contact Inquiries:</strong> Name, contact details, and message subject.</li>
</ul>
<p>We do not collect sensitive government identification numbers, financial account details, or passport numbers through our public website.</p>

<h3>3. Purpose and Access Control</h3>
<p>Information submitted is used strictly for conference administration, membership verification, and responding to inquiries. We enforce strict role-based access control inside our administration system. Specifically, financial administrators and media personnel are strictly restricted from accessing private membership records.</p>

<h3>4. Data Retention and Inquiries</h3>
<p>Records are retained in accordance with institutional governance requirements. To request clarification, record review, or updates regarding personal submissions, please contact our secretariat at <a href=\"mailto:Nyajesusnyayecu@gmail.com\" class=\"text-primary-600 underline\">Nyajesusnyayecu@gmail.com</a>.</p>

<div class=\"p-4 my-4 bg-gray-50 border border-gray-200 text-xs text-gray-600 rounded\">
    <em>Draft Notice: This privacy policy is subject to ongoing review by the Assembly’s legal and administrative counsel.</em>
</div>",
                'status' => 'published',
                'published_at' => now(),
            ],
        ];

        foreach ($pages as $p) {
            InstitutionalPage::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // 9. Documents are published directly by administrators via the DirectAdmin portal.
        // No hardcoded demo documents are seeded.

        // 10. Multiple SEO-Optimized News Articles
        $newsCategory1 = NewsCategory::where('slug', 'conference-updates')->first() ?? NewsCategory::first();
        $newsCategory2 = NewsCategory::where('slug', 'assembly-notices')->first() ?? NewsCategory::first();
        $newsCategory3 = NewsCategory::where('slug', 'heritage-and-culture')->first() ?? NewsCategory::first();
        $newsCategory4 = NewsCategory::where('slug', 'community-initiatives')->first() ?? NewsCategory::first();

        $authorId = $superAdmin->id;

        $articles = [
            [
                'category_id' => $newsCategory1->id,
                'created_by' => $authorId,
                'author_name' => 'Secretariat Information Bureau',
                'title' => 'Preparations Underway in Addis Ababa for December 12, 2026 General Conference',
                'slug' => 'preparations-underway-addis-ababa-dec-2026-conference',
                'excerpt' => 'The Assembly Secretariat in Addis Ababa confirms logistical milestones and opens international delegate accreditation for the December 12 convening.',
                'content' => '<p>The Secretariat of the <strong>Naath Nuer Leadership Global Assembly General Conference</strong> has formally announced that organizational arrangements for the upcoming December 12, 2026 gathering in Addis Ababa, Ethiopia are progressing smoothly.</p><p>Delegates representing community associations across South Sudan, the Gambella regional state of Ethiopia, and the global diaspora in North America, Europe, Australia, and East Africa have commenced pre-registration. The conference agenda will address strategic leadership development, good governance, cultural preservation, and institutional partnerships.</p><p>Prospective attendees are encouraged to submit their delegate credential applications online via the official conference portal.</p>',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'category_id' => $newsCategory2->id,
                'created_by' => $authorId,
                'author_name' => 'Office of the General Secretary',
                'title' => 'Assembly Secretariat Outlines Core Agenda for Unity, Peacebuilding and Governance',
                'slug' => 'assembly-secretariat-outlines-agenda-unity-governance',
                'excerpt' => 'Executive leadership establishes nine foundational objectives emphasizing ethical stewardship, community solidarity, and transparent administration.',
                'content' => '<p>In an official communiqué released from the Headquarters in Addis Ababa, the Executive Leadership underscored the Assembly\'s dedicated purpose: connecting Naath Nuer communities and international supporters to foster good governance and collective development.</p><p>General Secretary James GokGok Pelpel affirmed that the General Conference serves as a transparent forum where community leaders, academic scholars, and youth representatives can collaborate on peaceful dispute resolution and community advancement.</p>',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'category_id' => $newsCategory3->id,
                'created_by' => $authorId,
                'author_name' => 'Cultural Heritage Desk',
                'title' => 'Advancing Thok Nath Linguistic Documentation and Cultural Heritage Preservation',
                'slug' => 'advancing-thok-nath-linguistic-documentation-heritage',
                'excerpt' => 'Scholarly research and academic partnerships highlight the cultural importance of documenting Thok Nath language and intergenerational traditions.',
                'content' => '<p>Preserving the linguistic richness of <em>Thok Nath</em> and the cultural identity of the Naath people constitutes a central pillar of the Assembly\'s educational mandate. Drawing on peer-reviewed academic literature—including linguistic analyses published in the <em>Journal of the International Phonetic Association</em>—the Assembly is establishing an archival initiative to support digital learning materials for diaspora youth.</p><p>Community educators and researchers are invited to contribute documentation to the Assembly’s central library.</p>',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(9),
            ],
            [
                'category_id' => $newsCategory4->id,
                'created_by' => $authorId,
                'author_name' => 'Youth and Women Affairs Bureau',
                'title' => 'Youth and Women Empowerment Initiative Launched by the Global Assembly',
                'slug' => 'youth-and-women-empowerment-initiative-launched',
                'excerpt' => 'Dedicated bureaus established to ensure inclusive participation, educational mentorship, and leadership capacity building for women and youth.',
                'content' => '<p>The Assembly has unveiled a dedicated framework designed to expand leadership opportunities for women and emerging young professionals. Recognizing that sustainable community progress depends on inclusive governance, the program will facilitate leadership symposia and academic scholarships during the December 2026 conference sessions.</p>',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(12),
            ],
            [
                'category_id' => $newsCategory1->id,
                'created_by' => $authorId,
                'author_name' => 'International Liaison Desk',
                'title' => 'International Observer Delegations and Partner Organizations Begin Consultation',
                'slug' => 'international-observer-delegations-begin-consultation',
                'excerpt' => 'Global institutions, academic researchers, and partner organizations engage in preparatory consultations ahead of the plenary summit.',
                'content' => '<p>The Assembly\'s international liaison desk has initiated preliminary dialogues with civil society organizations, academic institutions, and regional development partners. These collaborative engagements ensure that the 2026 General Conference generates actionable resolutions and long-term cooperative agreements.</p>',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(15),
            ],
        ];

        foreach ($articles as $art) {
            NewsArticle::updateOrCreate(['slug' => $art['slug']], $art);
        }
    }
}
