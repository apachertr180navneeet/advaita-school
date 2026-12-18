@extends('layouts.app')

@section('title', "Application Received (#{$registration->application_no}) - Advaita School of Excellence")

@section('content')
@php
    $studentName = $registration->full_name
        ?: trim(implode(' ', array_filter([$registration->first_name, $registration->middle_name, $registration->last_name])))
        ?: 'Applicant';
    $parentName = $registration->father_name
        ?: ($registration->mother_name
        ?: ($registration->parent_name ?? 'Parent / Guardian'));
    $primaryPhone = $registration->phone ?: ($registration->father_phone ?: 'N/A');
    $addressParts = array_filter([
        $registration->residential_address,
        $registration->city,
        $registration->state,
        $registration->pincode,
    ]);
    $fullAddress = !empty($addressParts) ? implode(', ', $addressParts) : 'Parbhani, Maharashtra';

    $helplinePhone = \App\Models\Setting::get('site_phone_primary', '+91 9689898973');
    $admissionsEmail = \App\Models\Setting::get('site_email_admissions', 'admissions.advaita@gmail.com');
    $waNumber = preg_replace('/[^0-9]/', '', \App\Models\Setting::get('site_whatsapp_number', '919689898973'));
@endphp

<main id="main" class="reg-success-page">
    <div class="reg-success-container">

        <!-- Confirmation Hero -->
        <section class="reg-hero-banner no-print">
            <div class="reg-check-ring" aria-hidden="true">
                <div class="reg-check-circle">
                    <i class="fa-solid fa-check"></i>
                </div>
            </div>

            <span class="reg-status-pill">
                <i class="fa-solid fa-circle-check"></i>
                Application Submission Confirmed
            </span>

            <h1 class="reg-hero-title">
                Thank you! Your Admission Application is Received.
            </h1>

            <p class="reg-hero-subtitle">
                We have successfully recorded the online registration for <strong>{{ $studentName }}</strong>.
                Please save or print your Application ID below for all future correspondence.
            </p>

            <div class="reg-id-copy-bar">
                <span class="reg-id-label">Application ID</span>
                <strong class="reg-id-code" id="appIdText">{{ $registration->application_no }}</strong>
                <button type="button" class="reg-copy-btn" id="copyAppIdBtn" onclick="copyApplicationId()">
                    <i class="fa-regular fa-copy"></i>
                    <span id="copyBtnLabel">Copy ID</span>
                </button>
            </div>
        </section>

        <!-- Printable Official Acknowledgement Card -->
        <article id="printableReceipt" class="reg-receipt-card">
            <div class="reg-receipt-accent"></div>

            <!-- Receipt Header -->
            <header class="reg-receipt-header">
                <div class="reg-receipt-brand">
                    <span class="reg-receipt-eyebrow">Advaita School of Excellence · Parbhani</span>
                    <h2 class="reg-receipt-heading">Official Registration Acknowledgement</h2>
                    <p class="reg-receipt-meta">
                        CBSE Affiliation No. 1130920 &nbsp;·&nbsp; Academic Session {{ $registration->academic_year ?? '2027-28' }}
                    </p>
                </div>

                <div class="reg-receipt-id-box">
                    <span class="reg-receipt-id-label">Application ID</span>
                    <span class="reg-receipt-id-value">{{ $registration->application_no }}</span>
                    <span class="reg-receipt-status-tag">Submitted</span>
                </div>
            </header>

            <!-- Receipt Body -->
            <div class="reg-receipt-body">

                <!-- Student & Application Details -->
                <section class="reg-section">
                    <div class="reg-section-head">
                        <h3 class="reg-section-title">
                            <i class="fa-solid fa-user-graduate"></i>
                            Student &amp; Guardian Summary
                        </h3>
                        <span class="reg-section-tag">Recorded Details</span>
                    </div>

                    <div class="reg-details-grid">
                        <div class="reg-detail-tile">
                            <span class="reg-detail-label">Student Full Name</span>
                            <span class="reg-detail-value reg-detail-highlight">{{ $studentName }}</span>
                        </div>

                        <div class="reg-detail-tile">
                            <span class="reg-detail-label">Applying For Class</span>
                            <span class="reg-detail-value">
                                <span class="reg-class-badge">{{ $registration->applying_class ?: 'N/A' }}</span>
                            </span>
                        </div>

                        <div class="reg-detail-tile">
                            <span class="reg-detail-label">Date of Birth / Gender</span>
                            <span class="reg-detail-value">
                                {{ $registration->dob ? date('d M Y', strtotime($registration->dob)) : 'N/A' }}
                                @if($registration->gender) · {{ ucfirst($registration->gender) }} @endif
                            </span>
                        </div>

                        <div class="reg-detail-tile">
                            <span class="reg-detail-label">Submitted On</span>
                            <span class="reg-detail-value">{{ $registration->created_at->format('d M Y, h:i A') }}</span>
                        </div>

                        <div class="reg-detail-tile">
                            <span class="reg-detail-label">Parent / Guardian</span>
                            <span class="reg-detail-value">{{ $parentName }}</span>
                        </div>

                        <div class="reg-detail-tile">
                            <span class="reg-detail-label">Primary Mobile</span>
                            <span class="reg-detail-value">{{ $primaryPhone }}</span>
                        </div>

                        <div class="reg-detail-tile">
                            <span class="reg-detail-label">Email Address</span>
                            <span class="reg-detail-value">{{ $registration->email ?: 'N/A' }}</span>
                        </div>

                        <div class="reg-detail-tile">
                            <span class="reg-detail-label">Residential Address</span>
                            <span class="reg-detail-value">{{ $fullAddress }}</span>
                        </div>
                    </div>
                </section>

                <!-- Document Verification Checklist -->
                <section class="reg-checklist-card">
                    <div class="reg-section-head">
                        <h3 class="reg-section-title">
                            <i class="fa-solid fa-folder-open"></i>
                            Documents Required for Verification (Bring on Visit)
                        </h3>
                        <span class="reg-section-tag">Checklist</span>
                    </div>

                    <div class="reg-checklist-grid">
                        <div class="reg-check-item">
                            <i class="fa-regular fa-circle-check"></i>
                            <span>Photocopy of the student's Birth Certificate.</span>
                        </div>
                        <div class="reg-check-item">
                            <i class="fa-regular fa-circle-check"></i>
                            <span>Photocopy of the student's Aadhaar Card.</span>
                        </div>
                        <div class="reg-check-item">
                            <i class="fa-regular fa-circle-check"></i>
                            <span>Original School Leaving Certificate (SLC).</span>
                        </div>
                        <div class="reg-check-item">
                            <i class="fa-regular fa-circle-check"></i>
                            <span>Photocopy of Aadhaar Card of either parent/guardian.</span>
                        </div>
                        <div class="reg-check-item">
                            <i class="fa-regular fa-circle-check"></i>
                            <span>Photocopy of PAN Card of either parent/guardian.</span>
                        </div>
                        <div class="reg-check-item">
                            <i class="fa-regular fa-circle-check"></i>
                            <span>Three passport-size photographs of the student.</span>
                        </div>
                        <div class="reg-check-item">
                            <i class="fa-regular fa-circle-check"></i>
                            <span>Caste Certificate (if applicable).</span>
                        </div>
                        <div class="reg-check-item">
                            <i class="fa-regular fa-circle-check"></i>
                            <span>UDISE Number of the previous/current school.</span>
                        </div>
                        <div class="reg-check-item reg-check-item-full">
                            <i class="fa-regular fa-circle-check"></i>
                            <span>Photocopy of any one address proof (Ration Card, Electricity Bill, Passport, or Aadhaar Card).</span>
                        </div>
                    </div>
                </section>

                <!-- What Happens Next Timeline -->
                <section class="reg-timeline-card">
                    <div class="reg-section-head">
                        <h3 class="reg-section-title">
                            <i class="fa-solid fa-route"></i>
                            What Happens Next? (Admissions Procedure)
                        </h3>
                    </div>

                    <div class="reg-steps-list">
                        <div class="reg-step-row">
                            <span class="reg-step-num">1</span>
                            <div>
                                <strong>Application Verification:</strong>
                                Our admissions committee will review your submitted academic and personal credentials within 1 working day.
                            </div>
                        </div>
                        <div class="reg-step-row">
                            <span class="reg-step-num">2</span>
                            <div>
                                <strong>Counselor Interaction Call:</strong>
                                You will receive a call on <strong>{{ $primaryPhone !== 'N/A' ? $primaryPhone : 'your registered mobile' }}</strong> to schedule a campus counseling session.
                            </div>
                        </div>
                        <div class="reg-step-row">
                            <span class="reg-step-num">3</span>
                            <div>
                                <strong>Document Verification:</strong>
                                Please bring the documents listed above along with 2 sets of self-attested photocopies for verification during your visit.
                            </div>
                        </div>
                        <div class="reg-step-row">
                            <span class="reg-step-num">4</span>
                            <div>
                                <strong>Provisional Seat Confirmation:</strong>
                                Upon verification and counseling interaction, admission confirmation and fee deposit slip will be issued.
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Receipt Footer -->
            <footer class="reg-receipt-footer">
                <span>
                    <strong>Advaita School of Excellence</strong> · Helpline: {{ $helplinePhone }} · Email: {{ $admissionsEmail }}
                </span>
                <span>System Generated Electronic Receipt</span>
            </footer>
        </article>

        <!-- Action Buttons -->
        <div class="reg-actions-bar no-print">
            <button type="button" onclick="window.print()" class="reg-btn reg-btn-primary">
                <i class="fa-solid fa-print"></i>
                <span>Print Acknowledgement Receipt</span>
            </button>

            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode("Hello Advaita Admissions Office, I have submitted online application {$registration->application_no} for {$studentName}.") }}"
               target="_blank" rel="noopener noreferrer" class="reg-btn reg-btn-whatsapp">
                <i class="fa-brands fa-whatsapp"></i>
                <span>Contact on WhatsApp</span>
            </a>

            <a href="{{ route('home') }}" class="reg-btn reg-btn-outline">
                <i class="fa-solid fa-house"></i>
                <span>Return to Home</span>
            </a>
        </div>

    </div>
</main>

<style>
.reg-success-page {
    background: linear-gradient(180deg, #F1F5F9 0%, #F8FAFC 100%);
    min-height: 85vh;
    padding: 48px 18px 72px;
}

.reg-success-container {
    max-width: 880px;
    margin: 0 auto;
}

/* Hero Confirmation */
.reg-hero-banner {
    text-align: center;
    margin-bottom: 32px;
}

.reg-check-ring {
    width: 88px;
    height: 88px;
    border-radius: 50%;
    background: rgba(16, 185, 129, 0.14);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
}

.reg-check-circle {
    width: 66px;
    height: 66px;
    border-radius: 50%;
    background: linear-gradient(135deg, #10B981 0%, #059669 100%);
    color: #FFFFFF;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    box-shadow: 0 10px 24px rgba(5, 150, 105, 0.32);
}

.reg-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 999px;
    background: #DCFCE7;
    color: #166534;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    margin-bottom: 12px;
}

.reg-hero-title {
    margin: 0;
    font-size: clamp(24px, 3.2vw, 32px);
    font-weight: 800;
    color: #0F2454;
    letter-spacing: -0.5px;
    line-height: 1.25;
}

.reg-hero-subtitle {
    margin: 10px auto 22px;
    max-width: 620px;
    font-size: 15px;
    line-height: 1.6;
    color: #475569;
}

.reg-id-copy-bar {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    justify-content: center;
    background: #FFFFFF;
    border: 1.5px solid #CBD5E1;
    border-radius: 14px;
    padding: 8px 10px 8px 18px;
    box-shadow: 0 4px 14px rgba(15, 36, 84, 0.05);
}

.reg-id-label {
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #64748B;
}

.reg-id-code {
    font-size: 17px;
    font-weight: 800;
    color: #0F2454;
    letter-spacing: 0.4px;
}

.reg-copy-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: 10px;
    border: 1px solid #DBEAFE;
    background: #EFF6FF;
    color: #1E40AF;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
}

.reg-copy-btn:hover {
    background: #DBEAFE;
}

/* Receipt Card */
.reg-receipt-card {
    background: #FFFFFF;
    border: 1px solid #DBE4F0;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 16px 40px rgba(15, 36, 84, 0.08);
    margin-bottom: 28px;
}

.reg-receipt-accent {
    height: 5px;
    background: linear-gradient(90deg, #F59E0B 0%, #FBBF24 50%, #F59E0B 100%);
}

.reg-receipt-header {
    background: linear-gradient(135deg, #0F2454 0%, #083B7A 100%);
    color: #FFFFFF;
    padding: 26px 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 18px;
}

.reg-receipt-eyebrow {
    display: block;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #FCD34D;
    margin-bottom: 4px;
}

.reg-receipt-heading {
    margin: 0;
    font-size: 21px;
    font-weight: 800;
    color: #FFFFFF;
    line-height: 1.3;
}

.reg-receipt-meta {
    margin: 6px 0 0;
    font-size: 12.5px;
    color: #CBD5E1;
}

.reg-receipt-id-box {
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.24);
    border-radius: 14px;
    padding: 12px 20px;
    text-align: right;
    min-width: 190px;
}

.reg-receipt-id-label {
    display: block;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #CBD5E1;
}

.reg-receipt-id-value {
    display: block;
    font-size: 20px;
    font-weight: 800;
    color: #FFFFFF;
    margin: 2px 0 6px;
}

.reg-receipt-status-tag {
    display: inline-block;
    padding: 2px 10px;
    border-radius: 999px;
    background: #10B981;
    color: #FFFFFF;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.reg-receipt-body {
    padding: 30px 32px;
}

.reg-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 16px;
    padding-bottom: 10px;
    border-bottom: 1px solid #E2E8F0;
}

.reg-section-title {
    margin: 0;
    font-size: 15px;
    font-weight: 800;
    color: #0F2454;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.reg-section-title i {
    color: #F59E0B;
}

.reg-section-tag {
    font-size: 11px;
    font-weight: 700;
    color: #0F2454;
    background: #EEF2FF;
    padding: 3px 10px;
    border-radius: 999px;
}

/* Details Grid */
.reg-details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(195px, 1fr));
    gap: 14px;
    margin-bottom: 26px;
}

.reg-detail-tile {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 13px 15px;
}

.reg-detail-label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #64748B;
    margin-bottom: 5px;
}

.reg-detail-value {
    display: block;
    font-size: 14px;
    font-weight: 700;
    color: #0F172A;
    line-height: 1.4;
    word-break: break-word;
}

.reg-detail-highlight {
    color: #0F2454;
    font-size: 15px;
    font-weight: 800;
}

.reg-class-badge {
    display: inline-block;
    padding: 3px 11px;
    border-radius: 999px;
    background: #DBEAFE;
    color: #1E40AF;
    font-size: 13px;
    font-weight: 800;
}

/* Checklist Card */
.reg-checklist-card {
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    border-radius: 14px;
    padding: 20px 22px;
    margin-bottom: 22px;
}

.reg-checklist-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 10px 18px;
}

.reg-check-item {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    font-size: 13px;
    color: #334155;
    line-height: 1.5;
}

.reg-check-item i {
    color: #083B7A;
    margin-top: 3px;
    flex-shrink: 0;
}

.reg-check-item-full {
    grid-column: 1 / -1;
}

/* Timeline Card */
.reg-timeline-card {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 20px 22px;
}

.reg-steps-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.reg-step-row {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 13.5px;
    color: #475569;
    line-height: 1.55;
}

.reg-step-row strong {
    color: #0F172A;
}

.reg-step-num {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #0F2454;
    color: #FFFFFF;
    font-size: 12px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 1px;
}

/* Receipt Footer */
.reg-receipt-footer {
    background: #F8FAFC;
    border-top: 1px solid #E2E8F0;
    padding: 15px 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    font-size: 12px;
    color: #64748B;
}

/* Action Buttons */
.reg-actions-bar {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
}

.reg-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 13px 22px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    border: 1px solid transparent;
    transition: transform 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
}

.reg-btn:hover {
    transform: translateY(-1px);
}

.reg-btn-primary {
    background: #0F2454;
    color: #FFFFFF;
    box-shadow: 0 8px 18px rgba(15, 36, 84, 0.22);
}

.reg-btn-primary:hover {
    background: #173475;
}

.reg-btn-whatsapp {
    background: #22C55E;
    color: #FFFFFF;
    box-shadow: 0 8px 18px rgba(34, 197, 94, 0.24);
}

.reg-btn-whatsapp:hover {
    background: #16A34A;
}

.reg-btn-outline {
    background: #FFFFFF;
    color: #0F2454;
    border-color: #CBD5E1;
}

.reg-btn-outline:hover {
    background: #F1F5F9;
}

@media (max-width: 640px) {
    .reg-receipt-header,
    .reg-receipt-body,
    .reg-receipt-footer {
        padding-left: 20px;
        padding-right: 20px;
    }
    .reg-receipt-id-box {
        width: 100%;
        text-align: left;
    }
}

@media print {
    header, footer, .adv-navbar-wrapper, .adv-topbar-wrapper, .no-print {
        display: none !important;
    }
    body, .reg-success-page {
        background: #FFFFFF !important;
        padding: 0 !important;
        min-height: auto !important;
    }
    .reg-receipt-card {
        box-shadow: none !important;
        border: 1px solid #CBD5E1 !important;
        margin: 0 !important;
    }
}
</style>

<script>
function copyApplicationId() {
    const idText = document.getElementById('appIdText')?.textContent?.trim();
    const label = document.getElementById('copyBtnLabel');
    if (!idText || !navigator.clipboard) return;

    navigator.clipboard.writeText(idText).then(function () {
        if (label) {
            label.textContent = 'Copied!';
            setTimeout(function () {
                label.textContent = 'Copy ID';
            }, 2000);
        }
    });
}
</script>
@endsection
