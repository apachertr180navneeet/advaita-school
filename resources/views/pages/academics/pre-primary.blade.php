@extends('layouts.app')

@section('title', "Pre-Primary Wing (Play Group, Nursery, LKG, UKG) - Advaita School of Excellence, Parbhani")
@section('meta_description', "Explore Advaita's Pre-Primary Wing featuring play-based learning, creative teaching methods, child-safe infrastructure, and our upcoming new state-of-the-art school building.")

@section('styles')
<style>
.pre-primary-hero {
    background: #082347 !important;
    padding: 0 !important;
}
.pre-primary-hero .admission-hero-canvas {
    position: relative !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-height: 460px !important;
    height: auto !important;
    background: #082347 !important;
    overflow: hidden !important;
}
.pre-primary-hero .admission-hero-bg-visual {
    position: absolute !important;
    inset: 0 !important;
    width: 100% !important;
    height: 100% !important;
    opacity: 1 !important;
    display: block !important;
    z-index: 1 !important;
}
.pre-primary-hero .admission-hero-bg-visual::after {
    content: '' !important;
    position: absolute !important;
    inset: 0 !important;
    background: linear-gradient(180deg, rgba(6, 26, 56, 0.62) 0%, rgba(6, 26, 56, 0.58) 50%, rgba(6, 26, 56, 0.72) 100%) !important;
    z-index: 2 !important;
}
.pre-primary-hero .admission-hero-bg-img {
    width: 100% !important;
    height: 100% !important;
    max-width: 100% !important;
    display: block !important;
    object-fit: cover !important;
    object-position: center center !important;
}
.pre-primary-hero .admission-hero-wave-overlay,
.pre-primary-hero .admission-hero-script-tag {
    display: none !important;
}
.pre-primary-hero .admission-hero-left-panel {
    position: relative !important;
    z-index: 3 !important;
    width: 100% !important;
    max-width: 960px !important;
    margin: 0 auto !important;
    padding: 56px 20px !important;
    text-align: center !important;
    background: transparent !important;
}
.pre-primary-hero .admission-hero-content-inner {
    max-width: 820px !important;
    margin: 0 auto !important;
}
.pre-primary-hero .admission-breadcrumb,
.pre-primary-hero .admission-breadcrumb a,
.pre-primary-hero .admission-breadcrumb .sep {
    color: rgba(255, 255, 255, 0.9) !important;
    justify-content: center !important;
}
.pre-primary-hero .admission-breadcrumb .active {
    color: #FFB37B !important;
}
.pre-primary-hero .admission-eyebrow {
    margin-left: auto !important;
    margin-right: auto !important;
    color: #FFFFFF !important;
    background: rgba(243, 112, 33, 0.85) !important;
    padding: 5px 14px !important;
    border-radius: 999px !important;
    display: inline-flex !important;
    align-items: center !important;
}
.pre-primary-hero .admission-eyebrow i {
    color: #FFFFFF !important;
}
.pre-primary-hero .admission-hero-title {
    color: #FFFFFF !important;
    text-shadow: 0 2px 12px rgba(0, 0, 0, 0.35) !important;
}
.pre-primary-hero .highlight-serif {
    color: #FF9F5A !important;
}
.pre-primary-hero .admission-hero-desc {
    color: rgba(255, 255, 255, 0.95) !important;
    text-shadow: 0 1px 6px rgba(0, 0, 0, 0.35) !important;
}
.pre-primary-hero .hero-action-buttons {
    justify-content: center !important;
    max-width: 100% !important;
}
.pre-primary-hero .admission-btn-visit {
    background: rgba(255, 255, 255, 0.94) !important;
}

/* Redesigned Panchakosha Vikas Cards (Static Illustrated Layout) */
.pre-panchakosha-banner {
    position: relative;
    background: linear-gradient(180deg, #FFFFFF 0%, #FFFBF7 100%) !important;
    border: 1.5px solid #FED7AA !important;
    border-radius: 26px !important;
    padding: 40px 30px 36px !important;
    overflow: hidden;
    box-shadow: 0 14px 40px rgba(8, 59, 122, 0.06) !important;
}
.panchakosha-subtext-wrap {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    max-width: 820px;
    margin: 0 auto 28px;
}
.panchakosha-burst {
    flex-shrink: 0;
    width: 36px;
    height: 36px;
    color: #F37021;
}
.panchakosha-subtext-wrap .panchakosha-subtext {
    margin: 0 !important;
}
.panchakosha-cards-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 16px;
    margin-top: 8px;
}
.kosha-photo-card {
    display: flex;
    flex-direction: column;
    border-radius: 18px;
    overflow: hidden;
    background: #FFFFFF;
    border: 2px solid var(--kosha-border, #E2E8F0);
    box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
    transition: transform 0.22s ease, box-shadow 0.22s ease;
}
.kosha-photo-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 30px rgba(15, 23, 42, 0.12);
}
.kosha-photo-wrap {
    position: relative;
    width: 100%;
    aspect-ratio: 3 / 2;
    overflow: hidden;
    background: #F1F5F9;
}
.kosha-photo-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center center;
    display: block;
    transition: transform 0.3s ease;
}
.kosha-photo-card:hover .kosha-photo-wrap img {
    transform: scale(1.05);
}
.kosha-icon-badge {
    position: relative;
    z-index: 2;
    width: 50px;
    height: 50px;
    margin: -25px auto 8px;
    border-radius: 50%;
    background: var(--kosha-accent, #F37021);
    color: #FFFFFF;
    border: 4px solid #FFFFFF;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.16);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}
.kosha-card-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 0 10px 18px;
    background: var(--kosha-bg, #FFFFFF);
}
.kosha-card-title {
    font-size: 0.96rem;
    font-weight: 800;
    color: var(--kosha-accent, #083B7A);
    margin: 0 0 4px;
    line-height: 1.25;
}
.kosha-card-desc {
    font-size: 0.78rem;
    font-weight: 600;
    color: #334155;
    margin: 0;
    line-height: 1.35;
}
.kosha-theme-red {
    --kosha-border: #FDA4AF;
    --kosha-accent: #E11D48;
    --kosha-bg: linear-gradient(180deg, #FFFFFF 0%, #FFF1F2 100%);
}
.kosha-theme-orange {
    --kosha-border: #FDBA74;
    --kosha-accent: #F37021;
    --kosha-bg: linear-gradient(180deg, #FFFFFF 0%, #FFF7ED 100%);
}
.kosha-theme-gold {
    --kosha-border: #FDE047;
    --kosha-accent: #D97706;
    --kosha-bg: linear-gradient(180deg, #FFFFFF 0%, #FEFCE8 100%);
}
.kosha-theme-green {
    --kosha-border: #86EFAC;
    --kosha-accent: #16A34A;
    --kosha-bg: linear-gradient(180deg, #FFFFFF 0%, #F0FDF4 100%);
}
.kosha-theme-purple {
    --kosha-border: #D8B4FE;
    --kosha-accent: #9333EA;
    --kosha-bg: linear-gradient(180deg, #FFFFFF 0%, #FAF5FF 100%);
}
@media (max-width: 1100px) {
    .panchakosha-cards-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}
@media (max-width: 640px) {
    .pre-panchakosha-banner {
        padding: 28px 16px 24px !important;
    }
    .panchakosha-burst {
        display: none;
    }
    .panchakosha-cards-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }
    .kosha-photo-card:last-child {
        grid-column: 1 / -1;
        max-width: 240px;
        margin: 0 auto;
        width: 100%;
    }
}
</style>
@endsection

@section('content')
<main id="main" class="main-content-wrapper acad-page-wrapper pre-primary-page">

    <!-- =========================================================================
         1. HERO SECTION: Full Uncropped Static Collage + Clean Content Below
         ========================================================================= -->
    <section class="admission-hero-section pre-primary-hero">
        <div class="admission-hero-canvas">
            <!-- Full Hero Collage Image -->
            <div class="admission-hero-bg-visual" aria-hidden="true">
                <img src="{{ asset($content['hero_image'] ?? 'assets/images/gallery/pre-primary-hero-collage.jpg') }}" alt="Pre-Primary Kids at Advaita School of Excellence" class="admission-hero-bg-img" width="1024" height="512">
            </div>

            <!-- Hero Content Panel -->
            <div class="admission-hero-left-panel">
                <div class="admission-hero-content-inner">
                    <!-- Main Headline with Fraunces Serif Highlight -->
                    <h1 class="admission-hero-title">
                        {{ $content['hero_title'] ?? 'Nurturing Curiosity in their' }}
                        <span class="highlight-serif">{{ $content['hero_highlight'] ?? 'Wonder-Filled Years.' }}</span>
                    </h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Container -->
    <div class="acad-container">

        <!-- =========================================================================
             SUB-MENU PILL NAVIGATION BAR (Programmes Ecosystem Switcher)
             ========================================================================= -->
        <div class="acad-pills-bar-wrap">
            <nav class="acad-pills-bar" aria-label="Academics Navigation">
                <a href="{{ route('academics') }}" class="acad-pill-btn">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span>Overview</span>
                </a>
                <a href="{{ route('academics.pre-primary') }}" class="acad-pill-btn active">
                    <i class="fa-solid fa-shapes"></i>
                    <span>Pre-Primary (Play Group–UKG)</span>
                </a>
                <a href="{{ route('academics.primary') }}" class="acad-pill-btn">
                    <i class="fa-solid fa-book-open-reader"></i>
                    <span>Primary Wing (1–5)</span>
                </a>
                <a href="{{ route('academics.j-j-foundation') }}" class="acad-pill-btn">
                    <i class="fa-solid fa-atom"></i>
                    <span>NEET/JEE Foundation Wing</span>
                </a>
                <a href="{{ route('results') }}" class="acad-pill-btn">
                    <i class="fa-solid fa-award"></i>
                    <span>CBSE Results</span>
                </a>
            </nav>
        </div>

        {{-- Hidden per request: UPCOMING NEW SCHOOL BUILDING (PRIORITY FEATURE)
        <section class="pre-building-spotlight" id="new-building">
            <div class="pre-building-card">
                <div class="pre-building-grid">
                    <div class="pre-building-visual">
                        <div class="pre-building-img-box">
                            <img src="{{ asset($content['building_image'] ?? 'assets/images/gallery/campus-building.png') }}" alt="Upcoming New Pre-Primary Building - Advaita School of Excellence">
                            <div class="building-status-badge">
                                <span class="status-pulse"></span>
                                <span>{{ $content['new_building_status'] ?? 'Under Construction · Opening for Next Academic Session' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="pre-building-content">
                        <div class="building-kicker">
                            <i class="fa-solid fa-sparkles"></i>
                            <span>{{ $content['new_building_badge'] ?? 'NEW BUILDING HIGHLIGHT' }}</span>
                        </div>
                        <h2 class="building-heading">
                            {{ $content['new_building_title'] ?? 'Our State-of-the-Art New Pre-Primary Wing' }}
                        </h2>
                        <p class="building-desc">
                            {{ $content['new_building_desc'] ?? 'Designed specifically for early learners with air-conditioned thematic classrooms, splash pool, indoor sensory play stations, and child-safe infrastructure.' }}
                        </p>

                        <!-- Distinction Between Current & Planned -->
                        <div class="building-specs-tabs">
                            <div class="spec-column planned-features">
                                <div class="spec-header">
                                    <i class="fa-solid fa-compass-drafting text-orange"></i>
                                    <strong>Planned 2026 Features</strong>
                                </div>
                                <ul class="spec-list">
                                    <li><i class="fa-solid fa-circle-check text-orange"></i> Temperature-Controlled Splash Pool</li>
                                    <li><i class="fa-solid fa-circle-check text-orange"></i> Thematic Theatrette &amp; Storytelling Amphitheatre</li>
                                    <li><i class="fa-solid fa-circle-check text-orange"></i> Indoor Soft-Play Gymnasium &amp; Crawl Tunnels</li>
                                    <li><i class="fa-solid fa-circle-check text-orange"></i> Anti-Bacterial Rubberized Outdoor Activity Lawn</li>
                                </ul>
                            </div>

                            <div class="spec-column current-facilities">
                                <div class="spec-header">
                                    <i class="fa-solid fa-school-circle-check text-navy"></i>
                                    <strong>Completed &amp; Active Facilities</strong>
                                </div>
                                <ul class="spec-list">
                                    <li><i class="fa-solid fa-circle-check text-green"></i> Montessori-Inspired Hands-on Activity Corners</li>
                                    <li><i class="fa-solid fa-circle-check text-green"></i> 100% High-Resolution CCTV Coverage</li>
                                    <li><i class="fa-solid fa-circle-check text-green"></i> Child-Height Washrooms &amp; Sanitization Stations</li>
                                    <li><i class="fa-solid fa-circle-check text-green"></i> Dedicated Certified Caretakers &amp; Gentle Mentors</li>
                                </ul>
                            </div>
                        </div>

                        <div class="building-cta-row">
                            <a href="{{ route('online-registration') }}" class="btn-building-cta">
                                <i class="fa-solid fa-calendar-check"></i>
                                <span>Book a Campus Preview Tour</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        --}}

        <!-- =========================================================================
             3. PANCHAKOSHA VIKAS & NEP 2020 / NCF-FS HOLISTIC FRAMEWORK
             ========================================================================= -->
        <section class="acad-section pre-panchakosha-section" id="panchakosha-framework">
            <div class="pre-panchakosha-banner">
                <div class="panchakosha-kicker">
                    <span class="panchakosha-badge">
                        <i class="fa-solid fa-certificate"></i>
                        {{ $content['panchakosha_badge'] }}
                    </span>
                </div>

                <!-- REQUIRED MAIN LINE -->
                <h2 class="panchakosha-main-title">
                    {{ $content['panchakosha_title'] }}
                    <span class="panchakosha-highlight">{{ $content['panchakosha_highlight'] }}</span>
                </h2>

                <div class="panchakosha-subtext-wrap">
                    <svg class="panchakosha-burst" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                        <path d="M28 18L10 10M27 24L8 24M29 30L14 36" stroke="#F37021" stroke-width="3.2" stroke-linecap="round"/>
                    </svg>
                    <p class="panchakosha-subtext">
                        {{ $content['panchakosha_desc'] }}
                    </p>
                    <svg class="panchakosha-burst" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                        <path d="M12 18L30 10M13 24L32 24M11 30L26 36" stroke="#F37021" stroke-width="3.2" stroke-linecap="round"/>
                    </svg>
                </div>

                <!-- 5 Koshas Illustrated Photo Cards (Dynamic) -->
                <div class="panchakosha-cards-grid">
                    <article class="kosha-photo-card kosha-theme-red">
                        <div class="kosha-photo-wrap">
                            <img src="{{ asset($content['kosha_1_image']) }}" alt="{{ $content['kosha_1_title'] }} - {{ $content['kosha_1_desc'] }}" loading="lazy">
                        </div>
                        <div class="kosha-card-body">
                            <div class="kosha-icon-badge" aria-hidden="true">
                                <i class="fa-solid fa-apple-whole"></i>
                            </div>
                            <h3 class="kosha-card-title">{{ $content['kosha_1_title'] }}</h3>
                            <p class="kosha-card-desc">{{ $content['kosha_1_desc'] }}</p>
                        </div>
                    </article>

                    <article class="kosha-photo-card kosha-theme-orange">
                        <div class="kosha-photo-wrap">
                            <img src="{{ asset($content['kosha_2_image']) }}" alt="{{ $content['kosha_2_title'] }} - {{ $content['kosha_2_desc'] }}" loading="lazy">
                        </div>
                        <div class="kosha-card-body">
                            <div class="kosha-icon-badge" aria-hidden="true">
                                <i class="fa-solid fa-person-running"></i>
                            </div>
                            <h3 class="kosha-card-title">{{ $content['kosha_2_title'] }}</h3>
                            <p class="kosha-card-desc">{{ $content['kosha_2_desc'] }}</p>
                        </div>
                    </article>

                    <article class="kosha-photo-card kosha-theme-gold">
                        <div class="kosha-photo-wrap">
                            <img src="{{ asset($content['kosha_3_image']) }}" alt="{{ $content['kosha_3_title'] }} - {{ $content['kosha_3_desc'] }}" loading="lazy">
                        </div>
                        <div class="kosha-card-body">
                            <div class="kosha-icon-badge" aria-hidden="true">
                                <i class="fa-solid fa-hand-holding-heart"></i>
                            </div>
                            <h3 class="kosha-card-title">{{ $content['kosha_3_title'] }}</h3>
                            <p class="kosha-card-desc">{{ $content['kosha_3_desc'] }}</p>
                        </div>
                    </article>

                    <article class="kosha-photo-card kosha-theme-green">
                        <div class="kosha-photo-wrap">
                            <img src="{{ asset($content['kosha_4_image']) }}" alt="{{ $content['kosha_4_title'] }} - {{ $content['kosha_4_desc'] }}" loading="lazy">
                        </div>
                        <div class="kosha-card-body">
                            <div class="kosha-icon-badge" aria-hidden="true">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                            <h3 class="kosha-card-title">{{ $content['kosha_4_title'] }}</h3>
                            <p class="kosha-card-desc">{{ $content['kosha_4_desc'] }}</p>
                        </div>
                    </article>

                    <article class="kosha-photo-card kosha-theme-purple">
                        <div class="kosha-photo-wrap">
                            <img src="{{ asset($content['kosha_5_image']) }}" alt="{{ $content['kosha_5_title'] }} - {{ $content['kosha_5_desc'] }}" loading="lazy">
                        </div>
                        <div class="kosha-card-body">
                            <div class="kosha-icon-badge" aria-hidden="true">
                                <i class="fa-solid fa-wand-magic-sparkles"></i>
                            </div>
                            <h3 class="kosha-card-title">{{ $content['kosha_5_title'] }}</h3>
                            <p class="kosha-card-desc">{{ $content['kosha_5_desc'] }}</p>
                        </div>
                    </article>
                </div>
            </div>

            <!-- 3 Institutional Guarantees (Safety First, Health & Hygiene, CBSE & NEP 2020 Ready) -->
            <div class="pre-institution-pillars-grid">
                <!-- Pillar 1: Safety First -->
                <div class="pre-pillar-card">
                    <div class="pillar-img-box">
                        <img src="{{ asset($content['pillar_1_image']) }}" alt="{{ $content['pillar_1_title'] }} at Advaita Pre-Primary" loading="lazy">
                        <span class="pillar-badge-overlay orange">
                            <i class="fa-solid fa-shield-heart"></i> {{ $content['pillar_1_title'] }}
                        </span>
                    </div>
                    <div class="pillar-body">
                        <div class="pillar-title-row">
                            <div class="pillar-icon-circle orange" aria-hidden="true">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <h3 class="pillar-card-title">{{ $content['pillar_1_title'] }}</h3>
                        </div>
                        <ul class="pillar-checklist">
                            <li>
                                <i class="fa-solid fa-circle-check text-orange"></i>
                                <span><strong>Female Attendant</strong> in every Washroom &amp; Classroom</span>
                            </li>
                            <li>
                                <i class="fa-solid fa-circle-check text-orange"></i>
                                <span><strong>RFID / GPS Tracked Transport</strong> with Female Attendant</span>
                            </li>
                            <li>
                                <i class="fa-solid fa-circle-check text-orange"></i>
                                <span><strong>Fire Safety Certified Campus</strong> &amp; Child-Safe Rounded Furniture</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Pillar 2: Health & Hygiene -->
                <div class="pre-pillar-card">
                    <div class="pillar-img-box">
                        <img src="{{ asset($content['pillar_2_image']) }}" alt="{{ $content['pillar_2_title'] }} at Advaita Pre-Primary" loading="lazy">
                        <span class="pillar-badge-overlay teal">
                            <i class="fa-solid fa-heart-pulse"></i> {{ $content['pillar_2_title'] }}
                        </span>
                    </div>
                    <div class="pillar-body">
                        <div class="pillar-title-row">
                            <div class="pillar-icon-circle teal" aria-hidden="true">
                                <i class="fa-solid fa-stethoscope"></i>
                            </div>
                            <h3 class="pillar-card-title">Health &amp; Hygiene</h3>
                        </div>
                        <ul class="pillar-checklist">
                            <li>
                                <i class="fa-solid fa-circle-check text-teal"></i>
                                <span><strong>Full-Time Trained Female Nurse</strong> &amp; Dedicated Sick Bay</span>
                            </li>
                            <li>
                                <i class="fa-solid fa-circle-check text-teal"></i>
                                <span><strong>Daily Sanitized Toys</strong> &amp; Non-Toxic Learning Materials</span>
                            </li>
                            <li>
                                <i class="fa-solid fa-circle-check text-teal"></i>
                                <span><strong>RO Purified Drinking Water</strong> with Child-Height Faucets</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Pillar 3: CBSE & NEP 2020 Ready -->
                <div class="pre-pillar-card">
                    <div class="pillar-img-box">
                        <img src="{{ asset($content['pillar_3_image']) }}" alt="{{ $content['pillar_3_title'] }} at Advaita" loading="lazy">
                        <span class="pillar-badge-overlay blue">
                            <i class="fa-solid fa-award"></i> CBSE &amp; NEP Ready
                        </span>
                    </div>
                    <div class="pillar-body">
                        <div class="pillar-title-row">
                            <div class="pillar-icon-circle blue" aria-hidden="true">
                                <i class="fa-solid fa-graduation-cap"></i>
                            </div>
                            <h3 class="pillar-card-title">CBSE &amp; NEP 2020 Ready</h3>
                        </div>
                        <ul class="pillar-checklist">
                            <li>
                                <i class="fa-solid fa-circle-check text-navy"></i>
                                <span><strong>1:12 Teacher-Student Ratio</strong> for Intimate Mentorship</span>
                            </li>
                            <li>
                                <i class="fa-solid fa-circle-check text-navy"></i>
                                <span><strong>NIPUN Bharat Aligned</strong> — Foundational Literacy &amp; Numeracy (FLN)</span>
                            </li>
                            <li>
                                <i class="fa-solid fa-circle-check text-navy"></i>
                                <span><strong>Holistic Progress Card (HPC)</strong> Tracking 360° Growth</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================================
             4. THE 9 VIBRANT EARLY YEARS FEATURE IMAGE SHOWCASE (ALL IMAGE CARDS)
             ========================================================================= -->
        <section class="acad-section pre-activities-gallery-section" id="preprimary-experiences">
            <div class="section-header-pill text-center mx-auto">
                <span class="pill-badge rainbow-badge">
                    <i class="fa-solid fa-palette"></i> {{ $content['exp_badge'] }}
                </span>
                <h2 class="pill-title">
                    {{ $content['exp_title'] }} <span class="pill-title-highlight rainbow-text">{{ $content['exp_highlight'] }}</span>
                </h2>
                <p class="pill-subtitle mx-auto">
                    {{ $content['exp_subtitle'] }}
                </p>
            </div>

            <div class="pre-exp-gallery-grid">
                @foreach($experienceCards as $card)
                    <div class="pre-exp-card {{ $card['theme'] }}">
                        <div class="pre-exp-thumb" onclick="openPreModal('{{ asset($card['image']) }}', @js($card['title']))">
                            <img src="{{ asset($card['image']) }}" alt="{{ $card['title'] }} - Advaita" loading="lazy">
                            <span class="pre-exp-badge">
                                <i class="{{ $card['icon'] }}"></i> {{ $card['badge'] }}
                            </span>
                            <button type="button" class="pre-exp-zoom-btn" aria-label="Zoom Photo">
                                <i class="fa-solid fa-magnifying-glass-plus"></i>
                            </button>
                        </div>
                        <div class="pre-exp-body">
                            <h3 class="pre-exp-title">{{ $card['title'] }}</h3>
                            <p class="pre-exp-desc">{{ $card['desc'] }}</p>
                            @if(!empty($card['tags']))
                                <div class="pre-exp-tags">
                                    @foreach($card['tags'] as $tag)
                                        <span class="exp-tag-pill">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- =========================================================================
             5. CLASSROOMS, SOFT GYM & ACTIVITY SPACES (Facility Highlights)
             ========================================================================= -->
        <section class="acad-section" id="facilities-gallery">
            <div class="section-header-pill text-center mx-auto">
                <span class="pill-badge"><i class="fa-solid fa-camera"></i> {{ $content['facilities_badge'] }}</span>
                <h2 class="pill-title">{{ $content['facilities_title'] }} <span class="pill-title-highlight">{{ $content['facilities_highlight'] }}</span></h2>
                <p class="pill-subtitle mx-auto">
                    {{ $content['facilities_desc'] }}
                </p>
            </div>

            <div class="pre-gallery-grid">
                <!-- Item 1: Crawl Tunnels & Soft Gym -->
                <div class="pre-gallery-card">
                    <div class="pre-gallery-thumb" onclick="openPreModal('{{ asset($content['fac_img_1']) }}', 'Indoor Crawl Tunnels & Soft Play')">
                        <img src="{{ asset($content['fac_img_1']) }}" alt="Indoor Crawl Tunnels and Soft Play" loading="lazy">
                        <div class="pre-gallery-overlay">
                            <span class="pre-tag">Motor Skills</span>
                            <h4>Crawl Tunnels &amp; Soft Gym</h4>
                            <p>Padded obstacles and colorful crawl tunnels for coordination and agility.</p>
                            <i class="fa-solid fa-magnifying-glass-plus zoom-icon" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>

                <!-- Item 2: Creative Art & Origami Studio -->
                <div class="pre-gallery-card">
                    <div class="pre-gallery-thumb" onclick="openPreModal('{{ asset($content['fac_img_2']) }}', 'Creative Expression & Origami Studio')">
                        <img src="{{ asset($content['fac_img_2']) }}" alt="Creative Art and Origami Studio at Advaita" loading="lazy">
                        <div class="pre-gallery-overlay">
                            <span class="pre-tag">Creativity</span>
                            <h4>Origami &amp; Art Studio</h4>
                            <p>Paper crafts, colorful folding planes, and collage activities to unleash imagination.</p>
                            <i class="fa-solid fa-magnifying-glass-plus zoom-icon" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>

                <!-- Item 3: Hula Hoop & Gymnastics -->
                <div class="pre-gallery-card">
                    <div class="pre-gallery-thumb" onclick="openPreModal('{{ asset($content['fac_img_3']) }}', 'Gymnastics & Balance Play')">
                        <img src="{{ asset($content['fac_img_3']) }}" alt="Toddler Gymnastics and Balance Play" loading="lazy">
                        <div class="pre-gallery-overlay">
                            <span class="pre-tag">Agility</span>
                            <h4>Hula Hoop &amp; Gymnastics</h4>
                            <p>Guided movement drills to develop body balance, rhythm, and confidence.</p>
                            <i class="fa-solid fa-magnifying-glass-plus zoom-icon" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================================
             7. ADMISSION ENQUIRY CTA HELPLINE BANNER
             ========================================================================= -->
        @php
            $preEmail = $site['email_primary'] ?? 'admissions.advaita@gmail.com';
            $prePhone = $site['phone_primary'] ?? '+91 9689898973';
            $prePhoneTel = preg_replace('/[^0-9+]/', '', $prePhone);
            $preWa = preg_replace('/[^0-9]/', '', $site['whatsapp_number'] ?? '919689898973');
        @endphp
        <div class="pre-helpline-card">
            <div class="pre-helpline-left">
                <span class="pre-helpline-eyebrow">{{ $content['cta_eyebrow'] }}</span>
                <h2 class="pre-helpline-title">
                    {{ $content['cta_headline'] }} <span class="highlight-orange">{{ $content['cta_highlight'] }}</span>
                </h2>
                <p class="pre-helpline-desc">
                    {{ $content['cta_subtext'] }}
                </p>

                <div class="pre-helpline-meta-list">
                    <div class="pre-meta-row">
                        <i class="fa-solid fa-envelope"></i>
                        <span>Admissions Desk: <a href="mailto:{{ $preEmail }}" class="text-white text-decoration-none"><strong>{{ $preEmail }}</strong></a></span>
                    </div>
                    <div class="pre-meta-row">
                        <i class="fa-solid fa-phone"></i>
                        <span>Campus Helpline: <a href="tel:{{ $prePhoneTel }}" class="text-white text-decoration-none"><strong>{{ $prePhone }}</strong></a></span>
                    </div>
                    <div class="pre-meta-row">
                        <i class="fa-solid fa-clock"></i>
                        <span>Campus Visiting Hours: <strong>{{ $content['cta_hours'] }}</strong></span>
                    </div>
                </div>
            </div>

            <div class="pre-helpline-right">
                <a href="{{ route('online-registration') }}" class="btn-pre-cta-primary" title="Register Online Now">
                    <i class="fa-solid fa-file-pen"></i>
                    <span>Register Online Now</span>
                </a>
                <a href="https://wa.me/{{ $preWa }}?text=Hello%20Advaita%20School,%20I%20am%20inquiring%20about%20Pre-Primary%20Admissions." target="_blank" rel="noopener noreferrer" class="btn-pre-cta-wa" title="WhatsApp Enquiry">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>Chat on WhatsApp</span>
                </a>
                <a href="tel:{{ $prePhoneTel }}" class="btn-pre-cta-call" title="Call the School">
                    <i class="fa-solid fa-phone"></i>
                    <span>Call: {{ $prePhone }}</span>
                </a>
            </div>
        </div>

    </div><!-- /.acad-container -->

</main>

<!-- Lightbox Modal for Gallery Image Preview -->
<div class="results-modal-backdrop" id="preModal" onclick="closePreModal(event)">
    <div class="results-modal-content">
        <button type="button" class="results-modal-close" onclick="closePreModal(event)" aria-label="Close Preview">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <img src="{{ asset('assets/images/gallery/gallery-splash-pool-kids-play.jpg') }}" alt="Pre-Primary Facility Preview" class="results-modal-img" id="modalPreImg">
    </div>
</div>

<script>
function openPreModal(imgSrc, title) {
    var modal = document.getElementById('preModal');
    var modalImg = document.getElementById('modalPreImg');
    if (modal && modalImg) {
        modalImg.src = imgSrc;
        if (title) modalImg.alt = title;
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
    }
}

function closePreModal(e) {
    if (e.target.classList.contains('results-modal-backdrop') || e.target.closest('.results-modal-close')) {
        var modal = document.getElementById('preModal');
        if (modal) {
            modal.classList.remove('open');
            document.body.style.overflow = '';
        }
    }
}
</script>
@endsection
