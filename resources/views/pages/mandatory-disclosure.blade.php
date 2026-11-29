@extends('layouts.app')

@section('title', "Mandatory Public Disclosure - Advaita School of Excellence, Parbhani | CBSE Compliance")

@section('content')
<main id="main" class="main-content-wrapper disclosure-page-wrapper">

    <!-- =========================================================================
         1. HERO SECTION: Mandatory Public Disclosure
         ========================================================================= -->
    <section class="contact-hero-section">
        <div class="contact-hero-canvas">
            <!-- Background Image & Sky on the Right -->
            <div class="contact-hero-bg-visual" aria-hidden="true">
                <img src="{{ asset($content['hero_image'] ?? 'assets/images/about-hero-building.jpg') }}" alt="Advaita School of Excellence Campus" class="contact-hero-bg-img" loading="eager">
                
                <!-- Floating Script Badge in Sky -->
                <div class="contact-hero-script-tag">
                    <span class="script-title">More<br>Than A School</span>
                    <svg class="script-underline" viewBox="0 0 140 18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M4 10C36 4 98 4 136 12" stroke="#F37021" stroke-width="3.5" stroke-linecap="round"/>
                        <path d="M18 14C48 9 92 8 126 15" stroke="#F37021" stroke-width="2.5" stroke-linecap="round" opacity="0.75"/>
                    </svg>
                </div>
            </div>

            <!-- Full Width Wave Mask Overlay -->
            <div class="contact-hero-wave-overlay" aria-hidden="true">
                <svg viewBox="0 0 1440 480" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="disclosureWaveGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#0284C7"/>
                            <stop offset="50%" stop-color="#38BDF8"/>
                            <stop offset="100%" stop-color="#60A5FA"/>
                        </linearGradient>
                    </defs>
                    <path d="M0,60 C90,60 140,160 140,260 C140,360 85,430 0,450 Z" fill="#E8F4FE" opacity="0.85"/>
                    <path d="M0,0 L615,0 C680,110 720,230 685,330 C655,410 590,455 535,480 L0,480 Z" fill="url(#disclosureWaveGrad)" opacity="0.95"/>
                    <path d="M0,0 L600,0 C665,110 705,230 670,330 C640,410 575,455 520,480 L0,480 Z" fill="#BAE6FD"/>
                    <path d="M0,0 L585,0 C650,110 690,230 655,330 C625,410 560,455 505,480 L0,480 Z" fill="#FFFFFF"/>
                </svg>
            </div>

            <!-- Left Dot Matrix Ambient Decor -->
            <div class="contact-hero-dots-decor" aria-hidden="true"></div>

            <!-- Left Content Panel -->
            <div class="contact-hero-left-panel">
                <div class="contact-hero-content-inner">
                    <!-- Breadcrumbs -->
                    <nav class="contact-breadcrumb" aria-label="Breadcrumb">
                        <a href="{{ route('home') }}">Home</a>
                        <span class="sep"><i class="fa-solid fa-chevron-right"></i></span>
                        <span class="active">Mandatory Public Disclosure</span>
                    </nav>

                    <div class="contact-eyebrow">{{ $content['hero_badge'] ?? 'OUR COMMITMENT' }}</div>

                    <h1 class="contact-hero-title">
                        {{ $content['hero_title'] ?? 'Mandatory Public Disclosure' }}
                    </h1>

                    <p class="contact-hero-desc">
                        {{ $content['hero_desc'] ?? 'In compliance with CBSE guidelines, we provide the following mandatory information to ensure transparency and accuracy.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         2. MAIN ACCORDION SECTIONS (A THROUGH F)
         ========================================================================= -->
    <section class="disclosure-main-section">
        <div class="disclosure-container">
            @if(!($isPublished ?? false))
            <div class="disclosure-draft-notice" style="max-width: 780px; margin: 20px auto 40px; padding: 36px 28px; background: #fff7ed; border: 1.5px solid #fed7aa; border-radius: 20px; text-align: center;">
                <div style="width: 56px; height: 56px; margin: 0 auto 16px; border-radius: 16px; background: #F37021; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                    <i class="fa-solid fa-file-shield"></i>
                </div>
                <span style="display: inline-block; font-size: 0.72rem; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; color: #c2410c; background: #ffedd5; padding: 4px 12px; border-radius: 999px; margin-bottom: 10px;">DRAFT · PENDING DOCUMENT VERIFICATION</span>
                <h2 style="font-size: 1.5rem; font-weight: 800; color: #083B7A; margin-bottom: 12px;">Mandatory Public Disclosure Documents Coming Soon</h2>
                <p style="font-size: 0.95rem; color: #475569; line-height: 1.65; max-width: 620px; margin: 0 auto 22px;">
                    {{ $content['pending_notice'] ?? 'Official CBSE Mandatory Public Disclosure PDF documents are currently under verification and will be published shortly. For any immediate compliance or admission queries, please contact our school office.' }}
                </p>
                <a href="{{ route('contact') }}" class="btn-primary-pill" style="display: inline-flex; align-items: center; gap: 8px; padding: 11px 22px; border-radius: 999px; background: #083B7A; color: #ffffff; font-weight: 700; text-decoration: none;">
                    <i class="fa-solid fa-phone"></i>
                    <span>Contact School Office</span>
                </a>
            </div>
            @else
            <div class="disclosure-accordions-stack">

                <!-- SECTION A: GENERAL INFORMATION -->
                <div class="disclosure-accordion-card disclosure-theme-orange" id="section-a">
                    <button type="button" class="disclosure-accordion-header" aria-expanded="true" aria-controls="content-a">
                        <div class="disclosure-header-left">
                            <div class="disclosure-badge-icon" aria-hidden="true">
                                <i class="fa-regular fa-id-card"></i>
                            </div>
                            <h2 class="disclosure-header-title">A. GENERAL INFORMATION</h2>
                        </div>
                        <div class="disclosure-chevron" aria-hidden="true">
                            <i class="fa-solid fa-chevron-up"></i>
                        </div>
                    </button>

                    <div class="disclosure-accordion-body" id="content-a">
                        <div class="disclosure-table-responsive">
                            <table class="disclosure-table">
                                <thead>
                                    <tr>
                                        <th class="th-sr">SL. NO.</th>
                                        <th>INFORMATION</th>
                                        <th>DETAILS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="td-sr">1</td>
                                        <td class="td-info">NAME OF THE SCHOOL</td>
                                        <td class="td-details">{{ $globalSite['school_name'] ?? 'ADVAITA SCHOOL OF EXCELLENCE' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">2</td>
                                        <td class="td-info">AFFILIATION NO (IF APPLICABLE)</td>
                                        <td class="td-details">{{ $globalSite['affiliation_no'] ?? '1130920' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">3</td>
                                        <td class="td-info">SCHOOL CODE (IF APPLICABLE)</td>
                                        <td class="td-details">30882</td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">4</td>
                                        <td class="td-info">COMPLETE ADDRESS WITH PIN CODE</td>
                                        <td class="td-details">394, MADHAV NAGAR, GANGAKHED ROAD, BRAHMANGAON, PARBHANI 431402</td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">5</td>
                                        <td class="td-info">PRINCIPAL NAME &amp; QUALIFICATION</td>
                                        <td class="td-details">{{ $content['principal_qualification'] ?? 'MS. IVY BROWN (M.A. B.Ed)' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">6</td>
                                        <td class="td-info">SCHOOL EMAIL ID</td>
                                        <td class="td-details"><a href="mailto:admissions.advaita@gmail.com" class="disclosure-inline-link">admissions.advaita@gmail.com</a></td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">7</td>
                                        <td class="td-info">CONTACT DETAILS (LANDLINE/MOBILE)</td>
                                        <td class="td-details"><a href="tel:+919689898973" class="disclosure-inline-link">9689898973 / 9146066216</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- SECTION B: DOCUMENTS AND INFORMATION -->
                <div class="disclosure-accordion-card disclosure-theme-blue" id="section-b">
                    <button type="button" class="disclosure-accordion-header" aria-expanded="true" aria-controls="content-b">
                        <div class="disclosure-header-left">
                            <div class="disclosure-badge-icon" aria-hidden="true">
                                <i class="fa-solid fa-file-lines"></i>
                            </div>
                            <h2 class="disclosure-header-title">B. DOCUMENTS AND INFORMATION</h2>
                        </div>
                        <div class="disclosure-chevron" aria-hidden="true">
                            <i class="fa-solid fa-chevron-up"></i>
                        </div>
                    </button>

                    <div class="disclosure-accordion-body" id="content-b">
                        <div class="disclosure-table-responsive">
                            <table class="disclosure-table">
                                <thead>
                                    <tr>
                                        <th class="th-sr">SL. NO.</th>
                                        <th>DOCUMENTS/INFORMATION</th>
                                        <th>UPLOAD DOCUMENTS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="td-sr">1</td>
                                        <td class="td-info">COPIES OF AFFILIATION/UPGRADATION LETTER AND RECENT EXTENSION OF AFFILIATION, IF ANY</td>
                                        <td class="td-details">
                                            <a href="{{ route('about-us') }}" class="disclosure-pdf-link" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-solid fa-file-pdf"></i>
                                                <span>Click Here</span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">2</td>
                                        <td class="td-info">COPIES OF SOCIETIES/TRUST/COMPANY REGISTRATION/ RENEWAL CERTIFICATE, AS APPLICABLE</td>
                                        <td class="td-details">
                                            <a href="{{ route('about-us') }}" class="disclosure-pdf-link" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-solid fa-file-pdf"></i>
                                                <span>Click Here</span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">3</td>
                                        <td class="td-info">COPY OF NO OBJECTION CERTIFICATE (NOC) ISSUED, IF APPLICABLE, BY THE STATE GOVT./UT</td>
                                        <td class="td-details">
                                            <a href="{{ route('about-us') }}" class="disclosure-pdf-link" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-solid fa-file-pdf"></i>
                                                <span>Click Here</span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">4</td>
                                        <td class="td-info">COPIES OF RECOGNITION CERTIFICATE UNDER RTE ACT, 2009, AND IT'S RENEWAL IF APPLICABLE</td>
                                        <td class="td-details">
                                            <a href="{{ route('about-us') }}" class="disclosure-pdf-link" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-solid fa-file-pdf"></i>
                                                <span>Click Here</span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">5</td>
                                        <td class="td-info">COPY OF VALID BUILDING SAFETY CERTIFICATE AS PER THE NATIONAL BUILDING CODE</td>
                                        <td class="td-details">
                                            <a href="{{ route('about-us') }}" class="disclosure-pdf-link" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-solid fa-file-pdf"></i>
                                                <span>Click Here</span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">6</td>
                                        <td class="td-info">COPY OF VALID FIRE SAFETY CERTIFICATE ISSUED BY THE COMPETENT AUTHORITY</td>
                                        <td class="td-details">
                                            <a href="{{ route('about-us') }}" class="disclosure-pdf-link" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-solid fa-file-pdf"></i>
                                                <span>Click Here</span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">7</td>
                                        <td class="td-info">COPY OF THE DEO CERTIFICATE SUBMITTED BY THE SCHOOL FOR AFFILIATION/ UPGRADATION/EXTENSION OF AFFILIATION OR SELF CERTIFICATION BY SCHOOL</td>
                                        <td class="td-details">
                                            <a href="{{ route('about-us') }}" class="disclosure-pdf-link" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-solid fa-file-pdf"></i>
                                                <span>Click Here</span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">8</td>
                                        <td class="td-info">COPIES OF VALID WATER, HEALTH AND SANITATION CERTIFICATES</td>
                                        <td class="td-details">
                                            <a href="{{ route('about-us') }}" class="disclosure-pdf-link" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-solid fa-file-pdf"></i>
                                                <span>Click Here</span>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- SECTION C: RESULT AND ACADEMICS -->
                <div class="disclosure-accordion-card disclosure-theme-green" id="section-c">
                    <button type="button" class="disclosure-accordion-header" aria-expanded="true" aria-controls="content-c">
                        <div class="disclosure-header-left">
                            <div class="disclosure-badge-icon" aria-hidden="true">
                                <i class="fa-solid fa-chart-column"></i>
                            </div>
                            <h2 class="disclosure-header-title">C. RESULT AND ACADEMICS</h2>
                        </div>
                        <div class="disclosure-chevron" aria-hidden="true">
                            <i class="fa-solid fa-chevron-up"></i>
                        </div>
                    </button>

                    <div class="disclosure-accordion-body" id="content-c">
                        <div class="disclosure-table-responsive">
                            <table class="disclosure-table">
                                <thead>
                                    <tr>
                                        <th class="th-sr">SR. NO.</th>
                                        <th>DOCUMENTS/INFORMATION</th>
                                        <th>UPLOAD DOCUMENTS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="td-sr">1</td>
                                        <td class="td-info">FEE STRUCTURE OF THE SCHOOL</td>
                                        <td class="td-details">
                                            <a href="{{ route('home') }}#admissions" class="disclosure-pdf-link" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-solid fa-file-pdf"></i>
                                                <span>Click Here</span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">2</td>
                                        <td class="td-info">ANNUAL ACADEMIC CALENDER</td>
                                        <td class="td-details">
                                            <a href="{{ route('home') }}#academics" class="disclosure-pdf-link" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-solid fa-file-pdf"></i>
                                                <span>Click Here</span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">3</td>
                                        <td class="td-info">LIST OF SCHOOL MANAGEMENT COMMITTEE (SMC)</td>
                                        <td class="td-details">
                                            <a href="{{ route('about-us') }}" class="disclosure-pdf-link" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-solid fa-file-pdf"></i>
                                                <span>Click Here</span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">4</td>
                                        <td class="td-info">LIST OF PARENTS TEACHERS ASSOCIATION (PTA) MEMBERS</td>
                                        <td class="td-details">
                                            <a href="{{ route('about-us') }}" class="disclosure-pdf-link" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-solid fa-file-pdf"></i>
                                                <span>Click Here</span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">5</td>
                                        <td class="td-info">LAST THREE-YEAR RESULT OF THE BOARD EXAMINATION AS PER APPLICABILITY</td>
                                        <td class="td-details">
                                            <a href="#section-d" class="disclosure-pdf-link">
                                                <i class="fa-solid fa-file-pdf"></i>
                                                <span>Click Here</span>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- SECTION D: RESULT CLASS: X -->
                <div class="disclosure-accordion-card disclosure-theme-purple" id="section-d">
                    <button type="button" class="disclosure-accordion-header" aria-expanded="true" aria-controls="content-d">
                        <div class="disclosure-header-left">
                            <div class="disclosure-badge-icon" aria-hidden="true">
                                <i class="fa-solid fa-list-check"></i>
                            </div>
                            <h2 class="disclosure-header-title">D. RESULT CLASS: X</h2>
                        </div>
                        <div class="disclosure-chevron" aria-hidden="true">
                            <i class="fa-solid fa-chevron-up"></i>
                        </div>
                    </button>

                    <div class="disclosure-accordion-body" id="content-d">
                        <div class="disclosure-table-responsive">
                            <table class="disclosure-table">
                                <thead>
                                    <tr>
                                        <th class="th-sr">SR. NO.</th>
                                        <th>YEAR</th>
                                        <th>NO. OF REGISTERED STUDENTS</th>
                                        <th>NO. OF STUDENTS PASSED</th>
                                        <th>PASS PERCENTAGE</th>
                                        <th>REMARKS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="td-sr">1</td>
                                        <td class="td-info">2022-23</td>
                                        <td>46</td>
                                        <td>45</td>
                                        <td><strong>97.83%</strong></td>
                                        <td>—</td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">2</td>
                                        <td class="td-info">2023-24</td>
                                        <td>68</td>
                                        <td>67</td>
                                        <td><strong>95.59%</strong></td>
                                        <td>—</td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">3</td>
                                        <td class="td-info">2024-25</td>
                                        <td>55</td>
                                        <td>50</td>
                                        <td><strong>90.91%</strong></td>
                                        <td>—</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- SECTION E: STAFF (TEACHING) -->
                <div class="disclosure-accordion-card disclosure-theme-orange" id="section-e">
                    <button type="button" class="disclosure-accordion-header" aria-expanded="true" aria-controls="content-e">
                        <div class="disclosure-header-left">
                            <div class="disclosure-badge-icon" aria-hidden="true">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <h2 class="disclosure-header-title">E. STAFF (TEACHING)</h2>
                        </div>
                        <div class="disclosure-chevron" aria-hidden="true">
                            <i class="fa-solid fa-chevron-up"></i>
                        </div>
                    </button>

                    <div class="disclosure-accordion-body" id="content-e">
                        <div class="disclosure-table-responsive">
                            <table class="disclosure-table">
                                <thead>
                                    <tr>
                                        <th class="th-sr">SR. NO.</th>
                                        <th>INFORMATION</th>
                                        <th>DETAILS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="td-sr">1</td>
                                        <td class="td-info">PRINCIPAL</td>
                                        <td class="td-details">{{ $content['principal_qualification'] ?? 'MS. IVY BROWN (M.A. B.Ed)' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">2</td>
                                        <td class="td-info">
                                            TOTAL NO. OF TEACHERS<br>
                                            <span class="disclosure-sub-item">PGT</span><br>
                                            <span class="disclosure-sub-item">TGT</span><br>
                                            <span class="disclosure-sub-item">PRT</span>
                                        </td>
                                        <td class="td-details">
                                            31 (<a href="{{ route('our-staff') }}" class="disclosure-inline-link">Click Here</a>)<br>
                                            —<br>
                                            14<br>
                                            13
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">3</td>
                                        <td class="td-info">TEACHERS SECTION RATIO</td>
                                        <td class="td-details">1 : 1.5</td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">4</td>
                                        <td class="td-info">DETAILS OF SPECIAL EDUCATOR</td>
                                        <td class="td-details">MR. MANIK LINGYAT()</td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">5</td>
                                        <td class="td-info">DETAILS OF COUNSELLOR AND WELLNESS TEACHER</td>
                                        <td class="td-details">MS. URMILA DURIUGKAR (M.A. PSYCHOLOGY)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- SECTION F: SCHOOL INFRASTRUCTURE -->
                <div class="disclosure-accordion-card disclosure-theme-blue" id="section-f">
                    <button type="button" class="disclosure-accordion-header" aria-expanded="true" aria-controls="content-f">
                        <div class="disclosure-header-left">
                            <div class="disclosure-badge-icon" aria-hidden="true">
                                <i class="fa-solid fa-school"></i>
                            </div>
                            <h2 class="disclosure-header-title">F. SCHOOL INFRASTRUCTURE</h2>
                        </div>
                        <div class="disclosure-chevron" aria-hidden="true">
                            <i class="fa-solid fa-chevron-up"></i>
                        </div>
                    </button>

                    <div class="disclosure-accordion-body" id="content-f">
                        <div class="disclosure-table-responsive">
                            <table class="disclosure-table">
                                <thead>
                                    <tr>
                                        <th class="th-sr">SR. NO.</th>
                                        <th>INFORMATION</th>
                                        <th>DETAILS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="td-sr">1</td>
                                        <td class="td-info">TOTAL CAMPUS AREA OF THE SCHOOL (IN SQUARE MTR)</td>
                                        <td class="td-details">10000 Sq Mtr</td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">2</td>
                                        <td class="td-info">NO. AND SIZE OF THE CLASS ROOMS (IN SQFT MTR)</td>
                                        <td class="td-details">25, 47.08 Sq Mtr</td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">3</td>
                                        <td class="td-info">NO. AND SIZE OF LABORATORIES INCLUDING COMPUTER LABS (IN SQ MTR)</td>
                                        <td class="td-details">
                                            <div class="disclosure-list-details">
                                                <span>1. Composite Science Lab – 56 Sq Mtr</span>
                                                <span>Math Lab – 47 Sq Mtr</span>
                                                <span>Computer Lab – 56 Sq Mtr</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">4</td>
                                        <td class="td-info">INTERNET FACILITY (Y/N)</td>
                                        <td class="td-details">YES</td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">5</td>
                                        <td class="td-info">NO. OF GIRLS TOILETS</td>
                                        <td class="td-details">4</td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">6</td>
                                        <td class="td-info">NO. OF BOYS TOILETS</td>
                                        <td class="td-details">4</td>
                                    </tr>
                                    <tr>
                                        <td class="td-sr">7</td>
                                        <td class="td-info">LINK OF YOUTUBE VIDEO OF THE INSPECTION OF SCHOOL COVERING THE INFRASTRUCTURE OF THE SCHOOL</td>
                                        <td class="td-details">
                                            <a href="https://youtube.com" class="disclosure-pdf-link disclosure-yt-link" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-brands fa-youtube"></i>
                                                <span>Click Here</span>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- =========================================================================
         3. PRE-FOOTER CTA BANNER: Need more information?
         ========================================================================= -->
    <section class="disclosure-cta-wrapper">
        <div class="disclosure-cta-box">
            <div class="disclosure-cta-left">
                <div class="disclosure-cta-icon-circle" aria-hidden="true">
                    <i class="fa-solid fa-phone-volume"></i>
                </div>
                <div class="disclosure-cta-content">
                    <span class="disclosure-cta-pill">HAVE ANY QUESTIONS?</span>
                    <h2 class="disclosure-cta-headline">
                        Need more <span class="highlight-serif">information?</span>
                    </h2>
                    <p class="disclosure-cta-desc">
                        Feel free to contact our school office for any further details regarding mandatory disclosures.
                    </p>
                </div>
            </div>

            <div class="disclosure-cta-actions">
                <a href="{{ route('contact') }}" class="disclosure-btn-primary">
                    <span>Contact the Office</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="https://wa.me/919876543210" target="_blank" rel="noopener noreferrer" class="disclosure-btn-whatsapp">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>Chat on WhatsApp</span>
                </a>
            </div>
            @endif
        </div>
    </section>

</main>

<!-- Accordion Toggle JavaScript -->
<script src="{{ asset('assets/js/mandatory-disclosure.js') }}"></script>
@endsection
