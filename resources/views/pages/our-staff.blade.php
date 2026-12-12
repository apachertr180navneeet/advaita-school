@extends('layouts.app')

@section('title', "Our Faculty - Advaita School of Excellence, Parbhani")

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/our-staff.css') }}?v={{ file_exists(public_path('assets/css/our-staff.css')) ? filemtime(public_path('assets/css/our-staff.css')) : '1.0' }}">
@endsection

@section('content')
@php
    $resolveAsset = static function (string $path): string {
        return (str_starts_with($path, 'http://') || str_starts_with($path, 'https://'))
            ? $path
            : asset(ltrim($path, '/'));
    };

    $heroImg = $resolveAsset($content['hero_image'] ?? 'assets/images/about-hero-building.jpg');
    $ctaImg = $resolveAsset($content['cta_image'] ?? 'assets/images/about-cta-students-trio.png');
    $thumb1 = $resolveAsset($content['showcase_img1'] ?? 'assets/images/staff-thumb-1.jpg');
    $thumb2 = $resolveAsset($content['showcase_img2'] ?? 'assets/images/staff-thumb-2.jpg');
    $thumb3 = $resolveAsset($content['showcase_img3'] ?? 'assets/images/staff-thumb-3.jpg');

    $ctaBtn1Url = !empty($content['cta_btn1_url']) ? $content['cta_btn1_url'] : route('home') . '#contact';
    $rawBtn2 = $content['cta_btn2_email'] ?? 'principal.advaita2019@gmail.com';
    $ctaBtn2Url = (str_starts_with($rawBtn2, 'http://') || str_starts_with($rawBtn2, 'https://') || str_starts_with($rawBtn2, 'mailto:'))
        ? $rawBtn2
        : 'mailto:' . $rawBtn2;

    $showcaseBtn1Url = !empty($content['showcase_btn1_url']) ? $content['showcase_btn1_url'] : route('home') . '#admissions';
    $showcaseBtn2Url = !empty($content['showcase_btn2_url']) ? $content['showcase_btn2_url'] : route('home') . '#campus-life';
@endphp
<div class="faculty-page-wrapper">

    <!-- =========================================================================
         1. FACULTY STATS & DIRECT HEADER (No Unnecessary Intro Clutter)
         ========================================================================= -->
    <section class="staff-hero-section" style="padding-top: 24px;">
        <div class="staff-grid-container" style="padding-bottom: 14px;">
            <div class="staff-breadcrumb" style="margin-bottom: 12px;">
                <a href="{{ route('home') }}">Home</a>
                <span class="sep"><i class="fa-solid fa-chevron-right"></i></span>
                <a href="{{ route('about-us') }}">About Us</a>
                <span class="sep"><i class="fa-solid fa-chevron-right"></i></span>
                <span class="active">Our Staff</span>
            </div>
            <h1 class="staff-hero-title" style="font-size: clamp(1.75rem, 3vw, 2.5rem); margin-bottom: 6px;">
                {{ $content['hero_title_line1'] ?? 'Meet Our' }}
                <span class="text-orange">{{ $content['hero_title_highlight'] ?? 'Faculty' }}</span>
            </h1>
            <p style="font-size: 0.9rem; font-weight: 600; color: #64748b; margin-bottom: 18px;">More Than a School</p>
        </div>

        <!-- Horizontal Stats Strip -->
        <div class="staff-stats-strip-wrapper" style="margin-top: 0;">
            <div class="staff-stats-strip">
                <div class="staff-stat-item">
                    <div class="staff-stat-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div class="staff-stat-info">
                        <span class="staff-stat-num">{{ $content['stat1_num'] ?? '80+' }}</span>
                        <span class="staff-stat-label">{{ $content['stat1_label'] ?? 'Faculty' }}</span>
                    </div>
                </div>

                <div class="staff-stat-item">
                    <div class="staff-stat-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <div class="staff-stat-info">
                        <span class="staff-stat-num">{{ $content['stat2_num'] ?? '10+' }}</span>
                        <span class="staff-stat-label">{{ $content['stat2_label'] ?? 'Departments' }}</span>
                    </div>
                </div>

                <div class="staff-stat-item">
                    <div class="staff-stat-icon">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <div class="staff-stat-info">
                        <span class="staff-stat-num">{{ $content['stat3_num'] ?? '10+ Years' }}</span>
                        <span class="staff-stat-label">{{ $content['stat3_label'] ?? 'Average Experience' }}</span>
                    </div>
                </div>

                <div class="staff-stat-item">
                    <div class="staff-stat-icon">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div class="staff-stat-info">
                        <span class="staff-stat-num">{{ $content['stat4_num'] ?? '100%' }}</span>
                        <span class="staff-stat-label">{{ $content['stat4_label'] ?? 'Trained Teachers' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         2. EDUCATORS GRID SECTION (8 Cards)
         ========================================================================= -->
    <section class="staff-grid-section">
        <!-- Ambient decorative dot patterns -->
        <div class="staff-decor-dots-left" aria-hidden="true"></div>
        <div class="staff-decor-dots-right" aria-hidden="true"></div>

        <div class="staff-grid-container">
            <div class="staff-section-header">
                <span class="staff-educators-eyebrow">{{ $staffHeader['eyebrow'] ?? 'OUR EDUCATORS' }}</span>
                <h2 class="staff-section-title">
                    {{ $staffHeader['title_prefix'] ?? 'The Teachers Behind Every' }} <span class="text-orange">{{ $staffHeader['title_highlight'] ?? 'Advaita Learner.' }}</span>
                </h2>
                <p class="staff-section-desc">
                    {{ $staffHeader['description'] ?? 'Each one is here because they love what they teach — and because they care deeply about how every child grows. Our faculty bring expertise, experience and a genuine passion for guiding students towards academic and personal excellence.' }}
                </p>
            </div>

            <div class="staff-cards-grid">
                @forelse($staffMembers as $staff)
                <article class="staff-card">
                    <div class="staff-card-avatar-wrap">
                        <div class="staff-card-avatar-circle">
                            @if($staff->photo_url)
                                <img src="{{ $staff->photo_url }}" alt="{{ $staff->name }} - {{ $staff->designation }}" class="staff-avatar-photo" loading="lazy" onerror="this.onerror=null; this.parentElement.innerHTML='<svg class=\'staff-avatar-svg\' viewBox=\'0 0 100 100\' fill=\'none\' xmlns=\'http://www.w3.org/2000/svg\' aria-hidden=\'true\'><circle cx=\'50\' cy=\'38\' r=\'20\' fill=\'#8d99ae\'/><path d=\'M18 90C18 68 32 62 50 62C68 62 82 68 82 90\' fill=\'#8d99ae\'/></svg>';">
                            @else
                                <svg class="staff-avatar-svg" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <circle cx="50" cy="38" r="20" fill="#8d99ae"/>
                                    <path d="M18 90C18 68 32 62 50 62C68 62 82 68 82 90" fill="#8d99ae"/>
                                </svg>
                            @endif
                        </div>
                    </div>
                    <span class="staff-role-pill {{ $staff->pill_class }}">{{ $staff->designation }}</span>
                    <h3 class="staff-card-name">{{ $staff->name }}</h3>
                    <div class="staff-card-qual {{ $staff->qual_class }}">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <span>{{ $staff->qualification }}</span>
                    </div>
                </article>
                @empty
                <div class="col-12 text-center py-40">
                    <p class="text-muted">Faculty profiles will be updated shortly.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- =========================================================================
         3. JOIN OUR TEAM SECTION: Want to Teach with Us? (Centered Text Layout)
         ========================================================================= -->
    <section class="staff-join-section">
        <!-- Background Shapes -->
        <div class="shape-one"></div>
        <div class="shape-two"></div>
        <div class="shape-three"></div>

        <!-- Center Content -->
        <div class="banner-content-center">
            <div class="copy-center">
                <div class="eyebrow">{{ $content['cta_eyebrow'] ?? 'JOIN OUR TEAM' }}</div>
                <h2 class="headline">{{ $content['cta_title_prefix'] ?? 'Want to Teach with' }} <span class="text-orange">{{ $content['cta_title_highlight'] ?? 'Us?' }}</span></h2>
                <p class="subtext">
                    {{ $content['cta_desc'] ?? 'We are always looking for passionate educators who believe in creating brighter futures. Explore open roles or share your CV with us.' }}
                </p>
                <div class="buttons">
                    <a href="{{ $ctaBtn1Url }}" class="staff-btn-orange">
                        <span>{{ $content['cta_btn1_text'] ?? 'See Open Roles' }}</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="{{ $ctaBtn2Url }}" class="staff-btn-outline">
                        <i class="fa-regular fa-envelope"></i>
                        <span>{{ $content['cta_btn2_text'] ?? 'Send Your CV' }}</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Dots Pattern on Right before students -->
        <div class="dot-pattern"></div>

        <!-- Students Image on Right -->
        <div class="students">
            <img src="{{ $ctaImg }}" alt="Advaita Students" loading="lazy">
        </div>
    </section>

    <!-- =========================================================================
         4. CAMPUS SHOWCASE STRIP: Take a closer look at life at Advaita
         ========================================================================= -->
    <section class="staff-campus-showcase-section">
        <div class="staff-campus-showcase-card">
            <!-- Left Content -->
            <div class="staff-showcase-left">
                <div class="staff-showcase-bar"></div>
                <h3 class="staff-showcase-title">
                    {{ $content['showcase_title_line1'] ?? 'Take a closer look' }}<br>
                    {{ $content['showcase_title_prefix'] ?? 'at life at' }} <span class="text-orange">{{ $content['showcase_title_highlight'] ?? 'Advaita.' }}</span>
                </h3>
                <p class="staff-showcase-desc">
                    {{ $content['showcase_desc'] ?? 'Visit our campus to meet our faculty, experience our learning environment and see how we shape brighter futures.' }}
                </p>
            </div>

            <!-- Middle 3 Image Gallery -->
            <div class="staff-showcase-gallery">
                <div class="staff-showcase-thumb">
                    <img src="{{ $thumb1 }}" alt="Advaita Campus Building" class="staff-thumb-img" loading="lazy">
                </div>
                <div class="staff-showcase-thumb">
                    <img src="{{ $thumb2 }}" alt="Advaita Library" class="staff-thumb-img" loading="lazy">
                </div>
                <div class="staff-showcase-thumb">
                    <img src="{{ $thumb3 }}" alt="Advaita Classroom" class="staff-thumb-img" loading="lazy">
                </div>
            </div>

            <!-- Right Action Buttons -->
            <div class="staff-showcase-actions">
                <a href="{{ $showcaseBtn1Url }}" class="staff-showcase-btn-orange">
                    <span>{{ $content['showcase_btn1_text'] ?? 'Book a campus visit' }}</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="{{ $showcaseBtn2Url }}" class="staff-showcase-btn-video">
                    <i class="fa-solid fa-circle-play"></i>
                    <span>{{ $content['showcase_btn2_text'] ?? 'Watch Campus Video' }}</span>
                </a>
            </div>
        </div>
    </section>

</div>
@endsection
