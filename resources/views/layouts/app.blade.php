<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Advaita School of Excellence - Sanmati Sevabhavi Sanstha')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ file_exists(public_path('favicon.ico')) ? filemtime(public_path('favicon.ico')) : '1.0' }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ file_exists(public_path('favicon.ico')) ? filemtime(public_path('favicon.ico')) : '1.0' }}">

    <!-- Meta Description & Keywords -->
    <meta name="description" content="@yield('meta_description', 'Advaita School of Excellence, Parbhani - CBSE Affiliated English Medium School (No. 1130920). Nurturing young minds through holistic education, modern STEAM labs, and values-based learning.')">
    <meta name="keywords" content="@yield('meta_keywords', 'Advaita School of Excellence, CBSE School Parbhani, Best School in Parbhani, CBSE Affiliated School 1130920, Robotics Lab School, English Medium School Parbhani')">
    <meta name="author" content="Advaita School of Excellence">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Advaita School of Excellence, Parbhani · CBSE Affiliated (No. 1130920)')">
    <meta property="og:description" content="@yield('meta_description', 'Advaita School of Excellence, Parbhani - CBSE Affiliated English Medium School (No. 1130920).')">
    <meta property="og:image" content="{{ asset('assets/images/logo.png') }}">

    <!-- Twitter Card -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'Advaita School of Excellence, Parbhani · CBSE Affiliated (No. 1130920)')">
    <meta property="twitter:description" content="@yield('meta_description', 'Advaita School of Excellence, Parbhani - CBSE Affiliated English Medium School (No. 1130920).')">
    <meta property="twitter:image" content="{{ asset('assets/images/logo.png') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Fraunces:opsz,wght,SOFT@9..144,400;9..144,600;9..144,700,50&family=Manrope:wght@400;500;600;700;800&family=Montserrat:wght@700;800;900&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    
    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Core Stylesheets -->
    <link rel="stylesheet" href="{{ asset('assets/css/header.css') }}?v={{ file_exists(public_path('assets/css/header.css')) ? filemtime(public_path('assets/css/header.css')) : '1.0' }}">
    <link rel="stylesheet" href="{{ asset('assets/css/slider.css') }}?v={{ file_exists(public_path('assets/css/slider.css')) ? filemtime(public_path('assets/css/slider.css')) : '1.0' }}">
    <link rel="stylesheet" href="{{ asset('assets/css/homepage.css') }}?v={{ file_exists(public_path('assets/css/homepage.css')) ? filemtime(public_path('assets/css/homepage.css')) : '1.0' }}">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}?v={{ file_exists(public_path('assets/css/inner-pages.css')) ? filemtime(public_path('assets/css/inner-pages.css')) : '1.0' }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admissions.css') }}?v={{ file_exists(public_path('assets/css/admissions.css')) ? filemtime(public_path('assets/css/admissions.css')) : '1.0' }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ file_exists(public_path('assets/css/style.css')) ? filemtime(public_path('assets/css/style.css')) : '1.0' }}">
    <link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}?v={{ file_exists(public_path('assets/css/footer.css')) ? filemtime(public_path('assets/css/footer.css')) : '1.0' }}">
@yield('styles')
</head>
<body>
    <!-- =========================================================================
         WEBSITE PRELOADER (Circular Swan Emblem with Progress Ring)
         ========================================================================= -->
    <div id="advSitePreloader" class="adv-preloader-wrap" aria-hidden="true">
        <div class="adv-preloader-box">
            <div class="adv-preloader-emblem-wrap">
                <div class="adv-preloader-aura"></div>
                <div class="adv-preloader-spinner-ring"></div>
                <div class="adv-preloader-logo-circle">
                    <img src="{{ asset('assets/images/loader-logo.png') }}?v={{ file_exists(public_path('assets/images/loader-logo.png')) ? filemtime(public_path('assets/images/loader-logo.png')) : '1.0' }}" alt="Advaita School of Excellence Loading..." class="adv-preloader-img" loading="eager">
                </div>
            </div>
            <!-- <div class="adv-preloader-brand">
                <span class="adv-preloader-title">ADVAITA</span>
                <span class="adv-preloader-subtitle">SCHOOL OF EXCELLENCE</span>
            </div>
            <div class="adv-preloader-progress-track">
                <div class="adv-preloader-progress-bar"></div>
            </div> -->
        </div>
    </div>

    <!-- Flash Notifications Container -->
    @if(session('success') || session('error') || $errors->any())
    <div class="adv-flash-alert-container" id="advFlashContainer"
         @if(session('success')) data-swal-success="{{ session('success') }}" @endif
         @if(session('error')) data-swal-error="{{ session('error') }}" @endif>
        @if(session('success'))
        <div class="adv-flash-alert adv-flash-success" role="alert">
            <i class="fa-solid fa-circle-check adv-flash-icon"></i>
            <div class="adv-flash-content">
                <div class="adv-flash-title">Success</div>
                <div class="adv-flash-message">{{ session('success') }}</div>
            </div>
            <button type="button" class="adv-flash-close" onclick="this.closest('.adv-flash-alert').remove()" aria-label="Close">&times;</button>
        </div>
        @endif

        @if(session('error'))
        <div class="adv-flash-alert adv-flash-error" role="alert">
            <i class="fa-solid fa-circle-exclamation adv-flash-icon"></i>
            <div class="adv-flash-content">
                <div class="adv-flash-title">Error</div>
                <div class="adv-flash-message">{{ session('error') }}</div>
            </div>
            <button type="button" class="adv-flash-close" onclick="this.closest('.adv-flash-alert').remove()" aria-label="Close">&times;</button>
        </div>
        @endif

        @if($errors->any())
        <div class="adv-flash-alert adv-flash-error" role="alert">
            <i class="fa-solid fa-triangle-exclamation adv-flash-icon"></i>
            <div class="adv-flash-content">
                <div class="adv-flash-title">Please check form errors:</div>
                <ul class="adv-flash-message adv-alert-error-list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="adv-flash-close" onclick="this.closest('.adv-flash-alert').remove()" aria-label="Close">&times;</button>
        </div>
        @endif
    </div>
    @endif

    <!-- Navbar Partial -->
    @include('partials.navbar')

    <!-- Main Page Content -->
    @yield('content')

    <!-- Footer Partial -->
    @include('partials.footer')

    <!-- Floating Action Buttons -->
    <button type="button" class="adv-scroll-top-btn" id="advScrollTopBtn" aria-label="Scroll to top" title="Scroll to Top">
        <i class="fa-solid fa-arrow-up"></i>
    </button>
    <a href="https://wa.me/{{ \App\Models\Setting::get('site_whatsapp_number', '919413062851') }}" target="_blank" rel="noopener noreferrer" class="adv-floating-whatsapp-btn" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

    <!-- Sticky Bottom Floating Mobile Admission Enquiry Pill (Appears on Mobile across all pages) -->
    <div class="floating-mobile-enquiry-bar" id="floatingMobileEnquiry" aria-label="Quick Mobile Admission Enquiry">
        <div class="fme-text">
            <strong>Admissions {{ $academicYear ?? '2027–28' }}</strong>
            <span style="white-space: nowrap;">Nursery to 10 &bull; Limited Seats</span>
        </div>
        <button type="button" onclick="openEnquiryModal()" class="btn-fme-action" aria-label="Open Quick Enquiry">
            <i class="fa-solid fa-bolt"></i>
            <span>Quick Enquiry</span>
        </button>
    </div>

    <!-- Global Quick Admission Enquiry Modal -->
    @include('partials.enquiry-modal')

    <!-- SweetAlert2 Core & Brand Helper -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/swal-helpers.js') }}?v={{ file_exists(public_path('assets/js/swal-helpers.js')) ? filemtime(public_path('assets/js/swal-helpers.js')) : '1.0' }}"></script>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/header.js') }}"></script>
    <script src="{{ asset('assets/js/slider.js') }}"></script>
    <script src="{{ asset('assets/js/homepage.js') }}?v={{ file_exists(public_path('assets/js/homepage.js')) ? filemtime(public_path('assets/js/homepage.js')) : '1.0' }}"></script>
    <script src="{{ asset('assets/js/footer.js') }}?v={{ file_exists(public_path('assets/js/footer.js')) ? filemtime(public_path('assets/js/footer.js')) : '1.0' }}"></script>
    <script>
        setTimeout(function() {
            var flash = document.getElementById('advFlashContainer');
            if (flash) {
                flash.classList.add('opacity-0');
                setTimeout(function() { flash.remove(); }, 600);
            }
        }, 8000);
    </script>
    @yield('scripts')
</body>
</html>
