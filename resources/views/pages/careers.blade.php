@extends('layouts.app')

@section('title', $seo['title'] ?? 'Careers & Join Our Team - Advaita School of Excellence, Parbhani')
@section('meta_description', $seo['description'] ?? 'Apply to join the teaching and academic faculty at Advaita School of Excellence, Parbhani.')
@section('meta_keywords', $seo['keywords'] ?? 'Advaita school careers, teaching jobs Parbhani, CBSE teacher recruitment')

@section('styles')
<style>
.careers-wrap {
    background: #F8FAFC;
    padding: 36px 24px 72px;
}
.careers-container {
    max-width: 1120px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1.15fr;
    gap: 32px;
    align-items: start;
}
.careers-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.875rem;
    color: #64748B;
    margin-bottom: 12px;
}
.careers-breadcrumb a {
    color: #083B7A;
    font-weight: 600;
    text-decoration: none;
}
.careers-eyebrow {
    display: inline-block;
    background: #FFF3EB;
    color: #F37021;
    font-weight: 700;
    font-size: 0.78rem;
    padding: 5px 12px;
    border-radius: 999px;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    margin-bottom: 10px;
}
.careers-title {
    font-size: clamp(1.85rem, 3.2vw, 2.5rem);
    font-weight: 800;
    color: #083B7A;
    margin: 0 0 12px;
    line-height: 1.2;
}
.careers-title span {
    color: #F37021;
}
.careers-lead {
    color: #475569;
    font-size: 1rem;
    line-height: 1.65;
    margin: 0 0 22px;
}
.careers-perks {
    display: grid;
    gap: 12px;
}
.careers-perk-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 14px 16px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}
.careers-perk-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #EEF6FC;
    color: #083B7A;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.careers-perk-card h3 {
    font-size: 0.96rem;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 3px;
}
.careers-perk-card p {
    font-size: 0.86rem;
    color: #64748B;
    margin: 0;
}
.careers-form-card {
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 12px 32px rgba(8, 59, 122, 0.06);
}
.careers-form-card h2 {
    font-size: 1.35rem;
    font-weight: 800;
    color: #083B7A;
    margin: 0 0 6px;
}
.careers-form-card p.sub {
    color: #64748B;
    font-size: 0.92rem;
    margin: 0 0 22px;
}
.careers-field {
    margin-bottom: 16px;
}
.careers-field label {
    display: block;
    font-size: 0.85rem;
    font-weight: 700;
    color: #1E293B;
    margin-bottom: 6px;
}
.careers-field input[type="text"],
.careers-field input[type="tel"],
.careers-field input[type="file"] {
    width: 100%;
    padding: 11px 14px;
    border: 1.5px solid #CBD5E1;
    border-radius: 10px;
    font-size: 0.95rem;
    color: #0F172A;
    background: #FFFFFF;
}
.careers-field input:focus {
    outline: none;
    border-color: #083B7A;
    box-shadow: 0 0 0 3px rgba(8, 59, 122, 0.1);
}
.careers-file-hint {
    font-size: 0.78rem;
    color: #64748B;
    margin-top: 5px;
    display: block;
}
.careers-submit-btn {
    width: 100%;
    height: 48px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(135deg, #F37021 0%, #E05A0D 100%);
    color: #FFFFFF;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: transform 0.15s, box-shadow 0.2s;
}
.careers-submit-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 20px rgba(243, 112, 33, 0.28);
}
@media (max-width: 900px) {
    .careers-container {
        grid-template-columns: 1fr;
    }
}
.careers-openings-section {
    max-width: 1120px;
    margin: 48px auto 0;
}
.careers-openings-head {
    text-align: center;
    margin-bottom: 26px;
}
.careers-openings-head h2 {
    font-size: clamp(1.5rem, 2.6vw, 2rem);
    font-weight: 800;
    color: #083B7A;
    margin: 0 0 8px;
}
.careers-openings-head p {
    color: #64748B;
    font-size: 0.96rem;
    max-width: 620px;
    margin: 0 auto;
}
.careers-openings-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
    gap: 20px;
}
.careers-opening-card {
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    border-radius: 16px;
    padding: 22px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 14px;
    box-shadow: 0 8px 24px rgba(8, 59, 122, 0.04);
    transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
}
.careers-opening-card:hover {
    transform: translateY(-2px);
    border-color: #BFDBFE;
    box-shadow: 0 12px 28px rgba(8, 59, 122, 0.08);
}
.careers-opening-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 8px;
}
.careers-badge-dept {
    background: #EEF6FC;
    color: #083B7A;
    font-size: 0.75rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
}
.careers-badge-type {
    background: #FFF3EB;
    color: #EA580C;
    font-size: 0.75rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
}
.careers-opening-title {
    font-size: 1.12rem;
    font-weight: 800;
    color: #0F172A;
    margin: 0 0 6px;
}
.careers-opening-qual {
    font-size: 0.85rem;
    font-weight: 600;
    color: #083B7A;
    margin: 0 0 8px;
}
.careers-opening-desc {
    font-size: 0.88rem;
    color: #475569;
    line-height: 1.55;
    margin: 0;
}
.careers-apply-role-btn {
    width: 100%;
    padding: 10px 16px;
    border: 1.5px solid #083B7A;
    border-radius: 10px;
    background: #FFFFFF;
    color: #083B7A;
    font-weight: 700;
    font-size: 0.9rem;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s;
}
.careers-apply-role-btn:hover {
    background: #083B7A;
    color: #FFFFFF;
}
</style>
@endsection

@section('content')
<main id="main" class="careers-wrap">
    <div style="max-width: 1120px; margin: 0 auto 20px;">
        @if(session('success'))
            <div class="alert alert-success d-flex align-items-center justify-content-between p-16 rounded-16" style="background: #DCFCE7; border: 1.5px solid #86EFAC; color: #166534;">
                <div class="d-flex align-items-center gap-10">
                    <i class="fa-solid fa-circle-check"></i>
                    <span class="font-bold">{{ session('success') }}</span>
                </div>
                <button type="button" class="btn-close" onclick="this.parentElement.remove()" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger p-16 rounded-16" style="background: #FEE2E2; border: 1.5px solid #FCA5A5; color: #991B1B;">
                <strong>Please fix the following:</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="careers-container">
        <div>
            <nav class="careers-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span><i class="fa-solid fa-chevron-right"></i></span>
                <a href="{{ route('contact') }}">Contact Us</a>
                <span><i class="fa-solid fa-chevron-right"></i></span>
                <span>{{ $content['breadcrumb_label'] }}</span>
            </nav>

            <span class="careers-eyebrow">{{ $content['eyebrow'] }}</span>
            <h1 class="careers-title">{{ $content['title_prefix'] }} <span>{{ $content['title_highlight'] }}</span></h1>
            <p class="careers-lead">
                {{ $content['lead'] }}
            </p>

            <div class="careers-perks">
                <div class="careers-perk-card">
                    <div class="careers-perk-icon"><i class="{{ $content['perk_1_icon'] }}"></i></div>
                    <div>
                        <h3>{{ $content['perk_1_title'] }}</h3>
                        <p>{{ $content['perk_1_desc'] }}</p>
                    </div>
                </div>
                <div class="careers-perk-card">
                    <div class="careers-perk-icon"><i class="{{ $content['perk_2_icon'] }}"></i></div>
                    <div>
                        <h3>{{ $content['perk_2_title'] }}</h3>
                        <p>{{ $content['perk_2_desc'] }}</p>
                    </div>
                </div>
                <div class="careers-perk-card">
                    <div class="careers-perk-icon"><i class="{{ $content['perk_3_icon'] }}"></i></div>
                    <div>
                        <h3>{{ $content['perk_3_title'] }}</h3>
                        <p>{{ $content['perk_3_desc'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="careers-form-card" id="careerApplicationForm">
            <h2>{{ $content['form_title'] }}</h2>
            <p class="sub">{{ $content['form_subtitle'] }}</p>

            <form action="{{ route('careers.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="text" name="website" value="" style="display:none;" tabindex="-1" autocomplete="off">

                <div class="careers-field">
                    <label for="career_name">{{ $content['form_name_label'] }} <span style="color:#DC2626;">*</span></label>
                    <input type="text" id="career_name" name="name" value="{{ old('name') }}" placeholder="{{ $content['form_name_placeholder'] }}" required>
                </div>

                <div class="careers-field">
                    <label for="career_subject">{{ $content['form_subject_label'] }} <span style="color:#DC2626;">*</span></label>
                    <input type="text" id="career_subject" name="subject" value="{{ old('subject', request('role')) }}" placeholder="{{ $content['form_subject_placeholder'] }}" required>
                </div>

                <div class="careers-field">
                    <label for="career_phone">{{ $content['form_phone_label'] }} <span style="color:#DC2626;">*</span></label>
                    <input type="tel" id="career_phone" name="phone" value="{{ old('phone') }}" placeholder="{{ $content['form_phone_placeholder'] }}" pattern="[6-9][0-9]{9}" maxlength="10" required>
                </div>

                <div class="careers-field">
                    <label for="career_resume">{{ $content['form_resume_label'] }} <span style="color:#DC2626;">*</span></label>
                    <input type="file" id="career_resume" name="resume" accept=".pdf,.doc,.docx" required>
                    <span class="careers-file-hint">{{ $content['form_resume_hint'] }}</span>
                </div>

                <button type="submit" class="careers-submit-btn">
                    <span>{{ $content['form_btn_text'] }}</span>
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>

    @if(isset($openings) && $openings->isNotEmpty())
        <section class="careers-openings-section" aria-label="Current Job Openings">
            <div class="careers-openings-head">
                <span class="careers-eyebrow">{{ $content['openings_eyebrow'] }}</span>
                <h2>{{ $content['openings_title'] }}</h2>
                <p>{{ $content['openings_subtitle'] }}</p>
            </div>

            <div class="careers-openings-grid">
                @foreach($openings as $opening)
                    <article class="careers-opening-card">
                        <div>
                            <div class="careers-opening-meta">
                                @if($opening->department)
                                    <span class="careers-badge-dept">{{ $opening->department }}</span>
                                @endif
                                <span class="careers-badge-type">{{ $opening->employment_type }}</span>
                            </div>
                            <h3 class="careers-opening-title">{{ $opening->title }}</h3>
                            @if($opening->qualification)
                                <p class="careers-opening-qual"><i class="fa-solid fa-graduation-cap me-1"></i> {{ $opening->qualification }}</p>
                            @endif
                            @if($opening->description)
                                <p class="careers-opening-desc">{{ $opening->description }}</p>
                            @endif
                        </div>

                        <button type="button"
                                class="careers-apply-role-btn"
                                onclick="applyForCareerRole(@js($opening->title))">
                            <span>{{ $content['openings_apply_btn'] }}</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</main>
@endsection

@section('scripts')
<script>
function applyForCareerRole(roleTitle) {
    const subjectInput = document.getElementById('career_subject');
    const nameInput = document.getElementById('career_name');
    const formCard = document.getElementById('careerApplicationForm');

    if (subjectInput) {
        subjectInput.value = roleTitle;
    }
    if (formCard) {
        formCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    if (nameInput) {
        setTimeout(() => nameInput.focus(), 350);
    }
}
</script>
@endsection
