@extends('layouts.app')

@section('title', "Gallery - Advaita School of Excellence | Moments That Matter")

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/gallery.css') }}?v={{ file_exists(public_path('assets/css/gallery.css')) ? filemtime(public_path('assets/css/gallery.css')) : '1.0' }}">
<style>
.adv-gal-centered-header {
    text-align: center;
    padding: 32px 24px 20px;
    background: linear-gradient(180deg, #EEF6FC 0%, #FFFFFF 100%);
}
.adv-gal-centered-header .adv-gal-breadcrumb {
    justify-content: center;
    margin-bottom: 10px;
}
.adv-gal-centered-title {
    font-size: clamp(2rem, 3.6vw, 2.75rem);
    font-weight: 800;
    color: #083B7A;
    margin: 6px 0 8px;
}
.adv-gal-centered-sub {
    max-width: 680px;
    margin: 0 auto;
    color: #475569;
    font-size: 1rem;
    line-height: 1.6;
}
.adv-gal-collage-section {
    padding: 18px 24px 36px;
    background: #FFFFFF;
    overflow: hidden;
}
.adv-gal-collage-grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    gap: 16px;
    align-items: center;
}
.adv-gal-collage-item {
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 12px 26px rgba(8, 59, 122, 0.12);
    border: 4px solid #FFFFFF;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    background: #F1F5F9;
}
.adv-gal-collage-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.adv-gal-collage-item:hover {
    transform: rotate(0deg) scale(1.03) !important;
    box-shadow: 0 18px 34px rgba(8, 59, 122, 0.2);
    z-index: 3;
}
.collage-1 { grid-column: span 3; height: 210px; transform: rotate(-2.5deg); }
.collage-2 { grid-column: span 3; height: 245px; transform: rotate(1.8deg) translateY(-6px); }
.collage-3 { grid-column: span 3; height: 200px; transform: rotate(-1.5deg) translateY(6px); }
.collage-4 { grid-column: span 3; height: 235px; transform: rotate(2.4deg); }
.collage-5 { grid-column: span 4; height: 215px; transform: rotate(1.4deg); }
.collage-6 { grid-column: span 4; height: 230px; transform: rotate(-1.8deg) translateY(-4px); }
.collage-7 { grid-column: span 4; height: 210px; transform: rotate(2deg); }

@media (max-width: 991px) {
    .adv-gal-collage-grid { grid-template-columns: repeat(6, 1fr); gap: 12px; }
    .collage-1, .collage-2, .collage-3, .collage-4 { grid-column: span 3; height: 180px; }
    .collage-5, .collage-6, .collage-7 { grid-column: span 2; height: 165px; }
}
@media (max-width: 600px) {
    .adv-gal-collage-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
    .collage-1, .collage-2, .collage-3, .collage-4, .collage-5, .collage-6 { grid-column: span 1; height: 145px; transform: rotate(0deg); }
    .collage-7 { grid-column: span 2; height: 160px; transform: rotate(0deg); }
}
</style>
@endsection

@section('content')
<main id="main" class="main-content-wrapper adv-gallery-page-wrapper">

    <!-- =========================================================================
         1. CENTERED TOP HEADING & ANGLED STUDENT ACTIVITY COLLAGE
         ========================================================================= -->
    <section class="adv-gal-centered-header">
        <div class="adv-gal-container">
            <nav class="adv-gal-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span class="sep"><i class="fa-solid fa-chevron-right"></i></span>
                <span class="current">Gallery</span>
            </nav>

            <span class="adv-gal-eyebrow">MOMENTS THAT MATTER</span>
            <h1 class="adv-gal-centered-title">Gallery &amp; <span class="adv-gal-accent-text">Campus Life</span></h1>
            <p class="adv-gal-centered-sub">
                A glimpse into our vibrant journey — moments of curiosity, sports, cultural celebrations, and joyful learning at Advaita School of Excellence.
            </p>
        </div>
    </section>

    <section class="adv-gal-collage-section" aria-label="Student Activities Photo Collage">
        <div class="adv-gal-collage-grid">
            <div class="adv-gal-collage-item collage-1">
                <img src="{{ asset('assets/images/gallery/gallery-art-circle-kids.jpg') }}" alt="Students in creative art activity" loading="eager">
            </div>
            <div class="adv-gal-collage-item collage-2">
                <img src="{{ asset('assets/images/gallery/gallery-classroom-learning.jpg') }}" alt="Interactive classroom learning" loading="eager">
            </div>
            <div class="adv-gal-collage-item collage-3">
                <img src="{{ asset('assets/images/gallery/science-exhibition.jpg') }}" alt="Student science exhibition project" loading="eager">
            </div>
            <div class="adv-gal-collage-item collage-4">
                <img src="{{ asset('assets/images/gallery/gallery-football-match-sprint.jpg') }}" alt="Students playing football on campus" loading="eager">
            </div>
            <div class="adv-gal-collage-item collage-5">
                <img src="{{ asset('assets/images/gallery/gallery-school-band.jpg') }}" alt="School marching band performance" loading="lazy">
            </div>
            <div class="adv-gal-collage-item collage-6">
                <img src="{{ asset('assets/images/gallery/gallery-parachute-activity.jpg') }}" alt="Outdoor team parachute activity" loading="lazy">
            </div>
            <div class="adv-gal-collage-item collage-7">
                <img src="{{ asset('assets/images/gallery/gallery-splash-pool-fun.jpg') }}" alt="Pre-primary splash pool fun" loading="lazy">
            </div>
        </div>
    </section>

    <!-- =========================================================================
         2. CATEGORY FILTER ROW: 9 Rounded Pill Cards
         ========================================================================= -->
    <section class="adv-gal-categories-section">
        <div class="adv-gal-container">
            <div class="adv-gal-filters-scroll" role="tablist" aria-label="Gallery category filter">
                <!-- 1. All Photos -->
                <button type="button" class="adv-gal-cat-btn active" data-category="all" role="tab" aria-selected="true">
                    <div class="cat-icon-badge">
                        <i class="fa-solid fa-camera"></i>
                    </div>
                    <span class="cat-name">All Photos</span>
                </button>

                <!-- 2. Life at Advaita -->
                <button type="button" class="adv-gal-cat-btn" data-category="life-at-advaita" role="tab" aria-selected="false">
                    <div class="cat-icon-badge">
                        <i class="fa-solid fa-school-flag"></i>
                    </div>
                    <span class="cat-name">Life at<br>Advaita</span>
                </button>

                <!-- 3. Campus & Facilities -->
                <button type="button" class="adv-gal-cat-btn" data-category="campus-facilities" role="tab" aria-selected="false">
                    <div class="cat-icon-badge">
                        <i class="fa-solid fa-landmark"></i>
                    </div>
                    <span class="cat-name">Campus &amp;<br>Facilities</span>
                </button>

                <!-- 4. Advaita Kids -->
                <button type="button" class="adv-gal-cat-btn" data-category="advaita-kids" role="tab" aria-selected="false">
                    <div class="cat-icon-badge">
                        <i class="fa-solid fa-child-reaching"></i>
                    </div>
                    <span class="cat-name">Advaita<br>Kids</span>
                </button>

                <!-- 5. Events & Celebrations -->
                <button type="button" class="adv-gal-cat-btn" data-category="events-celebrations" role="tab" aria-selected="false">
                    <div class="cat-icon-badge">
                        <i class="fa-solid fa-cake-candles"></i>
                    </div>
                    <span class="cat-name">Events &amp;<br>Celebrations</span>
                </button>

                <!-- 6. Academics and Science Activities -->
                <button type="button" class="adv-gal-cat-btn" data-category="academics-science" role="tab" aria-selected="false">
                    <div class="cat-icon-badge">
                        <i class="fa-solid fa-flask-vial"></i>
                    </div>
                    <span class="cat-name">Academics &amp;<br>Science</span>
                </button>

                <!-- 7. Educational Tours & Excursions -->
                <button type="button" class="adv-gal-cat-btn" data-category="educational-tours" role="tab" aria-selected="false">
                    <div class="cat-icon-badge">
                        <i class="fa-solid fa-bus-simple"></i>
                    </div>
                    <span class="cat-name">Tours &amp;<br>Excursions</span>
                </button>

                <!-- 8. Sports & Competitions -->
                <button type="button" class="adv-gal-cat-btn" data-category="sports-competitions" role="tab" aria-selected="false">
                    <div class="cat-icon-badge">
                        <i class="fa-solid fa-trophy"></i>
                    </div>
                    <span class="cat-name">Sports &amp;<br>Competitions</span>
                </button>

                <!-- 9. Student Leadership & Achievements -->
                <button type="button" class="adv-gal-cat-btn" data-category="student-leadership" role="tab" aria-selected="false">
                    <div class="cat-icon-badge">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <span class="cat-name">Leadership &amp;<br>Achievements</span>
                </button>

                <!-- 10. Art, Culture & Creativity -->
                <button type="button" class="adv-gal-cat-btn" data-category="art-culture" role="tab" aria-selected="false">
                    <div class="cat-icon-badge">
                        <i class="fa-solid fa-palette"></i>
                    </div>
                    <span class="cat-name">Art, Culture<br>&amp; Creativity</span>
                </button>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         3. SEARCH & SORT TOOLBAR
         ========================================================================= -->
    <section class="adv-gal-toolbar-section">
        <div class="adv-gal-container">
            <div class="adv-gal-toolbar">
                <!-- Search Box -->
                <div class="adv-gal-search-box">
                    <i class="fa-solid fa-magnifying-glass search-icon" aria-hidden="true"></i>
                    <input type="text" id="advGallerySearch" class="adv-gal-search-input" placeholder="Search in gallery..." aria-label="Search gallery albums">
                    <button type="button" id="advSearchClear" class="adv-gal-search-clear" aria-label="Clear search text">&times;</button>
                </div>

                <!-- Sort Dropdown -->
                <div class="adv-gal-sort-box">
                    <i class="fa-solid fa-arrow-down-short-wide sort-lead-icon" aria-hidden="true"></i>
                    <select id="advGallerySort" class="adv-gal-sort-select" aria-label="Sort gallery albums">
                        <option value="latest">Latest First</option>
                        <option value="oldest">Oldest First</option>
                        <option value="photos-desc">Most Photos</option>
                        <option value="title-asc">A to Z</option>
                    </select>
                    <i class="fa-solid fa-chevron-down sort-chevron" aria-hidden="true"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         4. GALLERY GRID: 27 CURATED ALBUM CARDS ACROSS 9 CATEGORIES
         ========================================================================= -->
    <section class="adv-gal-grid-section" id="advGalleryGridSection">
        <div class="adv-gal-container">
            <div class="adv-gal-grid" id="advGalleryGrid">
@forelse($galleryItems as $item)
    @php
        $catSlug = $item->category_slug;
        $themeColor = $item->theme_color;
        $icon = $item->category_icon;
        $captionTitle = $item->caption ?: 'Advaita Campus Photo';
    @endphp
    <article class="adv-gal-card" data-category="{{ $catSlug }}" data-title="{{ $captionTitle }}" data-count="{{ $item->order }}" data-index="{{ $loop->iteration }}">
        <div class="adv-gal-card-thumb">
            <img src="{{ $item->image_url }}" alt="{{ $captionTitle }}" loading="lazy">
            <div class="adv-gal-card-overlay">
                <span class="adv-gal-overlay-view"><i class="fa-solid fa-expand"></i> View Album</span>
            </div>
        </div>
        <div class="adv-gal-card-info">
            <div class="adv-gal-card-meta">
                <div class="adv-gal-card-icon gal-theme-{{ $themeColor }}">
                    <i class="{{ $icon }}"></i>
                </div>
                <div class="adv-gal-card-text">
                    <h3 class="adv-gal-card-title">{{ $captionTitle }}</h3>
                    <span class="adv-gal-card-count">{{ $item->category }}</span>
                </div>
            </div>
            <button type="button" class="adv-gal-card-btn gal-theme-{{ $themeColor }}" aria-label="View {{ $captionTitle }}">
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    </article>
@empty
    <div class="adv-gal-empty-state visible">
        <i class="fa-regular fa-folder-open"></i>
        <h3>No gallery photos found</h3>
        <p>Photos added from the admin panel will appear here.</p>
    </div>
@endforelse
<!-- Empty state when search has 0 results -->
                <div class="adv-gal-empty-state" id="advGalleryEmpty">
                    <i class="fa-regular fa-folder-open"></i>
                    <h3>No gallery albums found</h3>
                    <p>Try searching for a different keyword or selecting another category.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- =========================================================================
         5. PAGINATION BAR
         ========================================================================= -->
    <section class="adv-gal-pagination-section">
        <div class="adv-gal-container">
            <div class="adv-gal-pagination" role="navigation" aria-label="Gallery pagination">
                <button type="button" class="adv-gal-page-btn prev-btn" aria-label="Previous Page">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                <button type="button" class="adv-gal-page-btn active" aria-label="Page 1">1</button>
                <button type="button" class="adv-gal-page-btn" aria-label="Page 2">2</button>
                <button type="button" class="adv-gal-page-btn" aria-label="Page 3">3</button>
                <button type="button" class="adv-gal-page-btn" aria-label="Page 4">4</button>
                <button type="button" class="adv-gal-page-btn" aria-label="Page 5">5</button>
                <button type="button" class="adv-gal-page-btn next-btn" aria-label="Next Page">
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         6. CTA BANNER: "WANT TO SEE MORE?"
         ========================================================================= -->
    <section class="adv-gal-cta-section">
        <div class="adv-gal-container">
            <div class="adv-gal-cta-card">
                <div class="adv-gal-cta-content">
                    <span class="adv-gal-cta-tag">WANT TO SEE MORE?</span>
                    <h2 class="adv-gal-cta-title">
                        Be a part of <span class="adv-gal-cta-highlight">our story.</span>
                    </h2>
                    <p class="adv-gal-cta-desc">
                        Follow us on social media for the latest updates, events and campus highlights.
                    </p>
                </div>

                <div class="adv-gal-cta-actions">
                    <div class="adv-gal-cta-socials" aria-label="Follow us on social media">
                        <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="social-circle fb" title="Facebook" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="social-circle insta" title="Instagram" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="social-circle yt" title="YouTube" aria-label="YouTube">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                        <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="social-circle in" title="LinkedIn" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    </div>

                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="adv-gal-cta-btn">
                        <span>Follow Us</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Decorative Paper Airplane Doodle -->
                <div class="adv-gal-cta-doodle" aria-hidden="true">
                    <svg viewBox="0 0 74 62" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M72.5 1.5L1.5 32.5L28.5 44.5L59.5 12.5L34.5 47.5L55.5 59.5L72.5 1.5Z" stroke="#2563EB" stroke-width="2.2" stroke-linejoin="round" stroke-dasharray="3 2" fill="none"/>
                        <path d="M28.5 44.5V58.5L36.5 48.5" stroke="#2563EB" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 56 C2 52 -2 40 4 32 C10 24 22 28 20 38" stroke="#93C5FD" stroke-width="1.8" stroke-dasharray="3 3" fill="none"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

</main>

<!-- =========================================================================
     7. FULLSCREEN LIGHTBOX MODAL
     ========================================================================= -->
<div class="adv-gal-lightbox-backdrop" id="advGalleryLightbox" role="dialog" aria-modal="true" aria-label="Photo Lightbox">
    <div class="adv-gal-lightbox-header">
        <div class="adv-gal-lightbox-title-box">
            <h3 class="adv-gal-lightbox-title" id="advLightboxTitle">Album Title</h3>
            <span class="adv-gal-lightbox-counter" id="advLightboxCounter">1 / 1</span>
        </div>
        <div class="adv-gal-lightbox-controls">
            <button type="button" class="adv-gal-lightbox-btn" id="advLightboxClose" aria-label="Close Lightbox">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>

    <div class="adv-gal-lightbox-stage">
        <button type="button" class="adv-gal-lightbox-nav prev" id="advLightboxPrev" aria-label="Previous Image">
            <i class="fa-solid fa-chevron-left"></i>
        </button>

        <div class="adv-gal-lightbox-img-wrap">
            <img src="" alt="" class="adv-gal-lightbox-img" id="advLightboxImg">
        </div>

        <button type="button" class="adv-gal-lightbox-nav next" id="advLightboxNext" aria-label="Next Image">
            <i class="fa-solid fa-chevron-right"></i>
        </button>
    </div>

    <div class="adv-gal-lightbox-thumbs" id="advLightboxThumbs">
        <!-- Dynamically populated thumbnail strip -->
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/gallery.js') }}?v={{ file_exists(public_path('assets/js/gallery.js')) ? filemtime(public_path('assets/js/gallery.js')) : '1.0' }}"></script>
@endsection
