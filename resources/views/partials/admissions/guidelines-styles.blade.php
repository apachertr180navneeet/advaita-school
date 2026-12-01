<style>
/* ==========================================================================
   Admission Guidelines Page - Clean Responsive Stylesheet
   Desktop (>= 992px), Tablet (768px - 991px), Mobile (<= 767px)
   ========================================================================== */

/* 0. Root Overflow & Base Utilities */
html,
body {
    overflow-x: clip;
    max-width: 100%;
}

.admission-page-wrapper {
    overflow-x: clip;
    max-width: 100%;
    width: 100%;
    box-sizing: border-box;
    background: #ffffff;
}

.admission-page-wrapper *,
.admission-page-wrapper *::before,
.admission-page-wrapper *::after {
    box-sizing: border-box;
}

.admission-page-wrapper section[id] {
    scroll-margin-top: 76px;
}

/* Utility Classes */
.admission-page-wrapper .bg-light-alt { background-color: #f8fafc !important; }
.admission-page-wrapper .text-orange { color: #F37021 !important; }
.admission-page-wrapper .text-navy   { color: #083B7A !important; }
.admission-page-wrapper .text-purple { color: #7c3aed !important; }
.admission-page-wrapper .text-green  { color: #16a34a !important; }
.admission-page-wrapper .text-blue   { color: #0284c7 !important; }
.admission-page-wrapper .text-center { text-align: center; }

.admission-page-wrapper .d-flex { display: flex; }
.admission-page-wrapper .align-items-center { align-items: center; }
.admission-page-wrapper .flex-wrap { flex-wrap: wrap; }
.admission-page-wrapper .gap-12 { gap: 12px; }

.admission-page-wrapper .mt-1  { margin-top: 4px; }
.admission-page-wrapper .mt-2  { margin-top: 8px; }
.admission-page-wrapper .mt-12 { margin-top: 12px; }
.admission-page-wrapper .mt-20 { margin-top: 20px; }
.admission-page-wrapper .mt-30 { margin-top: 30px; }
.admission-page-wrapper .mt-40 { margin-top: 40px; }
.admission-page-wrapper .mb-0  { margin-bottom: 0; }
.admission-page-wrapper .mb-2  { margin-bottom: 8px; }
.admission-page-wrapper .px-2  { padding-left: 8px; padding-right: 8px; }
.admission-page-wrapper .me-1  { margin-right: 6px; }
.admission-page-wrapper .me-2  { margin-right: 10px; }
.admission-page-wrapper .me-3  { margin-right: 14px; }

.admission-page-wrapper .d-md-none {
    display: block;
}
@media (min-width: 768px) {
    .admission-page-wrapper .d-md-none {
        display: none !important;
    }
}

/* ==========================================================================
   1. Hero Section (Desktop >= 992px)
   ========================================================================== */
.admission-page-wrapper .admission-hero-section {
    padding: 20px 0 12px !important;
    background: transparent !important;
}

.admission-page-wrapper .admission-hero-canvas {
    min-height: 460px !important;
    display: flex !important;
    align-items: stretch !important;
    justify-content: flex-start !important;
    text-align: left !important;
    border-radius: 24px !important;
    background: linear-gradient(135deg, #EEF6FC 0%, #F5F9FE 55%, #FFFFFF 100%) !important;
    border: 1.5px solid #dbeafe !important;
    box-shadow: 0 10px 30px rgba(8, 59, 122, 0.06) !important;
    position: relative !important;
    overflow: hidden !important;
    width: 100% !important;
    margin: 0 auto 24px !important;
    padding: 0 !important;
}

.admission-page-wrapper .admission-hero-bg-visual {
    position: absolute !important;
    top: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    left: auto !important;
    width: 56% !important;
    height: 100% !important;
    z-index: 1 !important;
    overflow: hidden !important;
    display: block !important;
    opacity: 1 !important;
}

.admission-page-wrapper .admission-hero-bg-img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    object-position: center 25% !important;
    display: block !important;
    filter: none !important;
    mask-image: none !important;
    -webkit-mask-image: none !important;
}

.admission-page-wrapper .admission-hero-wave-overlay {
    display: block !important;
    position: absolute !important;
    inset: 0 !important;
    width: 100% !important;
    height: 100% !important;
    z-index: 2 !important;
    pointer-events: none !important;
}

.admission-page-wrapper .admission-hero-wave-overlay svg {
    width: 100% !important;
    height: 100% !important;
    display: block !important;
}

.admission-page-wrapper .admission-hero-script-tag {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    position: absolute !important;
    top: 20px !important;
    right: clamp(20px, 3vw, 40px) !important;
    z-index: 5 !important;
    background: rgba(255, 255, 255, 0.94) !important;
    backdrop-filter: blur(10px) !important;
    border: 1px solid rgba(8, 59, 122, 0.15) !important;
    border-radius: 16px !important;
    padding: 8px 18px 10px !important;
    box-shadow: 0 8px 24px rgba(8, 59, 122, 0.12) !important;
    text-align: center !important;
    transform: rotate(2deg) !important;
    pointer-events: none !important;
}

.admission-page-wrapper .admission-hero-script-tag .script-title {
    font-family: var(--adv-font-script, 'Caveat', cursive) !important;
    font-size: clamp(1.35rem, 1.9vw, 1.75rem) !important;
    font-weight: 700 !important;
    color: #083B7A !important;
    line-height: 1.05 !important;
    letter-spacing: 0.3px !important;
    text-align: center !important;
    white-space: normal !important;
}

.admission-page-wrapper .admission-hero-script-tag .script-underline {
    width: clamp(75px, 8vw, 100px) !important;
    height: 12px !important;
    margin-top: 3px !important;
}

.admission-page-wrapper .admission-hero-left-panel {
    position: relative !important;
    z-index: 4 !important;
    width: 50% !important;
    max-width: 600px !important;
    padding: clamp(32px, 4vw, 48px) clamp(28px, 3.5vw, 44px) !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    justify-content: center !important;
    text-align: left !important;
    margin: 0 !important;
}

.admission-page-wrapper .admission-hero-content-inner {
    width: 100% !important;
    max-width: 100% !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    text-align: left !important;
    margin: 0 !important;
}

.admission-page-wrapper .admission-breadcrumb {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    flex-wrap: wrap !important;
    text-align: left !important;
    margin: 0 0 14px 0 !important;
    gap: 8px !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    color: #64748b !important;
}

.admission-page-wrapper .admission-breadcrumb a {
    color: #475569 !important;
    text-decoration: none !important;
}

.admission-page-wrapper .admission-breadcrumb a:hover {
    color: #F37021 !important;
}

.admission-page-wrapper .admission-breadcrumb .active {
    color: #083B7A !important;
    font-weight: 700 !important;
}

.admission-page-wrapper .admission-eyebrow {
    display: inline-block !important;
    text-align: left !important;
    margin: 0 0 12px 0 !important;
    font-size: 11.5px !important;
    font-weight: 800 !important;
    letter-spacing: 1px !important;
    text-transform: uppercase !important;
    color: #ea580c !important;
    background: #fff7ed !important;
    border: 1px solid #fed7aa !important;
    padding: 5px 14px !important;
    border-radius: 999px !important;
}

.admission-page-wrapper .admission-hero-title {
    font-family: var(--adv-font-sans, "Plus Jakarta Sans", "Outfit", sans-serif) !important;
    font-size: clamp(2rem, 3vw, 2.75rem) !important;
    font-weight: 800 !important;
    line-height: 1.16 !important;
    color: #083B7A !important;
    margin: 0 0 14px 0 !important;
    text-align: left !important;
}

.admission-page-wrapper .admission-hero-title .highlight-serif {
    font-family: var(--adv-font-serif, "Fraunces", Georgia, serif) !important;
    font-style: italic !important;
    color: #F37021 !important;
    font-weight: 600 !important;
}

.admission-page-wrapper .admission-hero-desc {
    font-size: 1rem !important;
    line-height: 1.65 !important;
    color: #475569 !important;
    margin: 0 0 22px 0 !important;
    text-align: left !important;
    max-width: 540px !important;
}

.admission-page-wrapper .hero-action-buttons {
    display: flex !important;
    flex-direction: row !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: flex-start !important;
    gap: 10px !important;
    margin: 0 !important;
    width: 100% !important;
    text-align: left !important;
}

.admission-page-wrapper .hero-action-buttons .admission-btn-primary {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    padding: 11px 20px !important;
    border-radius: 999px !important;
    background: linear-gradient(135deg, #F37021 0%, #ea580c 100%) !important;
    color: #ffffff !important;
    border: none !important;
    font-size: 13.5px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    box-shadow: 0 4px 14px rgba(243, 112, 33, 0.3) !important;
    transition: all 0.2s ease !important;
    width: auto !important;
    min-width: 0 !important;
    height: auto !important;
}

.admission-page-wrapper .hero-action-buttons .admission-btn-primary:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 20px rgba(243, 112, 33, 0.4) !important;
    color: #ffffff !important;
}

.admission-page-wrapper .hero-action-buttons .admission-btn-visit {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    padding: 10px 18px !important;
    border-radius: 999px !important;
    background: #ffffff !important;
    color: #083B7A !important;
    border: 1.5px solid #cbd5e1 !important;
    font-size: 13.5px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    transition: all 0.2s ease !important;
    width: auto !important;
    min-width: 0 !important;
    height: auto !important;
}

.admission-page-wrapper .hero-action-buttons .admission-btn-visit:hover {
    background: #eff6ff !important;
    border-color: #083B7A !important;
    color: #083B7A !important;
    transform: translateY(-2px) !important;
}

/* ==========================================================================
   2. Sticky Subnav Bar
   ========================================================================== */
.admission-page-wrapper .admission-subnav-bar {
    position: sticky !important;
    top: 0 !important;
    z-index: 99 !important;
    width: 100% !important;
    background: rgba(255, 255, 255, 0.96) !important;
    backdrop-filter: blur(12px) !important;
    border-top: 1px solid #e2e8f0 !important;
    border-bottom: 1.5px solid #e2e8f0 !important;
    box-shadow: 0 4px 20px rgba(8, 59, 122, 0.04) !important;
    padding: 10px 0 !important;
}

.admission-page-wrapper .subnav-links-wrap {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-wrap: wrap !important;
    gap: 8px !important;
    padding: 2px 0 !important;
    width: 100% !important;
}

.admission-page-wrapper .subnav-link {
    display: inline-flex !important;
    align-items: center !important;
    gap: 7px !important;
    padding: 8px 14px !important;
    border-radius: 999px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #475569 !important;
    background: #f8fafc !important;
    border: 1px solid #e2e8f0 !important;
    text-decoration: none !important;
    transition: all 0.2s ease !important;
    white-space: nowrap !important;
    flex-shrink: 0 !important;
}

.admission-page-wrapper .subnav-link:hover {
    background: #eff6ff !important;
    color: #083B7A !important;
    border-color: #bfdbfe !important;
}

.admission-page-wrapper .subnav-link.highlight {
    background: linear-gradient(135deg, #083B7A 0%, #05244C 100%) !important;
    color: #ffffff !important;
    border-color: #083B7A !important;
    box-shadow: 0 4px 12px rgba(8, 59, 122, 0.25) !important;
}

/* ==========================================================================
   3. Section Wrappers & Headers
   ========================================================================== */
.admission-page-wrapper .admission-quick-actions-section {
    padding: 56px 0 !important;
}

.admission-page-wrapper .admission-section-wrapper {
    padding: 64px 0 !important;
}

.admission-page-wrapper .section-header-pill {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    text-align: center !important;
    margin: 0 auto 36px !important;
    max-width: 820px !important;
    width: 100% !important;
}

.admission-page-wrapper .section-header-pill .pill-badge {
    font-size: 11px !important;
    font-weight: 800 !important;
    letter-spacing: 1px !important;
    padding: 5px 14px !important;
    border-radius: 999px !important;
    background: #fff7ed !important;
    color: #ea580c !important;
    border: 1px solid #fed7aa !important;
    margin: 0 auto 12px !important;
    display: inline-flex !important;
}

.admission-page-wrapper .section-header-pill .pill-title {
    font-family: var(--adv-font-sans, "Plus Jakarta Sans", "Outfit", sans-serif) !important;
    font-size: clamp(1.65rem, 2.8vw, 2.25rem) !important;
    font-weight: 800 !important;
    color: #083B7A !important;
    margin: 0 auto 10px !important;
    text-align: center !important;
    width: 100% !important;
    line-height: 1.25 !important;
}

.admission-page-wrapper .section-header-pill .pill-subtitle {
    font-size: 15px !important;
    color: #64748b !important;
    line-height: 1.6 !important;
    max-width: 700px !important;
    margin: 0 auto !important;
    text-align: center !important;
    width: 100% !important;
}

/* ==========================================================================
   4. Quick Actions Grid
   ========================================================================== */
.admission-page-wrapper .quick-actions-grid {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 24px !important;
    margin-top: 32px !important;
}

.admission-page-wrapper .qa-card {
    background: #ffffff !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 20px !important;
    padding: 26px 24px !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    justify-content: space-between !important;
    text-align: left !important;
    box-shadow: 0 4px 18px rgba(8, 59, 122, 0.04) !important;
    transition: all 0.25s ease !important;
    min-height: 240px !important;
    min-width: 0 !important;
}

.admission-page-wrapper .qa-card:hover {
    transform: translateY(-4px) !important;
    box-shadow: 0 14px 32px rgba(8, 59, 122, 0.09) !important;
    border-color: #083B7A !important;
}

.admission-page-wrapper .qa-card.highlight-card {
    border-color: #fed7aa !important;
    background: linear-gradient(180deg, #fffaf5 0%, #ffffff 100%) !important;
}

.admission-page-wrapper .qa-card > div:first-child {
    width: 100% !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    text-align: left !important;
}

.admission-page-wrapper .qa-card-header {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    justify-content: space-between !important;
    width: 100% !important;
    margin: 0 0 16px !important;
    gap: 10px !important;
}

.admission-page-wrapper .qa-icon-wrap {
    width: 48px !important;
    height: 48px !important;
    border-radius: 14px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 20px !important;
    margin: 0 !important;
    flex-shrink: 0 !important;
}

.admission-page-wrapper .qa-icon-wrap.navy     { background: #eff6ff !important; color: #083B7A !important; }
.admission-page-wrapper .qa-icon-wrap.orange   { background: #fff7ed !important; color: #ea580c !important; }
.admission-page-wrapper .qa-icon-wrap.green    { background: #ecfdf5 !important; color: #10b981 !important; }
.admission-page-wrapper .qa-icon-wrap.blue     { background: #eff6ff !important; color: #2563eb !important; }
.admission-page-wrapper .qa-icon-wrap.purple   { background: #f5f3ff !important; color: #7c3aed !important; }
.admission-page-wrapper .qa-icon-wrap.teal     { background: #f0fdfa !important; color: #0d9488 !important; }
.admission-page-wrapper .qa-icon-wrap.whatsapp { background: #22c55e !important; color: #ffffff !important; }

.admission-page-wrapper .qa-badge {
    font-size: 11.5px !important;
    font-weight: 700 !important;
    padding: 4px 10px !important;
    border-radius: 8px !important;
    margin: 0 !important;
    display: inline-flex !important;
    white-space: nowrap !important;
}

.admission-page-wrapper .qa-badge.navy   { background: #eff6ff !important; color: #083B7A !important; border: 1px solid #dbeafe !important; }
.admission-page-wrapper .qa-badge.orange { background: #fff7ed !important; color: #c2410c !important; border: 1px solid #fed7aa !important; }
.admission-page-wrapper .qa-badge.green  { background: #dcfce7 !important; color: #166534 !important; border: 1px solid #bbf7d0 !important; }

.admission-page-wrapper .qa-card-body {
    text-align: left !important;
    width: 100% !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
}

.admission-page-wrapper .qa-card-title {
    text-align: left !important;
    width: 100% !important;
    font-size: 17px !important;
    font-weight: 800 !important;
    color: #083B7A !important;
    margin: 0 0 6px !important;
    line-height: 1.35 !important;
}

.admission-page-wrapper .qa-card-desc {
    text-align: left !important;
    width: 100% !important;
    font-size: 13.5px !important;
    color: #64748b !important;
    line-height: 1.55 !important;
    margin: 0 !important;
}

.admission-page-wrapper .qa-card-meta {
    display: flex !important;
    align-items: flex-start !important;
    justify-content: flex-start !important;
    text-align: left !important;
    gap: 8px !important;
    margin-top: 12px !important;
    font-size: 13px !important;
    color: #475569 !important;
    line-height: 1.45 !important;
}

.admission-page-wrapper .qa-card-meta i {
    margin-top: 3px !important;
    flex-shrink: 0 !important;
}

.admission-page-wrapper .qa-card-footer {
    width: 100% !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: stretch !important;
    margin-top: 18px !important;
    gap: 8px !important;
}

.admission-page-wrapper .btn-qa-action {
    height: 42px !important;
    border-radius: 10px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px !important;
    text-decoration: none !important;
    transition: all 0.2s ease !important;
    width: 100% !important;
    padding: 0 14px !important;
}

.admission-page-wrapper .btn-qa-action.primary {
    background: #083B7A !important;
    color: #ffffff !important;
    border: 1.5px solid #083B7A !important;
}

.admission-page-wrapper .btn-qa-action.primary:hover {
    background: #05244C !important;
    color: #ffffff !important;
}

.admission-page-wrapper .btn-qa-action.orange {
    background: linear-gradient(135deg, #F37021 0%, #ea580c 100%) !important;
    color: #ffffff !important;
    border: none !important;
    box-shadow: 0 4px 12px rgba(243, 112, 33, 0.25) !important;
}

.admission-page-wrapper .btn-qa-action.orange:hover {
    transform: translateY(-1px) !important;
    box-shadow: 0 6px 16px rgba(243, 112, 33, 0.35) !important;
    color: #ffffff !important;
}

.admission-page-wrapper .btn-qa-action.outline {
    background: #ffffff !important;
    color: #083B7A !important;
    border: 1.5px solid #cbd5e1 !important;
}

.admission-page-wrapper .btn-qa-action.outline:hover {
    background: #eff6ff !important;
    border-color: #083B7A !important;
    color: #083B7A !important;
}

.admission-page-wrapper .qa-dual-buttons {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 10px !important;
    width: 100% !important;
}

/* WhatsApp Banner */
.admission-page-wrapper .qa-card.qa-card-banner {
    grid-column: 1 / -1 !important;
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    justify-content: space-between !important;
    text-align: left !important;
    padding: 24px 32px !important;
    background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%) !important;
    border: 1.5px solid #86efac !important;
    border-radius: 20px !important;
    min-height: auto !important;
}

.admission-page-wrapper .qa-card.qa-card-banner > div:first-child,
.admission-page-wrapper .qa-banner-content {
    width: auto !important;
    max-width: none !important;
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    justify-content: flex-start !important;
    text-align: left !important;
    gap: 20px !important;
    margin: 0 !important;
    flex: 1 1 auto !important;
}

.admission-page-wrapper .qa-banner-content .qa-icon-wrap.whatsapp {
    width: 56px !important;
    height: 56px !important;
    min-width: 56px !important;
    border-radius: 16px !important;
    font-size: 28px !important;
}

.admission-page-wrapper .qa-banner-text {
    text-align: left !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    justify-content: center !important;
    flex: 1 1 auto !important;
    margin: 0 !important;
}

.admission-page-wrapper .qa-banner-title-row {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    justify-content: flex-start !important;
    gap: 12px !important;
    margin-bottom: 4px !important;
    flex-wrap: wrap !important;
}

.admission-page-wrapper .qa-banner-text .qa-card-title {
    width: auto !important;
    font-size: 18px !important;
    font-weight: 800 !important;
    color: #166534 !important;
    margin: 0 !important;
}

.admission-page-wrapper .qa-banner-text .qa-card-desc {
    max-width: 680px !important;
    margin: 4px 0 0 0 !important;
}

.admission-page-wrapper .qa-banner-action {
    margin: 0 0 0 24px !important;
    flex-shrink: 0 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
}

.admission-page-wrapper .btn-qa-action.whatsapp {
    background: #16a34a !important;
    color: #ffffff !important;
    border: none !important;
    height: 46px !important;
    padding: 0 26px !important;
    border-radius: 12px !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    box-shadow: 0 4px 15px rgba(22, 163, 74, 0.3) !important;
    white-space: nowrap !important;
    width: auto !important;
}

.admission-page-wrapper .btn-qa-action.whatsapp:hover {
    background: #15803d !important;
    color: #ffffff !important;
    transform: translateY(-2px) !important;
}

/* ==========================================================================
   5. Section A: Cutoff Banner, Age Matrix Table & Phased Schedule
   ========================================================================== */
.admission-page-wrapper .guidelines-cutoff-banner {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    justify-content: space-between !important;
    text-align: left !important;
    gap: 28px !important;
    padding: 28px 36px !important;
    border-radius: 20px !important;
    background: linear-gradient(135deg, #083B7A 0%, #05244C 100%) !important;
    color: #ffffff !important;
    box-shadow: 0 12px 36px rgba(8, 59, 122, 0.18) !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    position: relative !important;
    overflow: hidden !important;
}

.admission-page-wrapper .cutoff-icon-wrap {
    width: 64px !important;
    height: 64px !important;
    border-radius: 18px !important;
    background: rgba(255, 255, 255, 0.12) !important;
    font-size: 28px !important;
    color: #F37021 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
}

.admission-page-wrapper .cutoff-content {
    text-align: left !important;
    flex: 1 !important;
}

.admission-page-wrapper .cutoff-title {
    font-size: 20px !important;
    font-weight: 800 !important;
    color: #ffffff !important;
    margin-bottom: 6px !important;
}

.admission-page-wrapper .cutoff-desc {
    font-size: 14px !important;
    color: #cbd5e1 !important;
    line-height: 1.55 !important;
    margin: 0 !important;
}

.admission-page-wrapper .cutoff-badge {
    background: linear-gradient(135deg, #F37021 0%, #ea580c 100%) !important;
    color: #ffffff !important;
    padding: 14px 26px !important;
    border-radius: 14px !important;
    text-align: center !important;
    flex-shrink: 0 !important;
    box-shadow: 0 6px 20px rgba(243, 112, 33, 0.4) !important;
    border: 1px solid rgba(255, 255, 255, 0.3) !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    gap: 2px !important;
}

.admission-page-wrapper .cutoff-badge span {
    font-size: 10.5px !important;
    font-weight: 700 !important;
    letter-spacing: 0.8px !important;
    opacity: 0.9 !important;
}

.admission-page-wrapper .cutoff-badge strong {
    font-size: 20px !important;
    font-weight: 900 !important;
}

.admission-page-wrapper .guidelines-table-card {
    background: #ffffff !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 20px !important;
    overflow: hidden !important;
    box-shadow: 0 8px 30px rgba(8, 59, 122, 0.05) !important;
    margin-top: 30px !important;
}

.admission-page-wrapper .guidelines-table-header {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    justify-content: space-between !important;
    text-align: left !important;
    padding: 22px 30px !important;
    background: #f8fafc !important;
    border-bottom: 1.5px solid #e2e8f0 !important;
    gap: 16px !important;
}

.admission-page-wrapper .guidelines-table-title {
    font-size: 19px !important;
    font-weight: 800 !important;
    color: #083B7A !important;
    margin: 0 0 4px !important;
}

.admission-page-wrapper .guidelines-table-subtitle {
    font-size: 13.5px !important;
    color: #64748b !important;
    margin: 0 !important;
}

.admission-page-wrapper .btn-guidelines-sm {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px !important;
    padding: 9px 18px !important;
    border-radius: 10px !important;
    background: #ffffff !important;
    color: #083B7A !important;
    border: 1.5px solid #cbd5e1 !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    transition: all 0.2s ease !important;
}

.admission-page-wrapper .btn-guidelines-sm:hover {
    background: #eff6ff !important;
    border-color: #083B7A !important;
    color: #083B7A !important;
}

.admission-page-wrapper .btn-guidelines-primary {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px !important;
    padding: 9px 20px !important;
    border-radius: 10px !important;
    background: linear-gradient(135deg, #F37021 0%, #ea580c 100%) !important;
    color: #ffffff !important;
    border: none !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    box-shadow: 0 4px 12px rgba(243, 112, 33, 0.25) !important;
    transition: all 0.2s ease !important;
}

.admission-page-wrapper .btn-guidelines-primary:hover {
    transform: translateY(-1px) !important;
    color: #ffffff !important;
}

.admission-page-wrapper .table-responsive {
    width: 100% !important;
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch !important;
    display: block !important;
}

.admission-page-wrapper .guidelines-custom-table {
    width: 100% !important;
    border-collapse: collapse !important;
    margin: 0 !important;
}

.admission-page-wrapper .guidelines-custom-table th {
    text-align: left !important;
    background: linear-gradient(135deg, #083B7A 0%, #062854 100%) !important;
    color: #ffffff !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    padding: 15px 22px !important;
    letter-spacing: 0.4px !important;
    text-transform: uppercase !important;
}

.admission-page-wrapper .guidelines-custom-table td {
    text-align: left !important;
    padding: 18px 22px !important;
    border-bottom: 1px solid #f1f5f9 !important;
    vertical-align: middle !important;
}

.admission-page-wrapper .guidelines-custom-table tbody tr:nth-child(even) {
    background: #fafcff !important;
}

.admission-page-wrapper .guidelines-custom-table tbody tr:hover {
    background: #eff6ff !important;
}

.admission-page-wrapper .class-cell-badge {
    display: inline-block !important;
    background: #eff6ff !important;
    border: 1px solid #bfdbfe !important;
    color: #083B7A !important;
    font-size: 14px !important;
    font-weight: 800 !important;
    padding: 6px 14px !important;
    border-radius: 10px !important;
    white-space: nowrap !important;
}

.admission-page-wrapper .age-eligibility-highlight {
    display: flex !important;
    align-items: flex-start !important;
    gap: 10px !important;
    font-size: 14.5px !important;
    font-weight: 700 !important;
    color: #0f172a !important;
    line-height: 1.45 !important;
}

.admission-page-wrapper .age-eligibility-highlight i {
    flex-shrink: 0 !important;
    margin-top: 3px !important;
    font-size: 15px !important;
    color: #16a34a !important;
}

.admission-page-wrapper .regulation-cell {
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    gap: 6px !important;
}

.admission-page-wrapper .schedule-tag {
    display: inline-flex !important;
    align-items: center !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    padding: 4px 12px !important;
    border-radius: 999px !important;
}

.admission-page-wrapper .schedule-tag.phased {
    background: #fff7ed !important;
    color: #c2410c !important;
    border: 1px solid #fed7aa !important;
}

.admission-page-wrapper .schedule-tag.active {
    background: #ecfdf5 !important;
    color: #047857 !important;
    border: 1px solid #a7f3d0 !important;
}

.admission-page-wrapper .notes-text {
    font-size: 13px !important;
    color: #64748b !important;
    line-height: 1.5 !important;
}

/* Phased Implementation Schedule */
.admission-page-wrapper .phased-schedule-box {
    background: #ffffff !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 20px !important;
    padding: 32px 36px !important;
    box-shadow: 0 6px 25px rgba(8, 59, 122, 0.04) !important;
    margin-top: 30px !important;
}

.admission-page-wrapper .phased-box-header {
    text-align: left !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    margin-bottom: 24px !important;
}

.admission-page-wrapper .phased-badge {
    margin: 0 0 8px !important;
    background: #fff7ed !important;
    color: #ea580c !important;
    border: 1px solid #fed7aa !important;
    font-size: 11px !important;
    font-weight: 800 !important;
    padding: 4px 12px !important;
    border-radius: 6px !important;
}

.admission-page-wrapper .phased-box-title {
    font-size: 21px !important;
    font-weight: 800 !important;
    color: #083B7A !important;
    margin: 0 0 6px !important;
}

.admission-page-wrapper .phased-box-desc {
    font-size: 14px !important;
    color: #64748b !important;
    margin: 0 !important;
    max-width: 650px !important;
}

.admission-page-wrapper .phased-cards-grid {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    gap: 20px !important;
    margin-bottom: 24px !important;
}

.admission-page-wrapper .phased-step-card {
    background: #f8fafc !important;
    border: 1.5px solid #e2e8f0 !important;
    border-top: 4px solid #F37021 !important;
    border-radius: 16px !important;
    padding: 22px 20px !important;
    position: relative !important;
    text-align: left !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    transition: all 0.25s ease !important;
    min-width: 0 !important;
}

.admission-page-wrapper .phased-step-card:hover {
    transform: translateY(-3px) !important;
    border-color: #F37021 !important;
    background: #ffffff !important;
    box-shadow: 0 10px 25px rgba(8, 59, 122, 0.08) !important;
}

.admission-page-wrapper .phase-number {
    position: absolute !important;
    top: 16px !important;
    right: 18px !important;
    font-size: 13px !important;
    font-weight: 900 !important;
    color: #083B7A !important;
    background: #eff6ff !important;
    padding: 2px 8px !important;
    border-radius: 6px !important;
}

.admission-page-wrapper .phase-grade {
    font-size: 18px !important;
    font-weight: 800 !important;
    color: #083B7A !important;
    margin-bottom: 6px !important;
    padding-right: 40px !important;
}

.admission-page-wrapper .phase-year {
    font-size: 13.5px !important;
    font-weight: 700 !important;
    color: #F37021 !important;
    margin-bottom: 10px !important;
}

.admission-page-wrapper .phase-status {
    font-size: 12px !important;
    color: #64748b !important;
    font-weight: 600 !important;
    display: flex !important;
    align-items: center !important;
}

.admission-page-wrapper .guidelines-disclaimer-card {
    background: #fffbeb !important;
    border: 1.5px solid #fde68a !important;
    border-radius: 14px !important;
    padding: 18px 22px !important;
    display: flex !important;
    flex-direction: row !important;
    align-items: flex-start !important;
    text-align: left !important;
    gap: 16px !important;
}

.admission-page-wrapper .disclaimer-icon {
    font-size: 22px !important;
    color: #d97706 !important;
    flex-shrink: 0 !important;
    margin-top: 2px !important;
}

.admission-page-wrapper .disclaimer-text {
    font-size: 13.5px !important;
    color: #92400e !important;
    line-height: 1.55 !important;
}

/* ==========================================================================
   6. Section B: Documents Required Checklist
   ========================================================================== */
.admission-page-wrapper .docs-checklist-container {
    background: #ffffff !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 20px !important;
    padding: 36px 40px !important;
    box-shadow: 0 8px 30px rgba(8, 59, 122, 0.05) !important;
}

.admission-page-wrapper .docs-header-bar {
    display: flex !important;
    flex-direction: row !important;
    justify-content: space-between !important;
    align-items: center !important;
    text-align: left !important;
    border-bottom: 1.5px solid #f1f5f9 !important;
    padding-bottom: 22px !important;
    margin-bottom: 26px !important;
    gap: 18px !important;
    flex-wrap: wrap !important;
}

.admission-page-wrapper .docs-header-left {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    gap: 16px !important;
}

.admission-page-wrapper .docs-header-icon-wrap {
    flex-shrink: 0 !important;
}

.admission-page-wrapper .docs-header-title {
    font-size: 20px !important;
    font-weight: 800 !important;
    color: #083B7A !important;
    margin: 0 0 4px !important;
}

.admission-page-wrapper .docs-header-sub {
    font-size: 13.5px !important;
    color: #64748b !important;
    margin: 0 !important;
}

.admission-page-wrapper .docs-header-actions {
    display: flex !important;
    gap: 12px !important;
    align-items: center !important;
    flex-wrap: wrap !important;
}

.admission-page-wrapper .docs-list-grid {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 18px !important;
    margin-bottom: 24px !important;
}

.admission-page-wrapper .doc-item-card {
    background: #f8fafc !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 16px !important;
    padding: 20px 22px !important;
    display: flex !important;
    flex-direction: row !important;
    align-items: flex-start !important;
    justify-content: flex-start !important;
    text-align: left !important;
    gap: 16px !important;
    position: relative !important;
    transition: all 0.25s ease !important;
    min-width: 0 !important;
}

.admission-page-wrapper .doc-item-card:hover {
    background: #ffffff !important;
    border-color: #083B7A !important;
    box-shadow: 0 8px 25px rgba(8, 59, 122, 0.08) !important;
    transform: translateY(-2px) !important;
}

.admission-page-wrapper .doc-item-number {
    width: 32px !important;
    height: 32px !important;
    border-radius: 10px !important;
    background: #083B7A !important;
    color: #ffffff !important;
    font-size: 13px !important;
    font-weight: 800 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
}

.admission-page-wrapper .doc-item-icon {
    width: 42px !important;
    height: 42px !important;
    border-radius: 12px !important;
    background: #fff7ed !important;
    color: #F37021 !important;
    font-size: 19px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
}

.admission-page-wrapper .doc-item-content {
    flex: 1 !important;
    text-align: left !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    min-width: 0 !important;
}

.admission-page-wrapper .doc-item-top {
    display: flex !important;
    flex-direction: row !important;
    justify-content: space-between !important;
    align-items: flex-start !important;
    width: 100% !important;
    margin-bottom: 6px !important;
    gap: 10px !important;
    flex-wrap: wrap !important;
}

.admission-page-wrapper .doc-item-title {
    font-size: 15.5px !important;
    font-weight: 800 !important;
    color: #083B7A !important;
    margin: 0 !important;
    line-height: 1.35 !important;
}

.admission-page-wrapper .doc-item-badge {
    background: #eff6ff !important;
    color: #1e40af !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    padding: 3px 9px !important;
    border-radius: 6px !important;
    flex-shrink: 0 !important;
    white-space: nowrap !important;
    border: 1px solid #dbeafe !important;
}

.admission-page-wrapper .doc-item-desc {
    font-size: 13px !important;
    color: #64748b !important;
    line-height: 1.5 !important;
    margin: 0 !important;
}

.admission-page-wrapper .docs-verification-notice {
    background: #eff6ff !important;
    border: none !important;
    border-left: 5px solid #083B7A !important;
    border-radius: 0 14px 14px 0 !important;
    padding: 16px 24px !important;
    font-size: 14px !important;
    color: #1e293b !important;
    line-height: 1.55 !important;
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    text-align: left !important;
    gap: 14px !important;
}

.admission-page-wrapper .docs-verification-notice i {
    font-size: 22px !important;
    color: #ea580c !important;
    flex-shrink: 0 !important;
}

/* ==========================================================================
   7. Section C: 5-Step Procedure Sequence & CTA Banner
   ========================================================================== */
.admission-page-wrapper .procedure-sequence-wrapper {
    display: flex !important;
    flex-direction: column !important;
    gap: 18px !important;
    position: relative !important;
}

.admission-page-wrapper .procedure-sequence-wrapper::before {
    display: block !important;
    content: '' !important;
    position: absolute !important;
    top: 40px !important;
    bottom: 40px !important;
    left: 36px !important;
    width: 3px !important;
    background: linear-gradient(180deg, #F37021 0%, #083B7A 100%) !important;
    z-index: 0 !important;
    border-radius: 99px !important;
}

.admission-page-wrapper .procedure-sequence-item {
    display: flex !important;
    flex-direction: row !important;
    align-items: stretch !important;
    text-align: left !important;
    gap: 24px !important;
    position: relative !important;
    z-index: 1 !important;
    width: 100% !important;
}

.admission-page-wrapper .procedure-step-badge {
    width: 76px !important;
    min-width: 76px !important;
    min-height: 76px !important;
    background: linear-gradient(135deg, #083B7A 0%, #05244C 100%) !important;
    color: #ffffff !important;
    border-radius: 18px !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 14px 10px !important;
    flex-shrink: 0 !important;
    text-align: center !important;
    border: 2px solid #ffffff !important;
    box-shadow: 0 6px 20px rgba(8, 59, 122, 0.22) !important;
}

.admission-page-wrapper .procedure-step-badge span {
    font-size: 10px !important;
    font-weight: 800 !important;
    letter-spacing: 0.8px !important;
    opacity: 0.85 !important;
    display: block !important;
}

.admission-page-wrapper .procedure-step-badge strong {
    font-size: 24px !important;
    font-weight: 900 !important;
    display: block !important;
}

.admission-page-wrapper .procedure-card {
    flex: 1 !important;
    background: #ffffff !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 20px !important;
    padding: 24px 28px !important;
    display: flex !important;
    flex-direction: row !important;
    align-items: flex-start !important;
    text-align: left !important;
    gap: 20px !important;
    box-shadow: 0 4px 18px rgba(8, 59, 122, 0.04) !important;
    transition: all 0.25s ease !important;
    min-width: 0 !important;
}

.admission-page-wrapper .procedure-card:hover {
    border-color: #F37021 !important;
    box-shadow: 0 8px 25px rgba(8, 59, 122, 0.08) !important;
    transform: translateY(-2px) !important;
}

.admission-page-wrapper .procedure-card-icon {
    width: 50px !important;
    height: 50px !important;
    border-radius: 14px !important;
    background: #fff7ed !important;
    color: #ea580c !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 22px !important;
    flex-shrink: 0 !important;
}

.admission-page-wrapper .procedure-card-body {
    flex: 1 !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    min-width: 0 !important;
}

.admission-page-wrapper .procedure-card-title {
    font-size: 17.5px !important;
    font-weight: 800 !important;
    color: #083B7A !important;
    margin: 0 0 6px !important;
    width: 100% !important;
}

.admission-page-wrapper .procedure-card-desc {
    font-size: 14px !important;
    color: #475569 !important;
    line-height: 1.55 !important;
    margin: 0 !important;
    width: 100% !important;
}

.admission-page-wrapper .btn-step-action {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px !important;
    background: #083B7A !important;
    color: #ffffff !important;
    padding: 9px 20px !important;
    border-radius: 10px !important;
    font-size: 13.5px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    transition: all 0.2s ease !important;
    margin: 12px 0 0 !important;
}

.admission-page-wrapper .btn-step-action:hover {
    background: #0c4d9e !important;
    color: #ffffff !important;
}

.admission-page-wrapper .btn-step-action.secondary {
    background: #f1f5f9 !important;
    color: #083B7A !important;
    border: 1px solid #cbd5e1 !important;
}

.admission-page-wrapper .btn-step-action.secondary:hover {
    background: #e2e8f0 !important;
    color: #083B7A !important;
}

.admission-page-wrapper .procedure-cta-banner {
    background: linear-gradient(135deg, #083B7A 0%, #05244C 100%) !important;
    border-radius: 22px !important;
    padding: 36px 44px !important;
    color: #ffffff !important;
    display: flex !important;
    flex-direction: row !important;
    justify-content: space-between !important;
    align-items: center !important;
    text-align: left !important;
    gap: 24px !important;
    box-shadow: 0 12px 36px rgba(8, 59, 122, 0.2) !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    margin-top: 40px !important;
}

.admission-page-wrapper .cta-banner-content {
    flex: 1 !important;
}

.admission-page-wrapper .cta-banner-eyebrow {
    font-size: 11px !important;
    font-weight: 800 !important;
    letter-spacing: 0.8px !important;
    color: #fdbb2d !important;
    display: block !important;
    margin: 0 0 6px !important;
}

.admission-page-wrapper .cta-banner-title {
    font-size: 24px !important;
    font-weight: 900 !important;
    color: #ffffff !important;
    margin: 0 0 6px !important;
}

.admission-page-wrapper .cta-banner-desc {
    font-size: 14px !important;
    color: #cbd5e1 !important;
    margin: 0 !important;
}

.admission-page-wrapper .cta-banner-buttons {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    gap: 12px !important;
    flex-shrink: 0 !important;
    flex-wrap: wrap !important;
}

.admission-page-wrapper .btn-cta-main {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    padding: 13px 24px !important;
    border-radius: 12px !important;
    background: linear-gradient(135deg, #F37021 0%, #ea580c 100%) !important;
    color: #ffffff !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    box-shadow: 0 6px 20px rgba(243, 112, 33, 0.35) !important;
    transition: all 0.2s ease !important;
}

.admission-page-wrapper .btn-cta-main:hover {
    transform: translateY(-2px) !important;
    color: #ffffff !important;
}

.admission-page-wrapper .btn-cta-alt {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    padding: 12px 22px !important;
    border-radius: 12px !important;
    background: rgba(255, 255, 255, 0.12) !important;
    color: #ffffff !important;
    border: 1.5px solid rgba(255, 255, 255, 0.3) !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    transition: all 0.2s ease !important;
}

.admission-page-wrapper .btn-cta-alt:hover {
    background: rgba(255, 255, 255, 0.22) !important;
    color: #ffffff !important;
}

/* ==========================================================================
   8. Section D: Class Eligibility & CBSE Rules
   ========================================================================== */
.admission-page-wrapper .class-eligibility-grid {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 22px !important;
}

.admission-page-wrapper .eligibility-card {
    background: #ffffff !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 20px !important;
    padding: 26px !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between !important;
    text-align: left !important;
    box-shadow: 0 6px 20px rgba(8, 59, 122, 0.04) !important;
    transition: all 0.25s ease !important;
    min-width: 0 !important;
}

.admission-page-wrapper .eligibility-card:hover {
    transform: translateY(-3px) !important;
    box-shadow: 0 10px 30px rgba(8, 59, 122, 0.09) !important;
}

.admission-page-wrapper .eligibility-card.restricted-card {
    border-color: #fca5a5 !important;
    background: linear-gradient(180deg, #fff5f5 0%, #ffffff 100%) !important;
}

.admission-page-wrapper .eligibility-card-header {
    display: flex !important;
    flex-direction: row !important;
    align-items: flex-start !important;
    gap: 14px !important;
    margin-bottom: 14px !important;
}

.admission-page-wrapper .eligibility-icon-wrap {
    width: 46px !important;
    height: 46px !important;
    border-radius: 14px !important;
    background: #eff6ff !important;
    color: #083B7A !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 20px !important;
    flex-shrink: 0 !important;
}

.admission-page-wrapper .restricted-card .eligibility-icon-wrap {
    background: #fee2e2 !important;
    color: #dc2626 !important;
}

.admission-page-wrapper .eligibility-grade-badge {
    display: inline-block !important;
    background: #083B7A !important;
    color: #ffffff !important;
    font-size: 11.5px !important;
    font-weight: 800 !important;
    padding: 3px 10px !important;
    border-radius: 6px !important;
    margin: 0 0 6px !important;
}

.admission-page-wrapper .restricted-card .eligibility-grade-badge {
    background: #dc2626 !important;
}

.admission-page-wrapper .eligibility-rule-title {
    font-size: 16px !important;
    font-weight: 800 !important;
    color: #0f172a !important;
    margin: 0 !important;
    line-height: 1.35 !important;
}

.admission-page-wrapper .eligibility-detail-text {
    font-size: 13.5px !important;
    color: #475569 !important;
    line-height: 1.55 !important;
    margin: 0 0 18px !important;
}

.admission-page-wrapper .eligibility-card-footer {
    border-top: 1px solid #f1f5f9 !important;
    padding-top: 14px !important;
    width: 100% !important;
}

.admission-page-wrapper .cbse-warning-tag {
    font-size: 12.5px !important;
    font-weight: 700 !important;
    color: #b91c1c !important;
    background: #fef2f2 !important;
    padding: 8px 12px !important;
    border-radius: 8px !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

.admission-page-wrapper .cbse-ok-tag {
    font-size: 12.5px !important;
    font-weight: 700 !important;
    color: #15803d !important;
    background: #f0fdf4 !important;
    padding: 8px 12px !important;
    border-radius: 8px !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

/* ==========================================================================
   9. Section E: Important Instructions
   ========================================================================== */
.admission-page-wrapper .important-instructions-card {
    background: #ffffff !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 22px !important;
    padding: 36px 40px !important;
    box-shadow: 0 8px 30px rgba(8, 59, 122, 0.05) !important;
}

.admission-page-wrapper .instructions-header {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    gap: 16px !important;
    border-bottom: 1.5px solid #f1f5f9 !important;
    padding-bottom: 20px !important;
    margin-bottom: 24px !important;
}

.admission-page-wrapper .instructions-title {
    font-size: 20px !important;
    font-weight: 800 !important;
    color: #083B7A !important;
    margin: 0 0 4px !important;
}

.admission-page-wrapper .instructions-subtitle {
    font-size: 13.5px !important;
    color: #64748b !important;
    margin: 0 !important;
}

.admission-page-wrapper .instructions-list {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 16px !important;
    margin-bottom: 24px !important;
}

.admission-page-wrapper .instruction-item {
    display: flex !important;
    flex-direction: row !important;
    align-items: flex-start !important;
    gap: 14px !important;
    background: #f8fafc !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 14px !important;
    padding: 18px 20px !important;
    transition: all 0.25s ease !important;
}

.admission-page-wrapper .instruction-item:hover {
    background: #ffffff !important;
    border-color: #083B7A !important;
    box-shadow: 0 6px 20px rgba(8, 59, 122, 0.06) !important;
    transform: translateY(-2px) !important;
}

.admission-page-wrapper .instruction-icon {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
    margin-top: 2px !important;
}

.admission-page-wrapper .instruction-text {
    font-size: 14px !important;
    color: #1e293b !important;
    line-height: 1.5 !important;
    font-weight: 600 !important;
    flex: 1 !important;
}

.admission-page-wrapper .instructions-footer-note {
    background: #eff6ff !important;
    padding: 14px 20px !important;
    border-radius: 12px !important;
    font-size: 13.5px !important;
    color: #083B7A !important;
    font-weight: 600 !important;
    border: 1px solid #dbeafe !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

/* ==========================================================================
   10. Counsellor Helpline Desk
   ========================================================================== */
.admission-page-wrapper .admission-helpline-section {
    padding: 56px 0 0 !important;
    background: #f8fafc !important;
}

.admission-page-wrapper .helpline-card {
    background: linear-gradient(135deg, #083B7A 0%, #05244C 100%) !important;
    border-radius: 24px !important;
    padding: 44px 48px !important;
    color: #ffffff !important;
    display: grid !important;
    grid-template-columns: 1.25fr 0.85fr !important;
    gap: 40px !important;
    align-items: center !important;
    box-shadow: 0 16px 45px rgba(8, 59, 122, 0.22) !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
}

.admission-page-wrapper .helpline-left {
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    text-align: left !important;
}

.admission-page-wrapper .helpline-eyebrow {
    font-size: 11px !important;
    font-weight: 800 !important;
    letter-spacing: 0.8px !important;
    color: #fdbb2d !important;
    display: block !important;
    margin: 0 0 8px !important;
}

.admission-page-wrapper .helpline-title {
    font-size: 26px !important;
    font-weight: 900 !important;
    color: #ffffff !important;
    margin: 0 0 12px !important;
}

.admission-page-wrapper .helpline-desc {
    font-size: 14px !important;
    color: #cbd5e1 !important;
    line-height: 1.6 !important;
    margin: 0 0 22px !important;
}

.admission-page-wrapper .helpline-meta-list {
    display: flex !important;
    flex-direction: column !important;
    gap: 12px !important;
    width: 100% !important;
}

.admission-page-wrapper .meta-item {
    display: flex !important;
    align-items: flex-start !important;
    gap: 12px !important;
    font-size: 14px !important;
    color: #ffffff !important;
    line-height: 1.45 !important;
}

.admission-page-wrapper .meta-item i {
    width: 20px !important;
    min-width: 20px !important;
    text-align: center !important;
    flex-shrink: 0 !important;
    margin-top: 3px !important;
    font-size: 14.5px !important;
    color: #F37021 !important;
}

.admission-page-wrapper .meta-item strong {
    color: #fdbb2d !important;
}

.admission-page-wrapper .helpline-buttons-stack {
    display: flex !important;
    flex-direction: column !important;
    align-items: stretch !important;
    width: 100% !important;
    gap: 12px !important;
}

.admission-page-wrapper .btn-helpline-call,
.admission-page-wrapper .btn-helpline-wa,
.admission-page-wrapper .btn-helpline-dir,
.admission-page-wrapper .btn-helpline-pdf {
    width: 100% !important;
    min-height: 48px !important;
    padding: 12px 20px !important;
    font-size: 13.5px !important;
    font-weight: 700 !important;
    border-radius: 12px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    text-align: center !important;
    text-decoration: none !important;
    transition: all 0.25s ease !important;
}

.admission-page-wrapper .btn-helpline-call {
    background: linear-gradient(135deg, #F37021 0%, #ea580c 100%) !important;
    color: #ffffff !important;
    border: none !important;
    box-shadow: 0 4px 15px rgba(243, 112, 33, 0.4) !important;
}

.admission-page-wrapper .btn-helpline-call:hover {
    transform: translateY(-2px) !important;
    color: #ffffff !important;
}

.admission-page-wrapper .btn-helpline-wa {
    background: #22c55e !important;
    color: #ffffff !important;
    border: none !important;
    box-shadow: 0 4px 15px rgba(34, 197, 94, 0.3) !important;
}

.admission-page-wrapper .btn-helpline-wa:hover {
    background: #16a34a !important;
    color: #ffffff !important;
    transform: translateY(-2px) !important;
}

.admission-page-wrapper .btn-helpline-dir {
    background: rgba(255, 255, 255, 0.12) !important;
    color: #ffffff !important;
    border: 1.5px solid rgba(255, 255, 255, 0.3) !important;
}

.admission-page-wrapper .btn-helpline-dir:hover {
    background: rgba(255, 255, 255, 0.22) !important;
    color: #ffffff !important;
    transform: translateY(-2px) !important;
}

.admission-page-wrapper .btn-helpline-pdf {
    background: #ffffff !important;
    color: #083B7A !important;
    border: none !important;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
}

.admission-page-wrapper .btn-helpline-pdf:hover {
    background: #eff6ff !important;
    color: #083B7A !important;
    transform: translateY(-2px) !important;
}

/* ==========================================================================
   TABLET & MOBILE RESPONSIVE (<= 991px)
   ========================================================================== */
@media (max-width: 991px) {
    .admission-page-wrapper .admission-hero-section {
        padding: 16px 0 12px !important;
    }

    .admission-page-wrapper .admission-hero-canvas {
        min-height: auto !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
        border-radius: 20px !important;
        background: linear-gradient(180deg, #EEF6FC 0%, #F5F9FE 60%, #FFFFFF 100%) !important;
        margin: 0 auto 16px !important;
    }

    .admission-page-wrapper .admission-hero-bg-visual,
    .admission-page-wrapper .admission-hero-wave-overlay,
    .admission-page-wrapper .admission-hero-script-tag {
        display: none !important;
    }

    .admission-page-wrapper .admission-hero-left-panel {
        width: 100% !important;
        max-width: 100% !important;
        padding: 28px 20px 32px !important;
        align-items: center !important;
        text-align: center !important;
    }

    .admission-page-wrapper .admission-hero-content-inner {
        align-items: center !important;
        text-align: center !important;
        max-width: 640px !important;
    }

    .admission-page-wrapper .admission-breadcrumb {
        justify-content: center !important;
        font-size: 12px !important;
    }

    .admission-page-wrapper .admission-eyebrow {
        text-align: center !important;
        font-size: 11px !important;
    }

    .admission-page-wrapper .admission-hero-title {
        font-size: clamp(1.65rem, 4.8vw, 2.25rem) !important;
        text-align: center !important;
    }

    .admission-page-wrapper .admission-hero-desc {
        font-size: 0.95rem !important;
        text-align: center !important;
        margin: 0 auto 18px !important;
    }

    .admission-page-wrapper .hero-action-buttons {
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        max-width: 340px !important;
        margin: 8px auto 0 !important;
    }

    .admission-page-wrapper .hero-action-buttons .admission-btn-primary,
    .admission-page-wrapper .hero-action-buttons .admission-btn-visit {
        width: 100% !important;
        height: 44px !important;
        padding: 0 18px !important;
    }

    /* Sticky Subnav on Tablet/Mobile */
    .admission-page-wrapper .admission-subnav-bar {
        padding: 8px 0 !important;
    }

    .admission-page-wrapper .subnav-links-wrap {
        justify-content: flex-start !important;
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
        scrollbar-width: none !important;
        padding: 4px 0 !important;
    }

    .admission-page-wrapper .subnav-links-wrap::-webkit-scrollbar {
        display: none !important;
    }

    /* Sections */
    .admission-page-wrapper .admission-quick-actions-section {
        padding: 36px 0 !important;
    }

    .admission-page-wrapper .admission-section-wrapper {
        padding: 40px 0 !important;
    }

    .admission-page-wrapper .section-header-pill {
        margin-bottom: 26px !important;
    }

    /* Quick Actions: 2 cols on Tablet */
    .admission-page-wrapper .quick-actions-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 16px !important;
        margin-top: 24px !important;
    }

    .admission-page-wrapper .qa-card {
        padding: 20px 16px !important;
        min-height: 220px !important;
    }

    .admission-page-wrapper .qa-dual-buttons {
        grid-template-columns: 1fr !important;
        gap: 8px !important;
    }

    .admission-page-wrapper .qa-card.qa-card-banner {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        padding: 24px 18px !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }

    .admission-page-wrapper .qa-card.qa-card-banner > div:first-child,
    .admission-page-wrapper .qa-banner-content {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        gap: 12px !important;
        margin-bottom: 16px !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        flex: none !important;
        box-sizing: border-box !important;
    }

    .admission-page-wrapper .qa-banner-text {
        align-items: center !important;
        text-align: center !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        flex: none !important;
        box-sizing: border-box !important;
    }

    .admission-page-wrapper .qa-banner-title-row,
    .admission-page-wrapper .qa-banner-text .d-flex {
        flex-direction: column !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
    }

    .admission-page-wrapper .qa-banner-text .qa-card-title,
    .admission-page-wrapper .qa-banner-text .qa-card-desc {
        text-align: center !important;
        width: 100% !important;
        max-width: 100% !important;
        white-space: normal !important;
        word-break: break-word !important;
        overflow-wrap: break-word !important;
    }

    .admission-page-wrapper .qa-banner-action {
        width: 100% !important;
        max-width: 340px !important;
        margin: 0 auto !important;
        justify-content: center !important;
    }

    .admission-page-wrapper .btn-qa-action.whatsapp {
        width: 100% !important;
        white-space: normal !important;
        height: auto !important;
        min-height: 44px !important;
        padding: 10px 16px !important;
    }

    /* Section A */
    .admission-page-wrapper .guidelines-cutoff-banner {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        gap: 14px !important;
        padding: 22px 18px !important;
    }

    .admission-page-wrapper .cutoff-content,
    .admission-page-wrapper .cutoff-title,
    .admission-page-wrapper .cutoff-desc {
        text-align: center !important;
    }

    .admission-page-wrapper .guidelines-table-header {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        padding: 18px 16px !important;
    }

    .admission-page-wrapper .guidelines-custom-table {
        min-width: 600px !important;
    }

    .admission-page-wrapper .guidelines-custom-table th,
    .admission-page-wrapper .guidelines-custom-table td {
        padding: 12px 14px !important;
        font-size: 12.5px !important;
    }

    .admission-page-wrapper .phased-schedule-box {
        padding: 24px 18px !important;
    }

    .admission-page-wrapper .phased-box-header {
        align-items: center !important;
        text-align: center !important;
    }

    .admission-page-wrapper .phased-cards-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 12px !important;
    }

    .admission-page-wrapper .phased-step-card {
        align-items: center !important;
        text-align: center !important;
        padding: 16px 12px !important;
    }

    .admission-page-wrapper .phase-number {
        position: static !important;
        margin-bottom: 6px !important;
    }

    .admission-page-wrapper .phase-grade {
        padding-right: 0 !important;
    }

    .admission-page-wrapper .guidelines-disclaimer-card {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        gap: 8px !important;
    }

    /* Section B */
    .admission-page-wrapper .docs-checklist-container {
        padding: 22px 18px !important;
    }

    .admission-page-wrapper .docs-header-bar {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
    }

    .admission-page-wrapper .docs-header-left {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
    }

    .admission-page-wrapper .docs-header-actions {
        width: 100% !important;
        max-width: 320px !important;
        flex-direction: column !important;
    }

    .admission-page-wrapper .docs-header-actions .btn-guidelines-sm,
    .admission-page-wrapper .docs-header-actions .btn-guidelines-primary {
        width: 100% !important;
    }

    .admission-page-wrapper .docs-list-grid {
        display: flex !important;
        flex-direction: column !important;
        gap: 12px !important;
    }

    .admission-page-wrapper .docs-verification-notice {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        border-left: none !important;
        border-top: 4px solid #083B7A !important;
        border-radius: 14px !important;
    }

    /* Section C */
    .admission-page-wrapper .procedure-sequence-wrapper::before {
        display: none !important;
    }

    .admission-page-wrapper .procedure-sequence-item {
        flex-direction: column !important;
        align-items: center !important;
        gap: 10px !important;
    }

    .admission-page-wrapper .procedure-step-badge {
        flex-direction: row !important;
        gap: 8px !important;
        width: auto !important;
        min-width: 120px !important;
        min-height: auto !important;
        padding: 6px 18px !important;
        border-radius: 999px !important;
    }

    .admission-page-wrapper .procedure-step-badge strong {
        font-size: 16px !important;
    }

    .admission-page-wrapper .procedure-card {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        width: 100% !important;
        padding: 22px 18px !important;
    }

    .admission-page-wrapper .procedure-card-icon {
        margin: 0 auto !important;
    }

    .admission-page-wrapper .procedure-card-body {
        width: 100% !important;
        align-items: center !important;
        text-align: center !important;
    }

    .admission-page-wrapper .procedure-card-title,
    .admission-page-wrapper .procedure-card-desc {
        text-align: center !important;
        width: 100% !important;
    }

    .admission-page-wrapper .procedure-cta-banner {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        padding: 26px 18px !important;
    }

    .admission-page-wrapper .cta-banner-content {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        width: 100% !important;
    }

    .admission-page-wrapper .cta-banner-eyebrow,
    .admission-page-wrapper .cta-banner-title,
    .admission-page-wrapper .cta-banner-desc {
        text-align: center !important;
    }

    .admission-page-wrapper .cta-banner-buttons {
        flex-direction: column !important;
        align-items: center !important;
        width: 100% !important;
        max-width: 320px !important;
        margin: 0 auto !important;
    }

    .admission-page-wrapper .btn-cta-main,
    .admission-page-wrapper .btn-cta-alt {
        width: 100% !important;
        justify-content: center !important;
    }

    /* Section D */
    .admission-page-wrapper .class-eligibility-grid {
        display: flex !important;
        flex-direction: column !important;
        gap: 16px !important;
    }

    .admission-page-wrapper .eligibility-card {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
    }

    .admission-page-wrapper .eligibility-card-header {
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
        gap: 10px !important;
        width: 100% !important;
    }

    .admission-page-wrapper .eligibility-icon-wrap {
        margin: 0 auto !important;
    }

    .admission-page-wrapper .eligibility-grade-badge {
        display: inline-block !important;
        margin: 0 auto 6px !important;
    }

    .admission-page-wrapper .eligibility-rule-title,
    .admission-page-wrapper .eligibility-card-body,
    .admission-page-wrapper .eligibility-detail-text {
        text-align: center !important;
        width: 100% !important;
    }

    .admission-page-wrapper .eligibility-card-footer {
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        width: 100% !important;
    }

    .admission-page-wrapper .cbse-warning-tag,
    .admission-page-wrapper .cbse-ok-tag {
        justify-content: center !important;
        text-align: center !important;
        margin: 0 auto !important;
    }

    /* Section E */
    .admission-page-wrapper .important-instructions-card {
        padding: 24px 18px !important;
    }

    .admission-page-wrapper .instructions-header {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
    }

    .admission-page-wrapper .instructions-header > div:first-child {
        margin: 0 auto !important;
    }

    .admission-page-wrapper .instructions-title,
    .admission-page-wrapper .instructions-subtitle {
        text-align: center !important;
    }

    .admission-page-wrapper .instructions-list {
        display: flex !important;
        flex-direction: column !important;
        gap: 10px !important;
    }

    .admission-page-wrapper .instruction-item {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        gap: 10px !important;
    }

    .admission-page-wrapper .instruction-icon {
        margin: 0 auto !important;
    }

    .admission-page-wrapper .instruction-text {
        text-align: center !important;
        width: 100% !important;
    }

    .admission-page-wrapper .instructions-footer-note {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        gap: 6px !important;
    }

    /* Helpline */
    .admission-page-wrapper .admission-helpline-section {
        padding: 36px 0 0 !important;
    }

    .admission-page-wrapper .helpline-card {
        display: flex !important;
        flex-direction: column !important;
        padding: 28px 20px !important;
        gap: 24px !important;
    }

    .admission-page-wrapper .helpline-left {
        align-items: center !important;
        text-align: center !important;
    }

    .admission-page-wrapper .helpline-meta-list {
        max-width: 380px !important;
        margin: 0 auto !important;
    }

    .admission-page-wrapper .helpline-right {
        max-width: 340px !important;
        margin: 0 auto !important;
        width: 100% !important;
    }
}

/* ==========================================================================
   MOBILE ONLY (<= 767px)
   ========================================================================== */
@media (max-width: 767px) {
    .admission-page-wrapper .quick-actions-grid {
        display: flex !important;
        flex-direction: column !important;
        gap: 14px !important;
        width: 100% !important;
    }

    .admission-page-wrapper .quick-actions-grid .qa-card,
    .admission-page-wrapper .quick-actions-grid .qa-card.qa-card-banner,
    .admission-page-wrapper .qa-card {
        grid-column: auto !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        align-items: center !important;
        text-align: center !important;
        min-height: auto !important;
    }

    .admission-page-wrapper .qa-card > div:first-child,
    .admission-page-wrapper .qa-card-body,
    .admission-page-wrapper .qa-card-meta {
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
    }

    .admission-page-wrapper .qa-card-header {
        flex-direction: column !important;
        align-items: center !important;
        gap: 8px !important;
    }

    .admission-page-wrapper .qa-card-title,
    .admission-page-wrapper .qa-card-desc {
        text-align: center !important;
    }

    .admission-page-wrapper .doc-item-card {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        padding: 18px 16px !important;
    }

    .admission-page-wrapper .doc-item-number {
        position: absolute !important;
        top: 12px !important;
        left: 14px !important;
        width: 26px !important;
        height: 26px !important;
        border-radius: 50% !important;
        font-size: 11px !important;
    }

    .admission-page-wrapper .doc-item-content,
    .admission-page-wrapper .doc-item-top {
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
        width: 100% !important;
    }

    .admission-page-wrapper .doc-item-title,
    .admission-page-wrapper .doc-item-desc,
    .admission-page-wrapper .docs-title,
    .admission-page-wrapper .docs-subtitle,
    .admission-page-wrapper .docs-header-title,
    .admission-page-wrapper .docs-header-sub,
    .admission-page-wrapper .verification-text,
    .admission-page-wrapper .guidelines-table-title,
    .admission-page-wrapper .guidelines-table-subtitle,
    .admission-page-wrapper .cutoff-text,
    .admission-page-wrapper .cutoff-title,
    .admission-page-wrapper .cutoff-desc,
    .admission-page-wrapper .phased-box-title,
    .admission-page-wrapper .phased-box-desc,
    .admission-page-wrapper .phased-title,
    .admission-page-wrapper .phased-desc,
    .admission-page-wrapper .disclaimer-text,
    .admission-page-wrapper .age-table-note,
    .admission-page-wrapper .helpline-eyebrow,
    .admission-page-wrapper .helpline-title,
    .admission-page-wrapper .helpline-desc {
        text-align: center !important;
        width: 100% !important;
    }

    .admission-page-wrapper .guidelines-table-header,
    .admission-page-wrapper .phased-box-header,
    .admission-page-wrapper .guidelines-disclaimer-card {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
    }

    .admission-page-wrapper .phased-badge,
    .admission-page-wrapper .disclaimer-icon,
    .admission-page-wrapper .docs-header-icon-wrap {
        margin-left: auto !important;
        margin-right: auto !important;
    }

    .admission-page-wrapper .doc-item-top {
        flex-direction: column !important;
        gap: 6px !important;
    }

    .admission-page-wrapper .helpline-left,
    .admission-page-wrapper .helpline-meta-list {
        align-items: center !important;
        text-align: center !important;
        width: 100% !important;
    }

    .admission-page-wrapper .helpline-meta-list .meta-item {
        justify-content: center !important;
        text-align: center !important;
    }
}

/* ==========================================================================
   NARROW PHONES (<= 480px)
   ========================================================================== */
@media (max-width: 480px) {
    .admission-page-wrapper .admission-hero-left-panel {
        padding: 22px 14px 26px !important;
    }

    .admission-page-wrapper .qa-card {
        padding: 18px 14px !important;
    }

    .admission-page-wrapper .guidelines-cutoff-banner,
    .admission-page-wrapper .phased-schedule-box,
    .admission-page-wrapper .procedure-card,
    .admission-page-wrapper .helpline-card {
        padding: 18px 14px !important;
    }

    .admission-page-wrapper .phased-cards-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 10px !important;
    }

    .admission-page-wrapper .phase-grade {
        font-size: 14px !important;
    }

    .admission-page-wrapper .phase-year {
        font-size: 11.5px !important;
    }
}
</style>
