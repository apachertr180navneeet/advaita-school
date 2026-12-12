@extends('layouts.app')

@section('title', "Campus Facilities & Infrastructure - Advaita School of Excellence, Parbhani | 10,000 Sq. Mtr. Campus")
@section('meta_description', $seo['description'] ?? 'Explore verified facilities at Advaita School of Excellence across our 10,000 sq. mtr. campus, featuring 25 smart classrooms, robotics and science laboratories, green sports lawns, library, and 24x7 security.')
@section('meta_keywords', $seo['keywords'] ?? 'School facilities Parbhani, robotics lab, smart classes, sports ground, library, campus infrastructure, 10000 sq mtr campus')

@section('styles')
<style>
.fac-direct-header {
    background: linear-gradient(180deg, #EEF6FC 0%, #FFFFFF 100%);
    padding: 28px 24px 20px;
    border-bottom: 1px solid #E2E8F0;
}
.fac-direct-inner {
    max-width: 1200px;
    margin: 0 auto;
}
.fac-direct-title {
    font-size: clamp(1.8rem, 3.2vw, 2.5rem);
    font-weight: 800;
    color: #083B7A;
    margin: 8px 0 10px;
    line-height: 1.18;
}
.fac-direct-desc {
    max-width: 760px;
    color: #475569;
    font-size: 1rem;
    line-height: 1.6;
    margin: 0 0 18px;
}
.fac-carousel {
    position: relative;
    width: 100%;
    height: 100%;
    overflow: hidden;
}
.fac-carousel-track {
    display: flex;
    width: 100%;
    height: 100%;
    transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
}
.fac-carousel-slide {
    min-width: 100%;
    height: 100%;
}
.fac-carousel-dots {
    position: absolute;
    bottom: 10px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 6px;
    z-index: 4;
    background: rgba(15, 23, 42, 0.42);
    padding: 4px 8px;
    border-radius: 999px;
}
.fac-carousel-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    border: none;
    padding: 0;
    background: rgba(255, 255, 255, 0.5);
    cursor: pointer;
    transition: background 0.2s, transform 0.2s;
}
.fac-carousel-dot.active {
    background: #F37021;
    transform: scale(1.2);
}
.fac-carousel-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 30px;
    height: 30px;
    border-radius: 50%;
    border: none;
    background: rgba(15, 23, 42, 0.55);
    color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.78rem;
    cursor: pointer;
    z-index: 4;
    opacity: 0;
    transition: opacity 0.2s, background 0.2s;
}
.facility-card:hover .fac-carousel-nav,
.fac-carousel-nav:focus {
    opacity: 1;
}
.fac-carousel-nav:hover {
    background: #F37021;
}
.fac-carousel-prev { left: 10px; }
.fac-carousel-next { right: 10px; }
</style>
@endsection

@section('content')
<main id="main" class="main-content-wrapper facilities-page-wrapper">

    <!-- Direct Smart Campus Header (No Oversized Hero Clutter) -->
    <section class="fac-direct-header">
        <div class="fac-direct-inner">
            <nav class="admission-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span class="sep"><i class="fa-solid fa-chevron-right"></i></span>
                <span class="active">Facilities</span>
            </nav>

            <div class="admission-eyebrow" style="margin-top: 8px;">
                <i class="fa-solid fa-building-columns text-orange me-1"></i>
                {{ $content['hero_badge'] ?? 'OUR CAMPUS' }}
            </div>

            <h1 class="fac-direct-title">
                {{ $content['hero_title'] ?? 'An Inspiring Smart Campus' }}
            </h1>

            <p class="fac-direct-desc">
                {{ $content['hero_desc'] ?? 'Our campus is thoughtfully designed to provide a safe, modern and inspiring environment where every child can learn, explore and excel across 10,000 sq. mtrs. of dedicated infrastructure.' }}
            </p>
        </div>
    </section>

    <!-- Main Container -->
    <div class="facilities-container" id="campus-infrastructure" style="padding-top: 24px;">

        <!-- =========================================================================
             2. VERIFIED INFRASTRUCTURE METRICS STRIP
             ========================================================================= -->
        <div class="facilities-metrics-strip-wrap" style="margin-top: 0;">
            <div class="facilities-metrics-strip">
                <div class="fac-metric-card">
                    <div class="fac-metric-icon orange" aria-hidden="true">
                        <i class="fa-solid fa-mountain-city"></i>
                    </div>
                    <div class="fac-metric-info">
                        <strong class="fac-metric-strong">10,000 m²</strong>
                        <span class="fac-metric-sub">Campus Land Area</span>
                    </div>
                </div>

                <div class="fac-metric-card">
                    <div class="fac-metric-icon blue" aria-hidden="true">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </div>
                    <div class="fac-metric-info">
                        <strong class="fac-metric-strong">{{ $content['classrooms_count'] ?? '25 Smart Classrooms' }}</strong>
                        <span class="fac-metric-sub">Interactive Learning</span>
                    </div>
                </div>

                <div class="fac-metric-card">
                    <div class="fac-metric-icon pink" aria-hidden="true">
                        <i class="fa-solid fa-flask-vial"></i>
                    </div>
                    <div class="fac-metric-info">
                        <strong class="fac-metric-strong">Dedicated Science,</strong>
                        <span class="fac-metric-sub">Math &amp; Tech Labs</span>
                    </div>
                </div>

                <div class="fac-metric-card">
                    <div class="fac-metric-icon green" aria-hidden="true">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div class="fac-metric-info">
                        <strong class="fac-metric-strong">24/7 CCTV &amp;</strong>
                        <span class="fac-metric-sub">Verified Transport</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- =========================================================================
             3. INFRASTRUCTURE CLASSIFICATION STRIP (Operational vs Planned)
             ========================================================================= -->
        <div class="infrastructure-classification-card">
            <div class="infra-active-body">
                <div class="infra-active-badges">
                    <span class="infra-badge-primary">CURRENT OPERATIONAL INFRASTRUCTURE</span>
                    <span class="infra-badge-compliance">CBSE COMPLIANCE</span>
                    @if(isset($content['campus_area']))
                        <span class="infra-badge-compliance" style="background: #f0fdf4; color: #15803d; border-color: #bbf7d0;">
                            <i class="fa-solid fa-check me-1"></i> {{ $content['campus_area'] }}
                        </span>
                    @endif
                </div>
                <p class="infra-active-text">
                    <strong>Active Campus:</strong> 10,000 Sq. Mtrs. land area near Sanmati Campus, Jintur Road, Parbhani, housing 25 smart classrooms (47.08 m² each), Composite Science Lab (56 m²), Math Activity Lab (47 m²), Computer Lab (56 m²), Green Sports Lawns, Multi-Purpose Assembly Hall, and 24/7 CCTV surveillance.
                </p>
            </div>

            <div class="infra-expansion-box">
                <div class="infra-expansion-tag">
                    <span class="status-pulse" style="width: 8px; height: 8px; background: #F37021; border-radius: 50%; display: inline-block;"></span>
                    <span>Planned Expansion</span>
                </div>
                <span class="infra-expansion-sub">Upcoming dedicated Pre-Primary Wing &amp; Innovation Hub</span>
            </div>
        </div>

        <!-- =========================================================================
             4. SECTION HEADER
             ========================================================================= -->
        <div class="facilities-section-header">
            <span class="section-header-pill">
                <i class="fa-solid fa-landmark text-orange me-1"></i>
                {{ $content['section_pill'] ?? 'Campus Infrastructure & Amenities' }}
            </span>
            <h2 class="facilities-section-title">
                {{ $content['section_title'] ?? 'Spaces That' }}
                <span class="highlight-serif">{{ $content['section_title_highlight'] ?? 'Inspire' }}</span>
                {{ $content['section_title_suffix'] ?? 'Every Day.' }}
            </h2>
            <p class="facilities-section-desc">
                {{ $content['section_desc'] ?? 'From technology-enabled learning to outdoor physical fitness, every facility at Advaita School of Excellence is verified and maintained to high educational and safety benchmarks.' }}
            </p>
        </div>

        <!-- =========================================================================
             5. VERIFIED 15 PREMIER FACILITY CARDS GRID
             ========================================================================= -->
        <div class="facilities-grid">
            @foreach($facilityCards as $card)
            @php
                $cardImages = $card['images'] ?? [$card['image'] ?? 'assets/images/fac-library.jpg'];
            @endphp
            <div class="facility-card">
                <div class="facility-thumb-wrap">
                    <div class="fac-carousel" data-fac-carousel>
                        <div class="fac-carousel-track">
                            @foreach($cardImages as $imgPath)
                                @php
                                    $imgUrl = (str_starts_with($imgPath, 'http://') || str_starts_with($imgPath, 'https://'))
                                        ? $imgPath
                                        : asset(ltrim($imgPath, '/'));
                                @endphp
                                <div class="fac-carousel-slide">
                                    <img src="{{ $imgUrl }}" alt="{{ $card['title'] }} at Advaita" class="facility-thumb-img" loading="lazy">
                                </div>
                            @endforeach
                        </div>
                        @if(count($cardImages) > 1)
                            <button type="button" class="fac-carousel-nav fac-carousel-prev" aria-label="Previous photo">
                                <i class="fa-solid fa-chevron-left"></i>
                            </button>
                            <button type="button" class="fac-carousel-nav fac-carousel-next" aria-label="Next photo">
                                <i class="fa-solid fa-chevron-right"></i>
                            </button>
                            <div class="fac-carousel-dots">
                                @foreach($cardImages as $dotIdx => $unused)
                                    <button type="button" class="fac-carousel-dot {{ $dotIdx === 0 ? 'active' : '' }}" data-slide-to="{{ $dotIdx }}" aria-label="Slide {{ $dotIdx + 1 }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="facility-badge-overlay">
                        <i class="{{ $card['icon'] }}"></i>
                        <span>{{ $card['badge'] }}</span>
                    </div>
                </div>
                <div class="facility-card-body">
                    <div class="facility-meta-row">
                        <span class="facility-tag-pill" style="{{ $card['tag_style'] }}">{{ $card['tag'] }}</span>
                        <span class="facility-spec-text">{{ $card['spec'] }}</span>
                    </div>
                    <h3 class="facility-card-title">{{ $card['title'] }}</h3>
                    <p class="facility-card-desc">{{ $card['desc'] }}</p>
                    <a href="{{ $card['url'] }}" class="facility-card-link-btn">
                        <span>{{ $card['btn'] }}</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- =========================================================================
             6. PRE-FOOTER CAMPUS TOUR CONVERSION BANNER
             ========================================================================= -->
        <section class="secondary-helpline-card" id="campus-tour-cta">
            <div class="sec-helpline-content">
                <span class="sec-helpline-eyebrow">
                    <i class="fa-solid fa-sparkles"></i> EXPERIENCE IT YOURSELF
                </span>
                <h2>{{ $content['cta_headline'] ?? 'Take a Campus Tour.' }}</h2>
                <p>{{ $content['cta_desc'] ?? 'Visit our campus and explore the facilities that make learning at Advaita a truly enriching experience across 10,000 sq. mtrs. of dedicated infrastructure.' }}</p>

                <div class="sec-contact-chips">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\Setting::get('site_phone_primary', '+91 9689898973')) }}" class="sec-contact-chip">
                        <i class="fa-solid fa-phone"></i>
                        <span>{{ \App\Models\Setting::get('site_phone_primary', '+91 9689898973') }}</span>
                    </a>
                    <a href="mailto:{{ \App\Models\Setting::get('site_email_primary', 'principal.advaita2019@gmail.com') }}" class="sec-contact-chip">
                        <i class="fa-solid fa-envelope"></i>
                        <span>{{ \App\Models\Setting::get('site_email_primary', 'principal.advaita2019@gmail.com') }}</span>
                    </a>
                    <span class="sec-contact-chip">
                        <i class="fa-regular fa-clock"></i>
                        <span>{{ str_replace([':00', ' | '], ['', ': '], \App\Models\Setting::get('site_school_hours', 'Mon – Sat: 8 AM – 3 PM')) }}</span>
                    </span>
                    <a href="{{ route('contact') }}#campus-map" class="sec-contact-chip">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Gangakhed Rd, Parbhani</span>
                    </a>
                </div>
            </div>

            <div class="sec-helpline-actions">
                <a href="{{ route('contact') }}" class="btn-sec-cta-primary">
                    <span>Schedule a Campus Visit</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="{{ route('contact') }}#campus-map" class="btn-sec-cta-fee">
                    <i class="fa-solid fa-location-dot"></i>
                    <span>View on Map</span>
                </a>
                <a href="{{ route('online-registration') }}" class="btn-sec-cta-call">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Apply for Admission</span>
                </a>
            </div>
        </section>

    </div><!-- /.facilities-container -->

</main>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-fac-carousel]').forEach(function (carousel, idx) {
        const track = carousel.querySelector('.fac-carousel-track');
        const slides = carousel.querySelectorAll('.fac-carousel-slide');
        const dots = carousel.querySelectorAll('.fac-carousel-dot');
        const prevBtn = carousel.querySelector('.fac-carousel-prev');
        const nextBtn = carousel.querySelector('.fac-carousel-next');

        if (!track || slides.length <= 1) {
            return;
        }

        let current = 0;
        let timer = null;

        function goTo(index) {
            current = (index + slides.length) % slides.length;
            track.style.transform = 'translateX(-' + (current * 100) + '%)';
            dots.forEach(function (d, i) {
                d.classList.toggle('active', i === current);
            });
        }

        function startAuto() {
            stopAuto();
            timer = setInterval(function () {
                goTo(current + 1);
            }, 3500 + (idx % 4) * 350);
        }

        function stopAuto() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                goTo(current - 1);
                startAuto();
            });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                goTo(current + 1);
                startAuto();
            });
        }
        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                const target = parseInt(dot.getAttribute('data-slide-to') || '0', 10);
                goTo(target);
                startAuto();
            });
        });

        carousel.addEventListener('mouseenter', stopAuto);
        carousel.addEventListener('mouseleave', startAuto);
        startAuto();
    });
});
</script>
@endsection
