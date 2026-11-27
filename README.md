# Naath Nuer Leadership Global Assembly General Conference
## Official Institutional Web Application & Administration Portal

**Canonical Production URL:** [https://www.naathnuerassembly.com](https://www.naathnuerassembly.com)  
**Headquarters:** Addis Ababa, Ethiopia  
**Upcoming General Conference:** December 12, 2026 — Addis Ababa, Ethiopia  

---

## 1. Verified Institutional Information

| Field | Official Value |
|---|---|
| **Official Name** | Naath Nuer Leadership Global Assembly General Conference |
| **Founder and President** | Dr. Rebecca Nyajesus Nyayecu Duen |
| **Deputy President** | Khoat Chuol Kuoth |
| **General Secretary** | James GokGok Pelpel |
| **Official Contact Email** | `Nyajesusnyayecu@gmail.com` |
| **Official Contact Telephone** | `+251 956 364 099` |
| **Official Canonical Domain** | `https://www.naathnuerassembly.com` (*Strictly `.com`, HTTPS, www*) |
| **Conference Date** | December 12, 2026 |
| **Conference Venue** | Addis Ababa, Ethiopia |

---

## 2. Technical Stack & Architecture

- **Backend:** PHP 8.2+ / Laravel 12.59 (Dual SQLite development & MySQL production compatibility)
- **Frontend:** Laravel Blade, Tailwind CSS v3, Alpine.js, Google Fonts (Libre Baskerville serif for headings & Inter for body text)
- **Styling System:** CSS variables based on royal blue (`#173F78`), navy (`#102B50`), gold (`#C49A43`), ivory (`#F8F5EC`), and clean whites
- **Hosting Environment Target:** DirectAdmin shared hosting (zero mandatory daemons, workers, or Redis)
- **Spam Prevention:** CSRF protection, honeypot inputs (`_hp_website`), rate-limiting
- **Search Engine Indexing Control:** Default `noindex, nofollow, noarchive` staging protection toggleable via `.env` or the administrative dashboard
- **Security & Authorization:** Role-Based Access Control (RBAC) across 7 specialized departments, password hashing via Bcrypt, and strict privacy boundaries

---

## 3. Departmental Role-Based Access Control (RBAC)

The application enforces fine-grained access control across 7 roles:

1. **Super Admin (`super_admin`):** Full system access, administrator management, website configuration, and audit logs.
2. **President's Office (`presidents_office`):** Strategic oversight, draft communiqués, executive notices, and institutional page reviews.
3. **General Secretary (`general_secretary`):** Assembly records, official communiqués, resolutions, conferences, and general inquiries.
4. **Membership Department (`membership_dept`):** Membership application reviews, approvals, member ID generation, member registry, and CSV exports.
5. **Conference Department (`conference_dept`):** General conference management, schedule/agenda builder, speaker profiles, delegate registrations, and badge registries.
6. **Media Department (`media_dept`):** News articles, press statements, document library uploads, and public media assets.
7. **Finance Department (`finance_dept`):** Conference financial records and sponsorship summaries. **Strict Prompt Constraint Enforced:** The Finance Department is strictly restricted and denied access from viewing private membership data.

---

## 4. Key Public Features & Modules

- **Institutional Homepage:** Hero section with official notice bar, conference countdown to December 12, 2026, stated Assembly objectives, leadership cards, programmes showcase, and latest communiqués.
- **The Assembly Overview (`/about`):** Detailed narrative of the 9 stated institutional objectives, institutional structure, and Addis Ababa secretariat.
- **History & Cultural Heritage (`/history-heritage`):** Scholarly documentation with peer-reviewed academic citations:
  - *Tatiana Reid (2023/2024)*, *Nuer*, Journal of the International Phonetic Association, Cambridge University Press (DOI: 10.1017/S0025100323000191).
  - *Shimels Ayele Yalew (2022)*, *Efforts and Challenges of Integrating Peripheral Ethnic Groups into Ethiopia 1902–1974: The Case of Nuer/Naath*, Ethiopian Journal of Social Sciences.
- **Leadership Profiles (`/leadership`):** Verified profiles for Founder & President Dr. Rebecca Nyajesus Nyayecu Duen, Deputy President Khoat Chuol Kuoth, and General Secretary James GokGok Pelpel, with admin-editable biographies.
- **Governance & Departments (`/governance`):** Organizational chart, secretariat bureaus, and procedural governance.
- **General Conference (`/conference`):** Interactive conference portal for the Addis Ababa 2026 assembly, agenda breakdown, speaker profiles, and online delegate registration.
- **Delegate Registration (`/conference/register`):** Validated registration form with passport/ID details, emergency contacts, dietary requirements, honeypot spam protection, reference generation (`CONF-2026-XXXXXX`), and confirmation slip.
- **Membership Application (`/membership/apply`):** Multicategory membership system (Diaspora, Student & Youth, Institutional/Associate) with unique tracking references (`APP-XXXXXX`).
- **Programmes & Initiatives (`/programmes`):** Six key pillars: Good Governance, Cultural Preservation, Youth & Women Empowerment, Peacebuilding, Educational Advancement, and Economic Development.
- **News & Communiqués (`/news`):** Official institutional announcements with category filtering, search, and reading view.
- **Document Library (`/documents`):** Downloadable resolutions, reports, and public statements with download tracking.
- **Contact & Partnerships (`/contact`, `/partnerships`):** Direct Secretariat messaging and institutional partnership inquiry forms.

---

## 5. Administrative Dashboard Features (`/admin`)

- **Secure Login & Session Management:** Authenticated via `admin.auth` middleware with rate-limiting.
- **Executive Metric Counters:** Total delegates, pending applications, active members, published articles, and inquiries.
- **Conference Management:** CRUD operations for conferences, agenda items, speakers, and delegate registry with CSV export.
- **Membership Management:** Workflow review (`pending` &rarr; `under_review` &rarr; `approved` / `rejected`), automatic generation of permanent Member Numbers (`NNLA-2026-XXXX`), and CSV exports.
- **Leadership Profile Editor:** Update photos, biographies, and order of appearance.
- **Institutional Page CMS:** Edit mission, vision, and core page contents.
- **News & Document CMS:** Draft and publish communiqués and upload official documents.
- **Inquiry Management:** Review contact messages and partnership proposals.
- **System Settings & Staging Control:** Toggle announcement banners, conference dates, contact information, and search engine indexing.
- **Immutable Audit Activity Log:** Timestamped audit trail tracking administrative actions.

---

## 6. Installation & Local Development

### Prerequisites
- PHP 8.2 or higher
- SQLite3 or MySQL 8.0+
- Composer & Node.js

### Setup Steps
```bash
# Clone the repository and navigate into it
cd "naack confrence project"

# Install PHP and Node dependencies (if starting fresh)
composer install
npm install

# Compile frontend assets
npm run build

# Configure environment
cp .env.example .env
php artisan key:generate

# Run database migrations and seed default institutional content
php artisan migrate --seed

# Create your first Super Administrator account
php artisan assembly:make-admin yourname@naathnuerassembly.com --name="Assembly Admin" --role=super_admin

# Start the local development server
php artisan serve
```

---

## 7. Running the Automated Test Suite

The repository includes a comprehensive PHPUnit / Pest feature test suite verifying security, access control, forms, validation, and SEO protection:

```bash
php artisan test
```

### Verified Test Suites (25 Tests, 88 Assertions — 100% Green)
- `AdminSecurityAndWorkflowTest`: Guest redirection, login authentication, RBAC boundaries, strict Finance Dept membership restriction, and Super Admin settings updates.
- `ConferenceRegistrationTest`: Delegate submissions, reference generation, privacy consent validation, and honeypot spam traps.
- `MembershipApplicationTest`: Membership application submissions, validation, and tracking reference generation.
- `InquiriesAndContentTest`: Contact submissions, partnership submissions, news articles, and document downloads.
- `AdminCommandTest`: Artisan `assembly:make-admin` command execution and role provisioning.
- `PublicPagesTest`: Full institutional page rendering, verified contact info, academic citations, and staging `noindex` verification.

---

## 8. DirectAdmin Shared Hosting Deployment

Refer to [`DIRECTADMIN_DEPLOYMENT.md`](./DIRECTADMIN_DEPLOYMENT.md) for full, step-by-step instructions on deploying to DirectAdmin shared hosting, database creation, Apache rewrite configuration, Let's Encrypt SSL, and cron jobs.

---

## 9. License & Institutional Copyright

&copy; 2026 Naath Nuer Leadership Global Assembly General Conference. All rights reserved.  
Headquarters: Addis Ababa, Ethiopia.
