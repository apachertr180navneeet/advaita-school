<?php

use App\Http\Controllers\Admin\AcademicProgrammeController as AdminAcademicProgrammeController;
use App\Http\Controllers\Admin\AcademicResultController as AdminAcademicResultController;
use App\Http\Controllers\Admin\AdmissionEnquiryController as AdminAdmissionEnquiryController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CampusVisitController as AdminCampusVisitController;
use App\Http\Controllers\Admin\CareerController as AdminCareerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\FeeStructureController as AdminFeeStructureController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\PageContentController as AdminPageContentController;
use App\Http\Controllers\Admin\PillarController as AdminPillarController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\SeoController as AdminSeoController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;
use App\Http\Controllers\Admin\SliderController as AdminSliderController;
use App\Http\Controllers\Admin\StaffMemberController as AdminStaffMemberController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\WelcomeSectionController as AdminWelcomeSectionController;
use App\Http\Controllers\Admin\WhyChooseController as AdminWhyChooseController;
use App\Http\Controllers\AdmissionEnquiryController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RegistrationController;
use App\Models\Setting;
use App\Models\StaffMember;
use Database\Seeders\CareerPageSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Web Routes - Advaita School of Excellence
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// About Us & Leadership
Route::get('/about-us', [PageController::class, 'aboutUs'])->name('about-us');
Route::get('/vision-mission', [PageController::class, 'visionMission'])->name('vision-mission');
Route::get('/chairmans-desk', [PageController::class, 'chairmansDesk'])->name('chairmans-desk');
Route::get('/principals-desk', [PageController::class, 'principalsDesk'])->name('principals-desk');
Route::get('/our-staff', [PageController::class, 'ourStaff'])->name('our-staff');

// Academics & Results
Route::get('/academics', [PageController::class, 'academics'])->name('academics');
Route::get('/academics/pre-primary', [PageController::class, 'prePrimary'])->name('academics.pre-primary');
Route::get('/pre-primary', fn () => redirect()->route('academics.pre-primary'));
Route::get('/academics/primary', [PageController::class, 'primary'])->name('academics.primary');
Route::get('/primary', fn () => redirect()->route('academics.primary'));
Route::get('/academics/j-j-foundation', [PageController::class, 'secondary'])->name('academics.j-j-foundation');
Route::get('/academics/secondary', fn () => redirect()->route('academics.j-j-foundation', [], 301))->name('academics.secondary');
Route::get('/secondary', fn () => redirect()->route('academics.j-j-foundation', [], 301));
Route::get('/results', [PageController::class, 'results'])->name('results');

// Admissions, Enquiries & Registration
Route::get('/how-to-apply', [PageController::class, 'howToApply'])->name('how-to-apply');
Route::get('/admission-info', [PageController::class, 'admissionInfo'])->name('admission-info');
Route::get('/admission-guidelines', [PageController::class, 'admissionGuidelines'])->name('admission-guidelines');
Route::get('/admission-guidelines/download', [PageController::class, 'downloadAdmissionGuidelinesPdf'])->name('admission-guidelines.download');
Route::get('/admission-guidelines/print', [PageController::class, 'printAdmissionGuidelines'])->name('admission-guidelines.print');
Route::post('/admission-enquiry', [AdmissionEnquiryController::class, 'store'])->name('admission-enquiry.store');
Route::get('/fee-structure', [PageController::class, 'feeStructure'])->name('fee-structure');
Route::get('/online-registration', [RegistrationController::class, 'create'])->name('online-registration');
Route::post('/online-registration', [RegistrationController::class, 'store'])->name('online-registration.store');
Route::get('/online-registration/success/{application_no}', [RegistrationController::class, 'success'])->name('online-registration.success');

// Facilities, Gallery, Blog, Compliance
Route::get('/facilities', [PageController::class, 'facilities'])->name('facilities');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/mandatory-disclosure', [PageController::class, 'mandatoryDisclosure'])->name('mandatory-disclosure');

// Contact & Careers
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/careers', [CareerController::class, 'index'])->name('careers');
Route::post('/careers', [CareerController::class, 'store'])->name('careers.store');

/*
|--------------------------------------------------------------------------
| Admin Portal Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest Admin Auth Routes
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware('auth')->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Online Admission Applications Management
        Route::get('/registrations', [AdminRegistrationController::class, 'index'])->name('registrations.index');
        Route::get('/registrations/{id}', [AdminRegistrationController::class, 'show'])->name('registrations.show');
        Route::patch('/registrations/{id}/status', [AdminRegistrationController::class, 'updateStatus'])->name('registrations.status');
        Route::delete('/registrations/{id}', [AdminRegistrationController::class, 'destroy'])->name('registrations.destroy');

        // Quick Admission Enquiries Management
        Route::get('/admission-enquiries', [AdminAdmissionEnquiryController::class, 'index'])->name('admission-enquiries.index');
        Route::patch('/admission-enquiries/{id}/status', [AdminAdmissionEnquiryController::class, 'updateStatus'])->name('admission-enquiries.status');
        Route::delete('/admission-enquiries/{id}', [AdminAdmissionEnquiryController::class, 'destroy'])->name('admission-enquiries.destroy');

        // Class-wise Fee Structure Management
        Route::patch('/fee-structures/toggle-publish', [AdminFeeStructureController::class, 'togglePublish'])->name('fee-structures.toggle-publish');
        Route::post('/fee-structures/global-settings', [AdminFeeStructureController::class, 'updateGlobalSettings'])->name('fee-structures.global-settings');
        Route::resource('fee-structures', AdminFeeStructureController::class)->except(['show']);

        // Contact Inquiries Management
        Route::get('/inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/inquiries/{id}', [AdminInquiryController::class, 'show'])->name('inquiries.show');
        Route::patch('/inquiries/{id}/status', [AdminInquiryController::class, 'updateStatus'])->name('inquiries.status');
        Route::delete('/inquiries/{id}', [AdminInquiryController::class, 'destroy'])->name('inquiries.destroy');

        // Hero Sliders Management
        Route::patch('/sliders/{id}/toggle-status', [AdminSliderController::class, 'toggleStatus'])->name('sliders.toggle-status');
        Route::resource('sliders', AdminSliderController::class)->except(['show']);

        // About School / Welcome Section Management
        Route::get('/welcome-section', [AdminWelcomeSectionController::class, 'index'])->name('welcome-section.index');
        Route::patch('/welcome-section', [AdminWelcomeSectionController::class, 'update'])->name('welcome-section.update');

        // Three Pillars (What Makes Advaita Special) Management
        Route::get('/pillars/section-header', [AdminPillarController::class, 'editSectionHeader'])->name('pillars.section-header');
        Route::patch('/pillars/section-header', [AdminPillarController::class, 'updateSectionHeader'])->name('pillars.section-header.update');
        Route::patch('/pillars/{id}/toggle-status', [AdminPillarController::class, 'toggleStatus'])->name('pillars.toggle-status');
        Route::resource('pillars', AdminPillarController::class)->except(['show']);

        // All-Pages SEO Management
        Route::get('/seo', [AdminSeoController::class, 'index'])->name('seo.index');
        Route::patch('/seo', [AdminSeoController::class, 'update'])->name('seo.update');

        // School Pages Content Management
        Route::get('/pages-content', [AdminPageContentController::class, 'index'])->name('pages.index');
        Route::get('/pages-content/{section}/edit', [AdminPageContentController::class, 'edit'])->name('pages.edit');
        Route::patch('/pages-content/{section?}', [AdminPageContentController::class, 'update'])->name('pages.update');

        // Careers Applications & Openings Management
        Route::get('/careers', [AdminCareerController::class, 'index'])->name('careers.index');
        Route::get('/careers/{id}/download', [AdminCareerController::class, 'downloadResume'])->name('careers.download');
        Route::patch('/careers/{id}/status', [AdminCareerController::class, 'updateStatus'])->name('careers.status');
        Route::delete('/careers/{id}', [AdminCareerController::class, 'destroy'])->name('careers.destroy');
        Route::post('/careers/openings', [AdminCareerController::class, 'storeOpening'])->name('careers.openings.store');
        Route::put('/careers/openings/{opening}', [AdminCareerController::class, 'updateOpening'])->name('careers.openings.update');
        Route::patch('/careers/openings/{opening}/toggle', [AdminCareerController::class, 'toggleOpening'])->name('careers.openings.toggle');
        Route::delete('/careers/openings/{opening}', [AdminCareerController::class, 'destroyOpening'])->name('careers.openings.destroy');

        // Global Site & Contact Settings Management
        Route::get('/site-settings', [AdminSiteSettingController::class, 'index'])->name('site-settings.index');
        Route::patch('/site-settings', [AdminSiteSettingController::class, 'update'])->name('site-settings.update');

        // Why Choose Advaita Section & Cards Management
        Route::get('/why-choose/section-header', [AdminWhyChooseController::class, 'editSectionHeader'])->name('why-choose.section-header');
        Route::patch('/why-choose/section-header', [AdminWhyChooseController::class, 'updateSectionHeader'])->name('why-choose.section-header.update');
        Route::patch('/why-choose/{whyChooseCard}/toggle-status', [AdminWhyChooseController::class, 'toggleStatus'])->name('why-choose.toggle-status');
        Route::resource('why-choose', AdminWhyChooseController::class)->except(['show'])->parameters(['why-choose' => 'whyChooseCard']);

        // Campus Visit & Admissions CTA Banner Management
        Route::get('/campus-visit', [AdminCampusVisitController::class, 'index'])->name('campus-visit.index');
        Route::patch('/campus-visit', [AdminCampusVisitController::class, 'update'])->name('campus-visit.update');

        // Campus Gallery Management
        Route::get('/gallery/section-header', [AdminGalleryController::class, 'editSectionHeader'])->name('gallery.section-header');
        Route::patch('/gallery/section-header', [AdminGalleryController::class, 'updateSectionHeader'])->name('gallery.section-header.update');
        Route::patch('/gallery/{gallery}/toggle-status', [AdminGalleryController::class, 'toggle'])->name('gallery.toggle-status');
        Route::resource('gallery', AdminGalleryController::class)->except(['show']);

        // Parent Testimonials Management
        Route::get('/testimonials/section-header', [AdminTestimonialController::class, 'editSectionHeader'])->name('testimonials.section-header');
        Route::patch('/testimonials/section-header', [AdminTestimonialController::class, 'updateSectionHeader'])->name('testimonials.section-header.update');
        Route::patch('/testimonials/{testimonial}/toggle-status', [AdminTestimonialController::class, 'toggle'])->name('testimonials.toggle-status');
        Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);

        // Frequently Asked Questions (FAQ) Management
        Route::get('/faqs/section-header', [AdminFaqController::class, 'editSectionHeader'])->name('faqs.section-header');
        Route::patch('/faqs/section-header', [AdminFaqController::class, 'updateSectionHeader'])->name('faqs.section-header.update');
        Route::patch('/faqs/{faq}/toggle-status', [AdminFaqController::class, 'toggle'])->name('faqs.toggle-status');
        Route::resource('faqs', AdminFaqController::class)->except(['show']);

        // Academic Programmes Management
        Route::patch('/academic-programmes/{academicProgramme}/toggle-status', [AdminAcademicProgrammeController::class, 'toggle'])->name('academic-programmes.toggle-status');
        Route::resource('academic-programmes', AdminAcademicProgrammeController::class)->except(['show'])->parameters(['academic-programmes' => 'academicProgramme']);

        // Centralized Results & Achievements Management
        Route::patch('/results/{result}/toggle-status', [AdminAcademicResultController::class, 'toggle'])->name('results.toggle-status');
        Route::resource('results', AdminAcademicResultController::class)->except(['show']);

        // Faculty & Staff Management
        Route::patch('/staff/section-header', [AdminStaffMemberController::class, 'updateSectionHeader'])->name('staff.section-header');
        Route::patch('/staff/{staff}/toggle-status', [AdminStaffMemberController::class, 'toggle'])->name('staff.toggle-status');
        Route::resource('staff', AdminStaffMemberController::class)->except(['show']);

        // Storage Symlink Helper
        Route::get('/storage-link', fn () => redirect()->route('storage.link'));
    });
});

// Standard /login route redirect
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

// Backward Compatibility / Legacy .php URL Redirects
Route::get('/index.php', fn () => redirect()->route('home', [], 301));
Route::get('/about-us.php', fn () => redirect()->route('about-us', [], 301));
Route::get('/vision-mission.php', fn () => redirect()->route('vision-mission', [], 301));
Route::get('/chairmans-desk.php', fn () => redirect()->route('chairmans-desk', [], 301));
Route::get('/principals-desk.php', fn () => redirect()->route('principals-desk', [], 301));
Route::get('/our-staff.php', fn () => redirect()->route('our-staff', [], 301));
Route::get('/academics.php', fn () => redirect()->route('academics', [], 301));
Route::get('/pre-primary.php', fn () => redirect()->route('academics.pre-primary', [], 301));
Route::get('/primary.php', fn () => redirect()->route('academics.primary', [], 301));
Route::get('/secondary.php', fn () => redirect()->route('academics.secondary', [], 301));
Route::get('/results.php', fn () => redirect()->route('results', [], 301));
Route::get('/admission-info.php', fn () => redirect()->route('admission-info', [], 301));
Route::get('/fee-structure.php', fn () => redirect()->route('fee-structure', [], 301));
Route::get('/online-registration.php', fn () => redirect()->route('online-registration', [], 301));
Route::get('/facilities.php', fn () => redirect()->route('facilities', [], 301));
Route::get('/gallery.php', fn () => redirect()->route('gallery', [], 301));
Route::get('/blog.php', fn () => redirect()->route('blog', [], 301));
Route::get('/contact.php', fn () => redirect()->route('contact', [], 301));
Route::get('/mandatory-disclosure.php', fn () => redirect()->route('mandatory-disclosure', [], 301));

// Server helper: Create or repair the public/storage symlink directly from the browser
Route::get('/storage-link', function () {
    $target = storage_path('app/public');
    $link = public_path('storage');

    $messages = [];

    // 1. Ensure target directory exists
    if (! file_exists($target)) {
        File::makeDirectory($target, 0755, true);
        $messages[] = "Created public storage directory at: {$target}";
    }

    // 2. Check if a link, file, or folder already exists
    if (file_exists($link) || is_link($link)) {
        if (is_link($link)) {
            if (PHP_OS_FAMILY === 'Windows') {
                @rmdir($link);
            } else {
                @unlink($link);
            }
            $messages[] = "Removed previous symbolic link at: {$link}";
        } else {
            $messages[] = "Existing storage item found at: {$link}";
        }
    }

    // 3. Run artisan storage:link
    try {
        Artisan::call('storage:link');
        $artisanOutput = trim(Artisan::output());
        if (! empty($artisanOutput)) {
            $messages[] = $artisanOutput;
        }
    } catch (Throwable $e) {
        $messages[] = 'Artisan note: '.$e->getMessage();
    }

    // 4. Fallback manual symlink if artisan didn't create it
    if (! file_exists($link) && ! is_link($link) && function_exists('symlink')) {
        try {
            @symlink($target, $link);
            $messages[] = 'Created symbolic link using native symlink() function.';
        } catch (Throwable $e) {
            $messages[] = 'symlink() note: '.$e->getMessage();
        }
    }

    $isLinked = is_link($link) || file_exists($link);
    $statusClass = $isLinked ? 'success' : 'warning';
    $statusTitle = $isLinked ? 'Success! Storage Link Is Active' : 'Notice: Symlink Not Created';
    $statusDesc = $isLinked
        ? 'Your <code>public/storage</code> directory is now linked to <code>storage/app/public</code>. All uploaded slider images will load correctly.'
        : 'Could not create native symlink (often restricted on shared hosting). Do not worry! Our built-in Laravel storage fallback route is already active and serving all uploaded images.';

    $logItems = implode('', array_map(fn ($m) => '<li>'.htmlspecialchars($m).'</li>', $messages));
    $adminSlidersUrl = route('admin.sliders.index');
    $homeUrl = route('home');

    return response("<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Storage Link Status - Advaita School</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #0A192F; color: #E2E8F0; margin: 0; padding: 40px 20px; display: flex; justify-content: center; align-items: center; min-height: 100vh; box-sizing: border-box; }
        .card { background: #112240; border-radius: 18px; border: 1px solid #233554; padding: 36px 32px; max-width: 620px; width: 100%; box-shadow: 0 20px 50px rgba(0,0,0,0.4); }
        .badge { display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; padding: 6px 14px; border-radius: 999px; margin-bottom: 18px; }
        .badge.success { background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.4); }
        .badge.warning { background: rgba(245, 158, 11, 0.15); color: #FBBF24; border: 1px solid rgba(245, 158, 11, 0.4); }
        h1 { margin: 0 0 10px 0; font-size: 24px; color: #FFFFFF; font-weight: 800; }
        p { color: #94A3B8; font-size: 14.5px; line-height: 1.6; margin: 0 0 20px 0; }
        code { background: #1E293B; color: #F37021; padding: 2px 6px; border-radius: 4px; font-size: 13px; font-family: Consolas, monospace; }
        .info-box { background: #0B1329; border: 1px solid #1E293B; border-radius: 12px; padding: 18px 20px; margin-bottom: 24px; }
        .path-row { font-size: 13px; color: #94A3B8; margin-bottom: 8px; word-break: break-all; }
        .path-row strong { color: #E2E8F0; }
        .path-row code { color: #60A5FA; }
        ul { margin: 8px 0 0 0; padding-left: 20px; color: #CBD5E1; font-size: 13px; }
        li { margin-bottom: 4px; }
        .btn-group { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 26px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 22px; border-radius: 10px; font-size: 14px; font-weight: 600; text-decoration: none; transition: all 0.2s ease; }
        .btn-primary { background: #F37021; color: #FFFFFF; }
        .btn-primary:hover { background: #e05e10; }
        .btn-secondary { background: #1E293B; color: #E2E8F0; border: 1px solid #334155; }
        .btn-secondary:hover { background: #334155; color: #FFFFFF; }
    </style>
</head>
<body>
    <div class='card'>
        <div class='badge {$statusClass}'>● {$statusTitle}</div>
        <h1>Server Storage Link</h1>
        <p>{$statusDesc}</p>
        <div class='info-box'>
            <div class='path-row'><strong>Target Folder:</strong> <code>{$target}</code></div>
            <div class='path-row'><strong>Public Symlink:</strong> <code>{$link}</code></div>
            ".(! empty($messages) ? "<hr style='border: 0; border-top: 1px solid #1E293B; margin: 14px 0;'><div class='path-row'><strong>Execution Logs:</strong></div><ul>{$logItems}</ul>" : '')."
        </div>
        <div class='btn-group'>
            <a href='{$adminSlidersUrl}' class='btn btn-primary'>&larr; View Admin Sliders</a>
            <a href='{$homeUrl}' class='btn btn-secondary' target='_blank'>Open Homepage &rarr;</a>
        </div>
    </div>
</body>
</html>");
})->name('storage.link');

// Server route: Run database migrations via browser
Route::get('/run-migrations', function () {
    $exitCode = null;
    $artisanOutput = '';
    $errorMessage = null;

    try {
        $exitCode = Artisan::call('migrate', ['--force' => true]);
        $artisanOutput = trim(Artisan::output());
    } catch (Throwable $e) {
        $errorMessage = $e->getMessage();
    }

    $isSuccess = ($exitCode === 0 && ! $errorMessage);
    $statusClass = $isSuccess ? 'success' : 'error';
    $statusTitle = $isSuccess ? 'Success! Database Migrated' : 'Error: Migration Failed';
    $statusDesc = $isSuccess
        ? 'All pending database migrations have been successfully executed.'
        : 'An error occurred while executing database migrations.';

    $adminUrl = route('admin.dashboard');
    $homeUrl = route('home');
    $retryUrl = url('/run-migrations');

    $logOutput = htmlspecialchars($artisanOutput ?: ($errorMessage ?: 'Nothing to migrate. Database is already up to date.'));

    return response("<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Database Migrations - Advaita School</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #0A192F; color: #E2E8F0; margin: 0; padding: 40px 20px; display: flex; justify-content: center; align-items: center; min-height: 100vh; box-sizing: border-box; }
        .card { background: #112240; border-radius: 18px; border: 1px solid #233554; padding: 36px 32px; max-width: 680px; width: 100%; box-shadow: 0 20px 50px rgba(0,0,0,0.4); }
        .badge { display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; padding: 6px 14px; border-radius: 999px; margin-bottom: 18px; }
        .badge.success { background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.4); }
        .badge.error { background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.4); }
        h1 { margin: 0 0 10px 0; font-size: 24px; color: #FFFFFF; font-weight: 800; }
        p { color: #94A3B8; font-size: 14.5px; line-height: 1.6; margin: 0 0 20px 0; }
        code, pre { font-family: Consolas, 'Fira Code', monospace; }
        .log-box { background: #0B1329; border: 1px solid #1E293B; border-radius: 12px; padding: 18px 20px; margin-bottom: 24px; max-height: 320px; overflow-y: auto; }
        .log-title { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748B; margin-bottom: 10px; }
        pre { margin: 0; color: #38BDF8; font-size: 13px; line-height: 1.5; white-space: pre-wrap; word-break: break-all; }
        .btn-group { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 26px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 22px; border-radius: 10px; font-size: 14px; font-weight: 600; text-decoration: none; transition: all 0.2s ease; }
        .btn-primary { background: #F37021; color: #FFFFFF; }
        .btn-primary:hover { background: #e05e10; }
        .btn-secondary { background: #1E293B; color: #E2E8F0; border: 1px solid #334155; }
        .btn-secondary:hover { background: #334155; color: #FFFFFF; }
    </style>
</head>
<body>
    <div class='card'>
        <div class='badge {$statusClass}'>● {$statusTitle}</div>
        <h1>Database Migration Runner</h1>
        <p>{$statusDesc}</p>
        <div class='log-box'>
            <div class='log-title'>Artisan Execution Output</div>
            <pre>{$logOutput}</pre>
        </div>
        <div class='btn-group'>
            <a href='{$adminUrl}' class='btn btn-primary'>&larr; Admin Dashboard</a>
            <a href='{$homeUrl}' class='btn btn-secondary' target='_blank'>Open Homepage &rarr;</a>
            <a href='{$retryUrl}' class='btn btn-secondary'>Run Again</a>
        </div>
    </div>
</body>
</html>");
})->name('migrations.run');

Route::get('/migrate', fn () => redirect()->route('migrations.run'));
Route::get('/run-migration', fn () => redirect()->route('migrations.run'));

// Server route: Run CareerPageSeeder via browser
Route::get('/run-careers-seeder', function () {
    $exitCode = null;
    $artisanOutput = '';
    $errorMessage = null;

    try {
        $exitCode = Artisan::call('db:seed', [
            '--class' => CareerPageSeeder::class,
            '--force' => true,
        ]);
        $artisanOutput = trim(Artisan::output());
    } catch (Throwable $e) {
        $errorMessage = $e->getMessage();
    }

    $isSuccess = $errorMessage === null && $exitCode === 0;
    $statusClass = $isSuccess ? 'success' : 'error';
    $statusTitle = $isSuccess ? 'Careers Seeder Completed Successfully' : 'Careers Seeder Failed';
    $statusDesc = $isSuccess
        ? 'Default Careers page content, SEO metadata, and sample job openings have been seeded into the database.'
        : 'An error occurred while running CareerPageSeeder: '.e((string) $errorMessage);

    $logOutput = e($artisanOutput ?: ($errorMessage ?: 'No output returned.'));
    $careersUrl = route('careers');
    $adminCareersUrl = route('admin.careers.index');
    $adminEditUrl = route('admin.pages.edit', 'careers');

    return response("<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Careers Page Seeder - Advaita School</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #0A192F; color: #E2E8F0; margin: 0; padding: 40px 20px; display: flex; justify-content: center; align-items: center; min-height: 100vh; box-sizing: border-box; }
        .card { background: #112240; border-radius: 18px; border: 1px solid #233554; padding: 36px 32px; max-width: 680px; width: 100%; box-shadow: 0 20px 50px rgba(0,0,0,0.4); }
        .badge { display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; padding: 6px 14px; border-radius: 999px; margin-bottom: 18px; }
        .badge.success { background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.4); }
        .badge.error { background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.4); }
        h1 { margin: 0 0 10px 0; font-size: 24px; color: #FFFFFF; font-weight: 800; }
        p { color: #94A3B8; font-size: 14.5px; line-height: 1.6; margin: 0 0 20px 0; }
        .log-box { background: #0B1329; border: 1px solid #1E293B; border-radius: 12px; padding: 18px 20px; margin-bottom: 24px; }
        pre { margin: 0; color: #38BDF8; font-size: 13px; line-height: 1.5; white-space: pre-wrap; word-break: break-all; }
        .btn-group { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 20px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 20px; border-radius: 10px; font-size: 14px; font-weight: 600; text-decoration: none; }
        .btn-primary { background: #F37021; color: #FFFFFF; }
        .btn-secondary { background: #1E293B; color: #E2E8F0; border: 1px solid #334155; }
    </style>
</head>
<body>
    <div class='card'>
        <div class='badge {$statusClass}'>● {$statusTitle}</div>
        <h1>Careers Page Content Seeder</h1>
        <p>{$statusDesc}</p>
        <div class='log-box'><pre>{$logOutput}</pre></div>
        <div class='btn-group'>
            <a href='{$careersUrl}' class='btn btn-primary' target='_blank'>View Careers Page &rarr;</a>
            <a href='{$adminEditUrl}' class='btn btn-secondary'>Edit Careers Content</a>
            <a href='{$adminCareersUrl}' class='btn btn-secondary'>Manage Job Openings</a>
        </div>
    </div>
</body>
</html>");
})->name('careers.seed');

// Server route: Run StaffMemberSeeder via browser
Route::get('/run-staff-seeder', function () {
    $exitCode = null;
    $artisanOutput = '';
    $errorMessage = null;
    $filesCopied = 0;

    // Optional: Auto-copy from 'Teachers Details' if present on server and destination is missing photos
    $teachersDetailsDir = base_path('Teachers Details');
    $publicStaffDir = public_path('assets/images/staff');
    if (! file_exists($publicStaffDir)) {
        @mkdir($publicStaffDir, 0755, true);
    }

    if (is_dir($teachersDetailsDir)) {
        $map = [
            'Mr. Amit Thakare Accountant BSC Agri.jpg' => 'amit-thakare.jpg',
            'Mr. Amol Palekar TGT B.sc B.Ed.jpg' => 'amol-palekar.jpg',
            'Mr. Anand Rampurkar PRO B.sc CS.jpg' => 'anand-rampurkar.jpg',
            'Mr. Bhimrao Wakale TGT M.A B.Ed.jpg' => 'bhimrao-wakale.jpg',
            'Mr. Deependra Singh TGT M.sc B.Ed.jpg' => 'deependra-singh.jpg',
            'Mr. Krushna Mane PRT M.sc.jpg' => 'krushna-mane.jpg',
            'Mr. Shivdas Shinde TGT M.Phil B.Ed.jpg' => 'shivdas-shinde.jpg',
            'Mr. Shrikant Jogdand M.A M.Lib.jpg' => 'shrikant-jogdand.jpg',
            'Mr. Siddharth Nagthankar TGT M.fa Painting B.Ed.png' => 'siddharth-nagthankar.png',
            'Mr. Sumit Rodge TGT M.sc B.Ed.png' => 'sumit-rodge.png',
            'Ms Radhika Deshmukh NTT B.A B.Ed.jpg' => 'radhika-deshmukh.jpg',
            'Ms. Anjali Iyer TGT M.A B.Ed.jpg' => 'anjali-iyer.jpg',
            'Ms. Ivy Brown Principal M.A M.Ed.jpeg' => 'ivy-brown.jpeg',
            'Ms. Jagruti Pingalkar Wealness Teacher M.A B.Ed.jpg' => 'jagruti-pingalkar.jpg',
            'Ms. Pooja Gondal PRT BA.jpg' => 'pooja-gondal.jpg',
            'Ms. Priyanka Raut PRT M.A.jpg' => 'priyanka-raut.jpg',
            'Ms. Sarita Swami NTT B.sc Ecce.jpg' => 'sarita-swami.jpg',
            'Ms. Sayali Aade PRT B.Fa ATD Ecce.jpg' => 'sayali-aade.jpg',
            'Ms. Shally Agrawal PRT B.A B.Ed.jpg' => 'shally-agrawal.jpg',
            'Ms. Snehal Chavan NTT B.sc Ecce.png' => 'snehal-chavan.png',
            'Ms. Suraj Jogdand PRT B.Tech.jpg' => 'suraj-jogdand.jpg',
            'Ms. Urmila Durugkar Wealness Teacher M.A B.Ed.jpg' => 'urmila-durugkar.jpg',
            'Ms. Urmila Nitnaware TGT M.A B.Ed.jpg' => 'urmila-nitnaware.jpg',
            'Ms. Vaishali Maske TGT Mcm.jpg' => 'vaishali-maske.jpg',
            'Ms. Vidya Kale NTT B.Sc.jpg' => 'vidya-kale.jpg',
            'Mr. Avinash Hanchate Accountant B.Com.jpeg' => 'avinash-hanchate.jpeg',
            'Mr. Dinesh Halge TGT B.Sc B.D.S..png' => 'dinesh-halge.png',
            'Mr. Rajukumar Prajapati PRT B.E B.Ed.jpeg' => 'rajukumar-prajapati.jpeg',
            'Ms. Kemelia Sarkar PRT M.Sc.jpeg' => 'kemelia-sarkar.jpeg',
            'Ms. Priya Pande M.Com.png' => 'priya-pande.png',
            'Ms. Sarika Harale PRT MCA.png' => 'sarika-harale.png',
            'Ms. Vandana Palkar NTT  M.Com Ecce.png' => 'vandana-palkar.png',
        ];

        foreach ($map as $orig => $slug) {
            $src = $teachersDetailsDir.'/'.$orig;
            $dest = $publicStaffDir.'/'.$slug;
            $destOrig = $publicStaffDir.'/'.$orig;
            if (file_exists($src)) {
                if (! file_exists($dest)) {
                    @copy($src, $dest);
                    $filesCopied++;
                }
                if (! file_exists($destOrig)) {
                    @copy($src, $destOrig);
                }
            }
        }
    }

    try {
        $exitCode = Artisan::call('db:seed', [
            '--class' => 'Database\\Seeders\\StaffMemberSeeder',
            '--force' => true,
        ]);
        $artisanOutput = trim(Artisan::output());
        @Artisan::call('view:clear');
    } catch (Throwable $e) {
        $errorMessage = $e->getMessage();
    }

    $staffCount = StaffMember::count();
    $isSuccess = ($exitCode === 0 && ! $errorMessage);
    $statusClass = $isSuccess ? 'success' : 'error';
    $statusTitle = $isSuccess ? 'Success! Staff Members Seeded' : 'Error: Seeding Failed';
    $statusDesc = $isSuccess
        ? "StaffMemberSeeder executed successfully. Current total faculty in database: <strong>{$staffCount}</strong> members.".($filesCopied > 0 ? " (Also copied {$filesCopied} image assets)." : '')
        : 'An error occurred while executing StaffMemberSeeder on the database.';

    $staffPageUrl = route('our-staff');
    $adminStaffUrl = route('admin.staff.index');
    $retryUrl = url('/run-staff-seeder');

    $logOutput = htmlspecialchars($artisanOutput ?: ($errorMessage ?: 'Seeder completed with no output.'));

    return response("<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Staff Seeder Runner - Advaita School</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #0A192F; color: #E2E8F0; margin: 0; padding: 40px 20px; display: flex; justify-content: center; align-items: center; min-height: 100vh; box-sizing: border-box; }
        .card { background: #112240; border-radius: 18px; border: 1px solid #233554; padding: 36px 32px; max-width: 680px; width: 100%; box-shadow: 0 20px 50px rgba(0,0,0,0.4); }
        .badge { display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; padding: 6px 14px; border-radius: 999px; margin-bottom: 18px; }
        .badge.success { background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.4); }
        .badge.error { background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.4); }
        h1 { margin: 0 0 10px 0; font-size: 24px; color: #FFFFFF; font-weight: 800; }
        p { color: #94A3B8; font-size: 14.5px; line-height: 1.6; margin: 0 0 20px 0; }
        code, pre { font-family: Consolas, 'Fira Code', monospace; }
        .log-box { background: #0B1329; border: 1px solid #1E293B; border-radius: 12px; padding: 18px 20px; margin-bottom: 24px; max-height: 320px; overflow-y: auto; }
        .log-title { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748B; margin-bottom: 10px; }
        pre { margin: 0; color: #38BDF8; font-size: 13px; line-height: 1.5; white-space: pre-wrap; word-break: break-all; }
        .btn-group { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 26px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 22px; border-radius: 10px; font-size: 14px; font-weight: 600; text-decoration: none; transition: all 0.2s ease; }
        .btn-primary { background: #F37021; color: #FFFFFF; }
        .btn-primary:hover { background: #e05e10; }
        .btn-secondary { background: #1E293B; color: #E2E8F0; border: 1px solid #334155; }
        .btn-secondary:hover { background: #334155; color: #FFFFFF; }
    </style>
</head>
<body>
    <div class='card'>
        <div class='badge {$statusClass}'>● {$statusTitle}</div>
        <h1>Staff Database Seeder</h1>
        <p>{$statusDesc}</p>
        <div class='log-box'>
            <div class='log-title'>Artisan Seeder Output</div>
            <pre>{$logOutput}</pre>
        </div>
        <div class='btn-group'>
            <a href='{$staffPageUrl}' class='btn btn-primary' target='_blank'>View Our Staff Page &rarr;</a>
            <a href='{$adminStaffUrl}' class='btn btn-secondary'>Admin Staff Panel</a>
            <a href='{$retryUrl}' class='btn btn-secondary'>Run Again</a>
        </div>
    </div>
</body>
</html>");
})->name('seeder.staff');

Route::get('/seed-staff', fn () => redirect()->route('seeder.staff'));
Route::get('/run-seeder/staff', fn () => redirect()->route('seeder.staff'));
Route::get('/staff-seeder', fn () => redirect()->route('seeder.staff'));

// Server Seeder Runners for FAQ, Pillar, and WhyChooseCard
$runNamedSeeders = static function (array $seederClasses, string $heading, string $adminUrl) {
    $outputs = [];
    $errorMessage = null;
    $exitCode = 0;

    try {
        foreach ($seederClasses as $seederClass) {
            $code = Artisan::call('db:seed', [
                '--class' => $seederClass,
                '--force' => true,
            ]);
            if ($code !== 0) {
                $exitCode = $code;
            }
            $out = trim(Artisan::output());
            $outputs[] = $seederClass.': '.($out !== '' ? $out : 'Completed');
        }
        @Artisan::call('view:clear');
    } catch (Throwable $e) {
        $errorMessage = $e->getMessage();
        $exitCode = 1;
    }

    $isSuccess = ($exitCode === 0 && ! $errorMessage);
    $statusClass = $isSuccess ? 'success' : 'error';
    $statusTitle = $isSuccess ? "Success! {$heading} Executed" : "Error: {$heading} Failed";
    $logOutput = htmlspecialchars(implode("\n", $outputs).($errorMessage ? "\nError: ".$errorMessage : ''));
    $homeUrl = route('home');

    return response("<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>{$heading} - Advaita School</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #0A192F; color: #E2E8F0; margin: 0; padding: 40px 20px; display: flex; justify-content: center; align-items: center; min-height: 100vh; box-sizing: border-box; }
        .card { background: #112240; border-radius: 18px; border: 1px solid #233554; padding: 36px 32px; max-width: 680px; width: 100%; box-shadow: 0 20px 50px rgba(0,0,0,0.4); }
        .badge { display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; padding: 6px 14px; border-radius: 999px; margin-bottom: 18px; }
        .badge.success { background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.4); }
        .badge.error { background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.4); }
        h1 { margin: 0 0 10px 0; font-size: 24px; color: #FFFFFF; font-weight: 800; }
        .log-box { background: #0B1329; border: 1px solid #1E293B; border-radius: 12px; padding: 18px 20px; margin: 18px 0 24px; }
        pre { margin: 0; color: #38BDF8; font-size: 13px; line-height: 1.5; white-space: pre-wrap; word-break: break-word; }
        .btn-group { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn { display: inline-flex; align-items: center; padding: 11px 22px; border-radius: 10px; font-size: 14px; font-weight: 600; text-decoration: none; }
        .btn-primary { background: #F37021; color: #FFFFFF; }
        .btn-secondary { background: #1E293B; color: #E2E8F0; border: 1px solid #334155; }
    </style>
</head>
<body>
    <div class='card'>
        <div class='badge {$statusClass}'>● {$statusTitle}</div>
        <h1>{$heading}</h1>
        <div class='log-box'><pre>{$logOutput}</pre></div>
        <div class='btn-group'>
            <a href='{$homeUrl}' class='btn btn-primary'>View Homepage &rarr;</a>
            <a href='{$adminUrl}' class='btn btn-secondary'>Open Admin Panel</a>
        </div>
    </div>
</body>
</html>");
};

Route::get('/seeder/faq', fn () => $runNamedSeeders(['Database\\Seeders\\FaqSeeder'], 'FAQ Seeder', route('admin.faqs.index')))->name('seeder.faq');
Route::get('/faq-seeder', fn () => redirect()->route('seeder.faq'));
Route::get('/seed-faq', fn () => redirect()->route('seeder.faq'));
Route::get('/run-seeder/faq', fn () => redirect()->route('seeder.faq'));

Route::get('/seeder/pillar', fn () => $runNamedSeeders(['Database\\Seeders\\PillarSeeder'], 'Pillar Seeder', route('admin.pillars.index')))->name('seeder.pillar');
Route::get('/pillar-seeder', fn () => redirect()->route('seeder.pillar'));
Route::get('/seed-pillar', fn () => redirect()->route('seeder.pillar'));
Route::get('/run-seeder/pillar', fn () => redirect()->route('seeder.pillar'));

Route::get('/seeder/why-choose', fn () => $runNamedSeeders(['Database\\Seeders\\WhyChooseCardSeeder'], 'Why Choose Seeder', route('admin.why-choose.index')))->name('seeder.why-choose');
Route::get('/why-choose-seeder', fn () => redirect()->route('seeder.why-choose'));
Route::get('/seed-why-choose', fn () => redirect()->route('seeder.why-choose'));
Route::get('/run-seeder/why-choose', fn () => redirect()->route('seeder.why-choose'));

Route::get('/seeder/home', fn () => $runNamedSeeders([
    'Database\\Seeders\\FaqSeeder',
    'Database\\Seeders\\PillarSeeder',
    'Database\\Seeders\\WhyChooseCardSeeder',
], 'Homepage Seeders (FAQ, Pillar, Why Choose)', route('admin.dashboard')))->name('seeder.home');
Route::get('/run-home-seeders', fn () => redirect()->route('seeder.home'));

Route::get('/seeder/updates', function () use ($runNamedSeeders) {
    try {
        Artisan::call('migrate', ['--force' => true]);
    } catch (Throwable $e) {
        // Continue to seeder runner which reports errors if DB is unavailable
    }

    return $runNamedSeeders([
        'Database\\Seeders\\SiteUpdatesSeeder',
        'Database\\Seeders\\StaffMemberSeeder',
        'Database\\Seeders\\PillarSeeder',
    ], 'Site Updates & Sync Seeder', route('admin.dashboard'));
})->name('seeder.updates');
Route::get('/update-seeder', fn () => redirect()->route('seeder.updates'));
Route::get('/updates-seeder', fn () => redirect()->route('seeder.updates'));
Route::get('/run-seeder/updates', fn () => redirect()->route('seeder.updates'));

// Server fallback: Serve public storage files when symlink is missing, broken, or unsupported
Route::get('/storage/{path}', function (string $path) {
    if (str_contains($path, '..') || str_contains($path, '\\')) {
        abort(404);
    }

    $disk = Storage::disk('public');
    if (! $disk->exists($path)) {
        abort(404);
    }

    $filePath = $disk->path($path);
    $mimeType = @mime_content_type($filePath) ?: 'application/octet-stream';

    return response()->file($filePath, [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->where('path', '.*')->name('storage.file');

// Legacy /projectphp folder redirects
Route::get('/projectphp', fn () => redirect()->route('home', [], 301));
Route::get('/projectphp/{page}', function (string $page) {
    $slug = preg_replace('/\.php$/', '', $page);
    if ($slug === 'index' || $slug === 'home' || empty($slug)) {
        return redirect()->route('home', [], 301);
    }
    if (Route::has($slug)) {
        return redirect()->route($slug, [], 301);
    }

    return redirect()->route('home', [], 301);
});

// Dynamic fallback route to resolve admin-customized page URLs from SEO Management
Route::fallback(function () {
    $requestedPath = '/'.trim(request()->path(), '/');
    if ($requestedPath === '/') {
        abort(404);
    }

    $handlers = [
        'about_us' => [PageController::class, 'aboutUs'],
        'vision_mission' => [PageController::class, 'visionMission'],
        'chairmans_desk' => [PageController::class, 'chairmansDesk'],
        'principals_desk' => [PageController::class, 'principalsDesk'],
        'our_staff' => [PageController::class, 'ourStaff'],
        'academics' => [PageController::class, 'academics'],
        'pre_primary' => [PageController::class, 'prePrimary'],
        'primary' => [PageController::class, 'primary'],
        'secondary' => [PageController::class, 'secondary'],
        'results' => [PageController::class, 'results'],
        'fee_structure' => [PageController::class, 'feeStructure'],
        'admission_info' => [PageController::class, 'admissionInfo'],
        'admission_guidelines' => [PageController::class, 'admissionGuidelines'],
        'online_registration' => [RegistrationController::class, 'create'],
        'facilities' => [PageController::class, 'facilities'],
        'gallery' => [PageController::class, 'gallery'],
        'blog' => [PageController::class, 'blog'],
        'contact' => [ContactController::class, 'index'],
        'mandatory_disclosure' => [PageController::class, 'mandatoryDisclosure'],
        'careers' => [CareerController::class, 'index'],
    ];

    try {
        $customUrls = Setting::where('key', 'like', 'seo_%_url')
            ->whereNotNull('value')
            ->get(['key', 'value']);

        foreach ($customUrls as $setting) {
            if (strtolower(trim((string) $setting->value)) === strtolower($requestedPath)) {
                $pageKey = preg_replace('/^seo_(.*)_url$/', '$1', (string) $setting->key);
                if (isset($handlers[$pageKey])) {
                    [$controller, $method] = $handlers[$pageKey];

                    return app()->call([app($controller), $method]);
                }
            }
        }
    } catch (Throwable) {
        // Fall through to 404 if DB is unavailable
    }

    abort(404);
});
