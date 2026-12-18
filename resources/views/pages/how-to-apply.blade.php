@extends('layouts.app')

@section('title', "How to Apply & Admission Guidelines (" . ($academicYear ?? '2027-28') . ") - Advaita School of Excellence, Parbhani")

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admissions.css') }}?v={{ file_exists(public_path('assets/css/admissions.css')) ? filemtime(public_path('assets/css/admissions.css')) : '1.0' }}">
@include('partials.admissions.guidelines-styles')
<style>
.hta-top-wrap {
    background: linear-gradient(180deg, #EAF3FC 0%, #F7FAFF 58%, #FFFFFF 100%);
    padding: 38px 0 30px;
    border-bottom: 1px solid #E2E8F0;
}
@media (min-width: 992px) {
    .hta-top-wrap {
        background-image:
            linear-gradient(135deg, rgba(234, 243, 252, 0.88) 0%, rgba(247, 250, 255, 0.80) 55%, rgba(255, 255, 255, 0.92) 100%),
            url('{{ asset('assets/images/how-to-apply-desktop-bg.jpg') }}?v={{ file_exists(public_path('assets/images/how-to-apply-desktop-bg.jpg')) ? filemtime(public_path('assets/images/how-to-apply-desktop-bg.jpg')) : '1' }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
}
.hta-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}
.hta-header-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 28px;
    margin-bottom: 26px;
}
.hta-header-copy {
    flex: 1;
    min-width: 0;
}
.hta-breadcrumb {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.82rem;
    color: #64748B;
    margin-bottom: 10px;
    background: rgba(255, 255, 255, 0.78);
    border: 1px solid #DCE8F5;
    padding: 4px 12px;
    border-radius: 999px;
}
.hta-breadcrumb a {
    color: #083B7A;
    font-weight: 700;
    text-decoration: none;
}
.hta-breadcrumb a:hover {
    color: #F37021;
}
.hta-title {
    font-size: clamp(1.85rem, 3vw, 2.5rem);
    font-weight: 800;
    color: #083B7A;
    margin: 0;
    line-height: 1.15;
    letter-spacing: -0.02em;
}
.hta-title span {
    color: #F37021;
}
.hta-subtitle {
    margin: 8px 0 0;
    color: #475569;
    font-size: 0.98rem;
    line-height: 1.55;
    max-width: 640px;
}
.hta-actions-row {
    display: flex;
    flex-wrap: nowrap;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}
.hta-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 12px;
    background: #FFFFFF;
    color: #083B7A;
    font-weight: 700;
    font-size: 0.92rem;
    text-decoration: none;
    border: 1.5px solid #CBD5E1;
    white-space: nowrap;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    transition: all 0.2s ease;
}
.hta-btn-secondary:hover {
    border-color: #083B7A;
    color: #083B7A;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(8, 59, 122, 0.1);
}
.hta-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 22px;
    border-radius: 12px;
    background: linear-gradient(135deg, #083B7A 0%, #0D4D9B 100%);
    color: #FFFFFF;
    font-weight: 700;
    font-size: 0.92rem;
    text-decoration: none;
    white-space: nowrap;
    box-shadow: 0 6px 18px rgba(8, 59, 122, 0.22);
    transition: all 0.2s ease;
}
.hta-btn-primary:hover {
    color: #FFFFFF;
    transform: translateY(-1px);
    box-shadow: 0 10px 22px rgba(8, 59, 122, 0.28);
}
.hta-quick-card {
    background: #FFFFFF;
    border: 1.5px solid #DCE6F2;
    border-top: 4px solid #F37021;
    border-radius: 20px;
    padding: 24px 28px 26px;
    box-shadow: 0 14px 36px rgba(8, 59, 122, 0.07);
    margin-bottom: 24px;
}
.hta-quick-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding-bottom: 18px;
    margin-bottom: 18px;
    border-bottom: 1px solid #F1F5F9;
}
.hta-quick-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #FFF3EB;
    color: #EA580C;
    font-weight: 800;
    font-size: 0.74rem;
    padding: 5px 12px;
    border-radius: 999px;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}
.hta-quick-title {
    font-size: 1.25rem;
    font-weight: 800;
    color: #083B7A;
    margin: 8px 0 0;
    line-height: 1.3;
}
.hta-counsellor-chip {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    padding: 9px 16px;
    border-radius: 12px;
    font-size: 0.88rem;
    color: #334155;
    text-decoration: none;
    transition: border-color 0.2s, background 0.2s;
}
.hta-counsellor-chip:hover {
    border-color: #F37021;
    background: #FFFBF7;
    color: #083B7A;
}
.hta-counsellor-chip i {
    color: #F37021;
    font-size: 0.95rem;
}
.hta-quick-grid {
    display: grid;
    grid-template-columns: 1.25fr 1fr 1fr auto;
    gap: 16px;
    align-items: end;
}
.hta-field label {
    display: block;
    font-size: 0.82rem;
    font-weight: 700;
    color: #1E293B;
    margin-bottom: 7px;
}
.hta-field input,
.hta-field select {
    width: 100%;
    height: 48px;
    padding: 0 15px;
    border: 1.5px solid #CBD5E1;
    border-radius: 12px;
    font-size: 0.94rem;
    color: #0F172A;
    background: #F8FAFC;
    transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
}
.hta-field input:focus,
.hta-field select:focus {
    outline: none;
    background: #FFFFFF;
    border-color: #083B7A;
    box-shadow: 0 0 0 3px rgba(8, 59, 122, 0.1);
}
.hta-submit-btn {
    height: 48px;
    padding: 0 26px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(135deg, #F37021 0%, #E05A0D 100%);
    color: #FFFFFF;
    font-weight: 700;
    font-size: 0.95rem;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 9px;
    white-space: nowrap;
    box-shadow: 0 6px 16px rgba(243, 112, 33, 0.26);
    transition: transform 0.15s, box-shadow 0.2s;
}
.hta-submit-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 22px rgba(243, 112, 33, 0.34);
}
.hta-tabs-bar {
    display: inline-flex;
    flex-wrap: wrap;
    gap: 8px;
    background: #F1F5F9;
    padding: 6px;
    border-radius: 14px;
    border: 1px solid #E2E8F0;
}
.hta-tab-btn {
    padding: 11px 22px;
    border-radius: 10px;
    border: none;
    background: transparent;
    color: #475569;
    font-weight: 700;
    font-size: 0.92rem;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
}
.hta-tab-btn:hover {
    color: #083B7A;
    background: rgba(255, 255, 255, 0.6);
}
.hta-tab-btn.active {
    background: #083B7A;
    color: #FFFFFF;
    box-shadow: 0 4px 12px rgba(8, 59, 122, 0.22);
}
.hta-tab-panel {
    display: none;
}
.hta-tab-panel.active {
    display: block;
}
@media (max-width: 991px) {
    .hta-header-bar {
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 18px;
    }
    .hta-subtitle {
        margin-left: auto;
        margin-right: auto;
    }
    .hta-actions-row {
        flex-wrap: wrap;
        justify-content: center;
    }
}
@media (max-width: 900px) {
    .hta-quick-grid {
        grid-template-columns: 1fr;
    }
    .hta-submit-btn {
        width: 100%;
        justify-content: center;
    }
    .hta-tabs-bar {
        display: flex;
        width: 100%;
    }
    .hta-tab-btn {
        flex: 1;
        justify-content: center;
    }
}
</style>
@endsection

@section('content')
<main id="main" class="main-content-wrapper admission-page-wrapper">
    <section class="hta-top-wrap">
        <div class="hta-container">
            @if(session('success'))
                <div class="alert alert-success d-flex align-items-center justify-content-between p-16 rounded-16 mb-20" style="background: #DCFCE7; border: 1.5px solid #86EFAC; color: #166534;">
                    <div class="d-flex align-items-center gap-10">
                        <i class="fa-solid fa-circle-check"></i>
                        <span class="font-bold">{{ session('success') }}</span>
                    </div>
                    <button type="button" class="btn-close" onclick="this.parentElement.remove()" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger p-16 rounded-16 mb-20" style="background: #FEE2E2; border: 1.5px solid #FCA5A5; color: #991B1B;">
                    <strong>Please check the form:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="hta-header-bar">
                <div class="hta-header-copy">
                    <nav class="hta-breadcrumb" aria-label="Breadcrumb">
                        <a href="{{ route('home') }}">Home</a>
                        <span><i class="fa-solid fa-chevron-right"></i></span>
                        <span>Admissions</span>
                        <span><i class="fa-solid fa-chevron-right"></i></span>
                        <span>How to Apply</span>
                    </nav>
                    <h1 class="hta-title">How to <span>Apply</span> ({{ $academicYear ?? '2027-28' }})</h1>
                    <p class="hta-subtitle">Submit a quick admission enquiry below or explore our complete admission information, fee structure, and official guidelines.</p>
                </div>
                <div class="hta-actions-row">
                    <a href="{{ route('online-registration') }}" class="hta-btn-primary">
                        <i class="fa-solid fa-pen-to-square"></i> Full Online Application
                    </a>
                    <a href="{{ route('admission-guidelines.download') }}" class="hta-btn-secondary">
                        <i class="fa-solid fa-file-pdf"></i> Guidelines PDF
                    </a>
                </div>
            </div>

            <!-- Compact Quick Inquiry Form -->
            <section class="hta-quick-card" aria-label="Quick Admission Inquiry">
                <div class="hta-quick-head">
                    <div>
                        <span class="hta-quick-badge"><i class="fa-solid fa-bolt"></i> Quick Admission Enquiry</span>
                        <h2 class="hta-quick-title">Request a Call Back from Our Admissions Team</h2>
                    </div>
                    <a href="tel:+91{{ preg_replace('/[^0-9]/', '', $counsellorPhone ?? '9689898973') }}" class="hta-counsellor-chip">
                        <i class="fa-solid fa-phone"></i>
                        <span>Counsellor: <strong>{{ $counsellorName ?? 'Ms. Vaishnavi' }}</strong> ({{ $counsellorPhone ?? '9689898973' }})</span>
                    </a>
                </div>

                <form action="{{ route('admission-enquiry.store') }}" method="POST">
                    @csrf
                    <input type="text" name="website" value="" style="display:none;" tabindex="-1" autocomplete="off">
                    <input type="hidden" name="academic_year" value="{{ $academicYear ?? '2027-28' }}">
                    <input type="hidden" name="form_source" value="How to Apply - Quick Enquiry Form">

                    <div class="hta-quick-grid">
                        <div class="hta-field">
                            <label for="hta_ward_name">Child's Name <span style="color:#DC2626;">*</span></label>
                            <input type="text" id="hta_ward_name" name="ward_name" value="{{ old('ward_name') }}" placeholder="Enter child's full name" required>
                        </div>

                        <div class="hta-field">
                            <label for="hta_applying_class">Class Applying For <span style="color:#DC2626;">*</span></label>
                            <select id="hta_applying_class" name="applying_class" required>
                                <option value="">Select Class</option>
                                @foreach(($classList ?? ['Playgroup', 'Nursery', 'LKG', 'UKG', 'Class 1', 'Class 2', 'Class 3', 'Class 4', 'Class 5', 'Class 6', 'Class 7', 'Class 8', 'Class 9', 'Class 10']) as $cls)
                                    <option value="{{ $cls }}" {{ old('applying_class') === $cls ? 'selected' : '' }}>{{ $cls }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="hta-field">
                            <label for="hta_mobile_number">Phone Number <span style="color:#DC2626;">*</span></label>
                            <input type="tel" id="hta_mobile_number" name="mobile_number" value="{{ old('mobile_number') }}" placeholder="10-digit mobile number" pattern="[6-9][0-9]{9}" maxlength="10" required>
                        </div>

                        <button type="submit" class="hta-submit-btn">
                            <span>Submit Enquiry</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </section>

            <!-- Combined Info & Guidelines Tabs -->
            <div class="hta-tabs-bar" role="tablist">
                <button type="button" class="hta-tab-btn active" data-hta-tab="info" role="tab" aria-selected="true">
                    <i class="fa-solid fa-circle-info"></i> Admission Process &amp; Information
                </button>
                <button type="button" class="hta-tab-btn" data-hta-tab="guidelines" role="tab" aria-selected="false">
                    <i class="fa-solid fa-clipboard-check"></i> Age Criteria &amp; Official Guidelines
                </button>
            </div>
        </div>
    </section>

    <!-- Tab 1: Complete Admission Information Sections -->
    <div id="hta-panel-info" class="hta-tab-panel active">
        @include('partials.admissions.info-sections')
    </div>

    <!-- Tab 2: Complete Official Admission Guidelines Sections -->
    <div id="hta-panel-guidelines" class="hta-tab-panel">
        @include('partials.admissions.guidelines-sections')
    </div>
</main>
@endsection

@section('scripts')
@include('partials.admissions.info-scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabBtns = document.querySelectorAll('[data-hta-tab]');
    tabBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = btn.getAttribute('data-hta-tab');
            tabBtns.forEach(function (b) {
                b.classList.remove('active');
                b.setAttribute('aria-selected', 'false');
            });
            btn.classList.add('active');
            btn.setAttribute('aria-selected', 'true');

            document.querySelectorAll('.hta-tab-panel').forEach(function (panel) {
                panel.classList.remove('active');
            });
            const activePanel = document.getElementById('hta-panel-' + target);
            if (activePanel) {
                activePanel.classList.add('active');
            }
        });
    });
});
</script>
@endsection
