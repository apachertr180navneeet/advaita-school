@extends('layouts.app')

@section('title', "How to Apply & Admission Guidelines (" . ($academicYear ?? '2027-28') . ") - Advaita School of Excellence, Parbhani")

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admissions.css') }}?v={{ file_exists(public_path('assets/css/admissions.css')) ? filemtime(public_path('assets/css/admissions.css')) : '1.0' }}">
@include('partials.admissions.guidelines-styles')
<style>
.hta-top-wrap {
    background: linear-gradient(180deg, #EEF6FC 0%, #FFFFFF 100%);
    padding: 28px 0 26px;
    border-bottom: 1px solid #E2E8F0;
}
.hta-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}
.hta-header-bar {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: flex-end;
    gap: 16px;
    margin-bottom: 22px;
}
.hta-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.875rem;
    color: #64748B;
    margin-bottom: 8px;
}
.hta-breadcrumb a {
    color: #083B7A;
    font-weight: 600;
    text-decoration: none;
}
.hta-title {
    font-size: clamp(1.75rem, 3vw, 2.35rem);
    font-weight: 800;
    color: #083B7A;
    margin: 0;
    line-height: 1.2;
}
.hta-title span {
    color: #F37021;
}
.hta-subtitle {
    margin: 6px 0 0;
    color: #475569;
    font-size: 0.98rem;
}
.hta-quick-card {
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    border-radius: 20px;
    padding: 24px 28px;
    box-shadow: 0 10px 30px rgba(8, 59, 122, 0.06);
    margin-bottom: 22px;
}
.hta-quick-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
}
.hta-quick-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #FFF3EB;
    color: #F37021;
    font-weight: 700;
    font-size: 0.78rem;
    padding: 5px 12px;
    border-radius: 999px;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}
.hta-quick-grid {
    display: grid;
    grid-template-columns: 1.2fr 1fr 1fr auto;
    gap: 14px;
    align-items: end;
}
.hta-field label {
    display: block;
    font-size: 0.82rem;
    font-weight: 700;
    color: #1E293B;
    margin-bottom: 6px;
}
.hta-field input,
.hta-field select {
    width: 100%;
    height: 46px;
    padding: 0 14px;
    border: 1.5px solid #CBD5E1;
    border-radius: 10px;
    font-size: 0.95rem;
    color: #0F172A;
    background: #FFFFFF;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.hta-field input:focus,
.hta-field select:focus {
    outline: none;
    border-color: #083B7A;
    box-shadow: 0 0 0 3px rgba(8, 59, 122, 0.1);
}
.hta-submit-btn {
    height: 46px;
    padding: 0 24px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #F37021 0%, #E05A0D 100%);
    color: #FFFFFF;
    font-weight: 700;
    font-size: 0.95rem;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
    transition: transform 0.15s, box-shadow 0.2s;
}
.hta-submit-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 18px rgba(243, 112, 33, 0.28);
}
.hta-tabs-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.hta-tab-btn {
    padding: 11px 22px;
    border-radius: 999px;
    border: 1.5px solid #CBD5E1;
    background: #FFFFFF;
    color: #334155;
    font-weight: 700;
    font-size: 0.92rem;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
}
.hta-tab-btn.active {
    background: #083B7A;
    border-color: #083B7A;
    color: #FFFFFF;
}
.hta-tab-panel {
    display: none;
}
.hta-tab-panel.active {
    display: block;
}
.hta-actions-row {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}
.hta-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 10px;
    background: #FFFFFF;
    color: #083B7A;
    font-weight: 700;
    font-size: 0.9rem;
    text-decoration: none;
    border: 1.5px solid #BFDBFE;
}
.hta-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 10px;
    background: #083B7A;
    color: #FFFFFF;
    font-weight: 700;
    font-size: 0.9rem;
    text-decoration: none;
}
@media (max-width: 900px) {
    .hta-quick-grid {
        grid-template-columns: 1fr;
    }
    .hta-submit-btn {
        width: 100%;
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
                <div>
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
                        <h2 style="font-size: 1.2rem; font-weight: 800; color: #083B7A; margin: 8px 0 0;">Request a Call Back from Our Admissions Team</h2>
                    </div>
                    <div style="font-size: 0.88rem; color: #475569;">
                        <i class="fa-solid fa-phone text-orange"></i> Counsellor: <strong>{{ $counsellorName ?? 'Ms. Vaishnavi' }}</strong> ({{ $counsellorPhone ?? '9689898973' }})
                    </div>
                </div>

                <form action="{{ route('admission-enquiry.store') }}" method="POST">
                    @csrf
                    <input type="text" name="website" value="" style="display:none;" tabindex="-1" autocomplete="off">
                    <input type="hidden" name="academic_year" value="{{ $academicYear ?? '2027-28' }}">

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
