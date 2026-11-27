<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookOrderManagementController;
use App\Http\Controllers\Admin\ConferenceManagementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentManagementController;
use App\Http\Controllers\Admin\InquiryManagementController;
use App\Http\Controllers\Admin\LeadershipManagementController;
use App\Http\Controllers\Admin\MembershipManagementController;
use App\Http\Controllers\Admin\NewsManagementController;
use App\Http\Controllers\Admin\PageManagementController;
use App\Http\Controllers\Admin\ProgrammeManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\BookOrderController;
use App\Http\Controllers\ConferenceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Institutional Routes
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Institutional Pages
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/history-heritage', [PageController::class, 'historyHeritage'])->name('history-heritage');
Route::get('/governance', [PageController::class, 'governance'])->name('governance');
Route::get('/leadership', [PageController::class, 'leadership'])->name('leadership');
Route::get('/books', [PageController::class, 'books'])->name('books');
Route::get('/library', [PageController::class, 'books'])->name('library'); // Alias for direct access
Route::get('/books/{slug}', [PageController::class, 'bookDetail'])->name('books.detail');
Route::post('/books/order', [BookOrderController::class, 'store'])
    ->middleware(['throttle:10,1'])
    ->name('books.order.submit');
Route::get('/books/order-confirmation/{reference}', [BookOrderController::class, 'confirmation'])->name('books.confirmation');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');

// General Conference
Route::get('/conference', [ConferenceController::class, 'index'])->name('conference');
Route::get('/conference/register', [ConferenceController::class, 'showRegistrationForm'])->name('conference.register');
Route::post('/conference/register', [ConferenceController::class, 'registerDelegate'])
    ->middleware(['spam.protect', 'throttle:10,1'])
    ->name('conference.register.submit');
Route::get('/conference/confirmation', [ConferenceController::class, 'confirmation'])->name('conference.confirmation');

// Membership
Route::get('/membership', [MembershipController::class, 'index'])->name('membership');
Route::get('/membership/apply', [MembershipController::class, 'showApplicationForm'])->name('membership.apply');
Route::post('/membership/apply', [MembershipController::class, 'apply'])
    ->middleware(['spam.protect', 'throttle:10,1'])
    ->name('membership.apply.submit');
Route::get('/membership/confirmation', [MembershipController::class, 'confirmation'])->name('membership.confirmation');

// Programmes and Initiatives
Route::get('/programmes', [PageController::class, 'programmes'])->name('programmes');
Route::get('/programmes/{slug}', [PageController::class, 'programmeDetail'])->name('programmes.detail');
Route::get('/women-youth', [PageController::class, 'womenYouth'])->name('women-youth');
Route::get('/partnerships', [PageController::class, 'partnerships'])->name('partnerships');

// News & Communiqués
Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

// Official Document Library
Route::get('/documents', [DocumentController::class, 'index'])->name('documents');
Route::get('/documents/download/{slug}', [DocumentController::class, 'download'])->name('documents.download');

// Contact & Institutional Inquiries
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact/inquiry', [ContactController::class, 'submitInquiry'])
    ->middleware(['spam.protect', 'throttle:6,1'])
    ->name('contact.inquiry.submit');
Route::post('/contact/partnership', [ContactController::class, 'submitPartnership'])
    ->middleware(['spam.protect', 'throttle:6,1'])
    ->name('contact.partnership.submit');

// SEO & Search Engine Control
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');


/*
|--------------------------------------------------------------------------
| Administration System Routes
|--------------------------------------------------------------------------
*/

// Admin Authentication (Public form & action)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Authenticated Admin Area
    Route::middleware(['admin.auth'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Conferences Management
        Route::prefix('conferences')->name('conferences.')->group(function () {
            Route::get('/', [ConferenceManagementController::class, 'index'])->name('index');
            Route::get('/create', [ConferenceManagementController::class, 'create'])->name('create');
            Route::post('/', [ConferenceManagementController::class, 'store'])->name('store');
            Route::get('/{conference}/edit', [ConferenceManagementController::class, 'edit'])->name('edit');
            Route::put('/{conference}', [ConferenceManagementController::class, 'update'])->name('update');
            Route::delete('/{conference}', [ConferenceManagementController::class, 'destroy'])->name('destroy');
            Route::get('/delegates/all', [ConferenceManagementController::class, 'delegates'])->name('delegates');
            Route::get('/{conference}/delegates', [ConferenceManagementController::class, 'delegates'])->name('delegates.conference');
            Route::patch('/delegates/{delegate}/status', [ConferenceManagementController::class, 'updateDelegateStatus'])->name('delegates.status');
            Route::get('/delegates/export/csv', [ConferenceManagementController::class, 'exportDelegatesCsv'])->name('delegates.export');
        });

        // Membership Management (Role-protected: Finance Department STRICTLY restricted)
        Route::prefix('membership')->name('membership.')->group(function () {
            Route::get('/', [MembershipManagementController::class, 'index'])->name('index');
            Route::get('/members/directory', [MembershipManagementController::class, 'membersList'])->name('members');
            Route::get('/export/csv', [MembershipManagementController::class, 'exportCsv'])->name('export');
            Route::get('/{application}', [MembershipManagementController::class, 'show'])->name('show');
            Route::patch('/{application}/status', [MembershipManagementController::class, 'updateStatus'])->name('status');
        });

        // Leadership Profiles Management
        Route::resource('leadership', LeadershipManagementController::class)->except(['show']);

        // Book Orders Management (Review, Verify Proof & Update Status)
        Route::prefix('book-orders')->name('books.orders.')->group(function () {
            Route::get('/', [BookOrderManagementController::class, 'index'])->name('index');
            Route::get('/{order}', [BookOrderManagementController::class, 'show'])->name('show');
            Route::patch('/{order}/status', [BookOrderManagementController::class, 'updateStatus'])->name('status');
            Route::delete('/{order}', [BookOrderManagementController::class, 'destroy'])->name('destroy');
        });

        // Institutional Pages Management
        Route::prefix('pages')->name('pages.')->group(function () {
            Route::get('/', [PageManagementController::class, 'index'])->name('index');
            Route::get('/{page}/edit', [PageManagementController::class, 'edit'])->name('edit');
            Route::put('/{page}', [PageManagementController::class, 'update'])->name('update');
        });

        // Programmes & Initiatives
        Route::resource('programmes', ProgrammeManagementController::class)->except(['show']);

        // News & Communiqués
        Route::resource('news', NewsManagementController::class)->except(['show']);

        // Document Management
        Route::prefix('documents')->name('documents.')->group(function () {
            Route::get('/', [DocumentManagementController::class, 'index'])->name('index');
            Route::get('/create', [DocumentManagementController::class, 'create'])->name('create');
            Route::post('/', [DocumentManagementController::class, 'store'])->name('store');
            Route::delete('/{document}', [DocumentManagementController::class, 'destroy'])->name('destroy');
        });

        // Inquiries Management
        Route::prefix('inquiries')->name('inquiries.')->group(function () {
            Route::get('/contact', [InquiryManagementController::class, 'contactInquiries'])->name('contact');
            Route::get('/contact/{inquiry}', [InquiryManagementController::class, 'showContact'])->name('contact.show');
            Route::patch('/contact/{inquiry}', [InquiryManagementController::class, 'updateContact'])->name('contact.update');
            Route::get('/partnerships', [InquiryManagementController::class, 'partnershipInquiries'])->name('partnerships');
            Route::get('/partnerships/{inquiry}', [InquiryManagementController::class, 'showPartnership'])->name('partnerships.show');
            Route::patch('/partnerships/{inquiry}', [InquiryManagementController::class, 'updatePartnership'])->name('partnerships.update');
        });

        // Global Website Settings (Super Admin only)
        Route::middleware(['role:super_admin'])->prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [WebsiteSettingController::class, 'index'])->name('index');
            Route::post('/', [WebsiteSettingController::class, 'update'])->name('update');
            Route::post('/clear-cache', [WebsiteSettingController::class, 'clearCache'])->name('clear-cache');
        });

        // User Accounts & Roles (Super Admin only)
        Route::middleware(['role:super_admin'])->resource('users', UserManagementController::class)->except(['show']);

        // Activity Logs (Super Admin & General Secretary)
        Route::middleware(['role:super_admin,general_secretary'])->get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    });
});
