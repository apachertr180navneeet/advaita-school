@extends('layouts.app')

@section('title', "Vision & Mission - Advaita School of Excellence, Parbhani")

@section('styles')
<style>
@media (max-width: 991px) {
    .vision-page-wrapper .vision-hero-script-tag {
        display: none !important;
    }
}
</style>
@endsection

@section('content')
<main id="main" class="main-content-wrapper vision-page-wrapper">

    <!-- =========================================================================
         1. DIRECT VISION & MISSION HEADER + BREADCRUMB
         ========================================================================= -->
    <section class="vision-dual-cards-section" style="padding-top: 28px;">
        <div class="vision-dual-cards-container">
            <div class="vision-breadcrumb" style="margin-bottom: 14px;">
                <a href="{{ route('home') }}">Home</a>
                <span class="sep"><i class="fa-solid fa-chevron-right"></i></span>
                <a href="{{ route('about-us') }}">About Us</a>
                <span class="sep"><i class="fa-solid fa-chevron-right"></i></span>
                <span class="active">Vision &amp; Mission</span>
            </div>
            <div class="about-section-header text-center" style="margin-bottom: 26px;">
                <span class="about-eyebrow">— {{ $content['hero_badge'] ?? 'OUR VISION & MISSION' }} —</span>
                <h1 class="about-section-heading">
                    {{ $content['hero_title'] ?? 'Guiding Young Minds Towards a' }}
                    <span class="text-orange">{{ $content['hero_highlight'] ?? 'Brighter Tomorrow.' }}</span>
                </h1>
                <p class="about-section-subhead" style="margin-top: 6px; font-weight: 600; color: #64748b;">More Than a School</p>
            </div>
        </div>

        <!-- Ambient decorative dots -->
        <div class="vision-dots-left" aria-hidden="true"></div>
        <div class="vision-dots-right" aria-hidden="true"></div>

        <div class="vision-dual-cards-container">
            <div class="vision-dual-cards-grid">

                <!-- Card 1: OUR VISION -->
                <div class="vision-featured-card vision-card-left">
                    <div class="vision-card-bg-visual">
                        <img src="{{ asset($content['vision_card_image'] ?? 'assets/images/vision-mountain-peak.jpg') }}" alt="Majestic Mountain Summit - Vision" class="vision-mountain-img" loading="lazy">
                        <div class="vision-mountain-overlay"></div>
                    </div>
                    
                    <div class="vision-card-content">
                        <!-- Icon Top Left -->
                        <div class="vision-card-icon-wrap icon-blue">
                            <i class="fa-solid fa-eye"></i>
                        </div>

                        <!-- Pill Badge -->
                        <div class="vision-pill-badge pill-navy">
                            OUR VISION
                        </div>

                        <!-- Main Heading -->
                        <h2 class="vision-card-heading">
                            {{ $content['vision_title'] ?? 'To nurture confident, creative and responsible global citizens.' }}
                        </h2>

                        <!-- Paragraph -->
                        <p class="vision-card-text">
                            {{ $content['vision_text'] ?? 'We envision a progressive learning community where every child discovers their unique potential, builds a strong character and contributes positively to a brighter and better world.' }}
                        </p>
                    </div>
                </div>

                <!-- Card 2: OUR MISSION -->
                <div class="vision-featured-card mission-card-right">
                    <div class="mission-card-bg-visual">
                        <img src="{{ asset($content['mission_card_image'] ?? 'assets/images/mission-student-inspirational.jpg') }}" alt="Inspiring Student - Mission" class="mission-student-img" loading="lazy">
                        <div class="mission-student-overlay"></div>
                    </div>

                    <div class="vision-card-content">
                        <!-- Icon Top Left -->
                        <div class="vision-card-icon-wrap icon-orange">
                            <i class="fa-solid fa-bullseye"></i>
                        </div>

                        <!-- Pill Badge -->
                        <div class="vision-pill-badge pill-orange">
                            OUR MISSION
                        </div>

                        <!-- Main Heading -->
                        <h2 class="vision-card-heading">
                            {{ $content['mission_title'] ?? 'To provide a holistic, value-based education with strong academic foundations.' }}
                        </h2>

                        <!-- Paragraph -->
                        <p class="vision-card-text">
                            {{ $content['mission_text'] ?? 'Through innovative teaching, individual attention, world-class infrastructure and strong NEET/IIT foundation programmes, we empower students to achieve excellence in competitive exams and life.' }}
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- =========================================================================
         3. OUR CORE BELIEFS: What We Stand For (3 Cards Grid)
         ========================================================================= -->
    <section class="vision-beliefs-section">
        <div class="vision-beliefs-container">
            <div class="about-section-header text-center">
                <span class="about-eyebrow">— WHAT WE STAND FOR —</span>
                <h2 class="about-section-heading">
                    Our <span>Core Beliefs</span>
                </h2>
                <p class="about-section-subhead">
                    Our vision and mission are built on strong values that shape every learning experience at Advaita.
                </p>
            </div>

            <div class="vision-beliefs-grid">
                <!-- Belief 1: Academics -->
                <div class="vision-belief-card card-blue">
                    <div class="vision-belief-icon icon-blue">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div class="vision-belief-content">
                        <h3 class="vision-belief-title">Academics</h3>
                        <p class="vision-belief-desc">
                            A strong foundation in CBSE academics, conceptual clarity and integrated competitive exam preparation.
                        </p>
                    </div>
                </div>

                <!-- Belief 2: Character & Values -->
                <div class="vision-belief-card card-orange">
                    <div class="vision-belief-icon icon-orange">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <div class="vision-belief-content">
                        <h3 class="vision-belief-title">Character &amp; Values</h3>
                        <p class="vision-belief-desc">
                            A strong foundation of empathy, discipline and ethical responsibility to nurture compassionate citizens.
                        </p>
                    </div>
                </div>

                <!-- Belief 3: Holistic Development -->
                <div class="vision-belief-card card-green">
                    <div class="vision-belief-icon icon-green">
                        <i class="fa-solid fa-lightbulb"></i>
                    </div>
                    <div class="vision-belief-content">
                        <h3 class="vision-belief-title">Holistic Development</h3>
                        <p class="vision-belief-desc">
                            A strong foundation encouraging creativity, curiosity and active participation in sports, arts and life skills.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         4. OUR FOCUS AREAS: Turning Vision into Meaningful Action (8 Cards Grid)
         ========================================================================= -->
    <section class="vision-focus-section">
        <!-- Ambient Decor Dots -->
        <div class="vision-focus-dots-left" aria-hidden="true"></div>
        <div class="vision-focus-dots-right" aria-hidden="true"></div>

        <div class="vision-focus-container">
            <div class="about-section-header text-center">
                <span class="vision-focus-eyebrow">OUR FOCUS AREAS</span>
                <h2 class="about-section-heading">
                    Turning Vision into <span class="text-orange">Meaningful Action.</span>
                </h2>
                <p class="about-section-subhead">
                    We work towards our mission through focused initiatives that ensure every child receives the right guidance, opportunities and environment to grow.
                </p>
            </div>

            <div class="vision-focus-grid">
                <!-- Focus 1: Strong CBSE Foundation -->
                <div class="vision-focus-card">
                    <div class="vision-focus-icon icon-blue">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <h3 class="vision-focus-card-title">Strong CBSE Foundation</h3>
                    <p class="vision-focus-card-desc">
                        Conceptual clarity and academic depth.
                    </p>
                </div>

                <!-- Focus 2: Integrated NEET / IIT Foundation -->
                <div class="vision-focus-card">
                    <div class="vision-focus-icon icon-sky">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <h3 class="vision-focus-card-title">Integrated NEET / IIT Foundation</h3>
                    <p class="vision-focus-card-desc">
                        Early and structured preparation.
                    </p>
                </div>

                <!-- Focus 3: Experienced Faculty -->
                <div class="vision-focus-card">
                    <div class="vision-focus-icon icon-indigo">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h3 class="vision-focus-card-title">Experienced Faculty</h3>
                    <p class="vision-focus-card-desc">
                        Mentor-led learning and personal attention.
                    </p>
                </div>

                <!-- Focus 4: Modern Infrastructure -->
                <div class="vision-focus-card">
                    <div class="vision-focus-icon icon-orange">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>
                    <h3 class="vision-focus-card-title">Modern Infrastructure</h3>
                    <p class="vision-focus-card-desc">
                        Safe, spacious and well-equipped campus.
                    </p>
                </div>

                <!-- Focus 5: Value-Based Education -->
                <div class="vision-focus-card">
                    <div class="vision-focus-icon icon-rose">
                        <i class="fa-solid fa-heart"></i>
                    </div>
                    <h3 class="vision-focus-card-title">Value-Based Education</h3>
                    <p class="vision-focus-card-desc">
                        Building integrity, empathy and leadership.
                    </p>
                </div>

                <!-- Focus 6: Co-Curricular Opportunities -->
                <div class="vision-focus-card">
                    <div class="vision-focus-icon icon-amber">
                        <i class="fa-solid fa-palette"></i>
                    </div>
                    <h3 class="vision-focus-card-title">Co-Curricular Opportunities</h3>
                    <p class="vision-focus-card-desc">
                        Sports, arts, clubs and life skills.
                    </p>
                </div>

                <!-- Focus 7: Career & Life Readiness -->
                <div class="vision-focus-card">
                    <div class="vision-focus-icon icon-purple">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>
                    <h3 class="vision-focus-card-title">Career &amp; Life Readiness</h3>
                    <p class="vision-focus-card-desc">
                        Guidance for competitive exams and beyond.
                    </p>
                </div>

                <!-- Focus 8: Supportive Environment -->
                <div class="vision-focus-card">
                    <div class="vision-focus-icon icon-yellow">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>
                    <h3 class="vision-focus-card-title">Supportive Environment</h3>
                    <p class="vision-focus-card-desc">
                        Where every child feels safe, valued and inspired.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         5. CTA BANNER SECTION: Be a Part of the Advaita Journey
         ========================================================================= -->
    <section class="staff-join-section">
        <!-- Background Shapes -->
        <div class="shape-one"></div>
        <div class="shape-two"></div>
        <div class="shape-three"></div>

        <!-- Center Content -->
        <div class="banner-content-center">
            <div class="copy-center">
                <div class="eyebrow">{{ $content['cta_eyebrow'] ?? '— TOGETHER TOWARDS A BRIGHTER TOMORROW —' }}</div>
                <h2 class="headline">
                    {{ $content['cta_headline'] ?? 'Be a Part of the Advaita Journey' }}
                </h2>
                <p class="subtext">
                    {{ $content['cta_subtext'] ?? 'Give your child the right start with strong academics, values and endless opportunities.' }}
                </p>
                <div class="buttons">
                    <a href="{{ route('home') }}#admissions" class="staff-btn-orange">
                        <span>Book a Campus Visit</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="{{ route('home') }}#contact" class="staff-btn-outline">
                        <span>Enquire Now</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Dots Pattern on Right before students -->
        <div class="dot-pattern"></div>

        <!-- Students Image on Right -->
        <div class="students">
            <img src="{{ asset($content['cta_image'] ?? 'assets/images/about-cta-students-trio.png') }}" alt="Advaita Students" loading="lazy">
        </div>
    </section>

</main>
@endsection
