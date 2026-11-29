@extends('layouts.app')

@section('title', 'Careers & Join Our Team - Advaita School of Excellence, Parbhani')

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
                <span>Careers / Join Our Team</span>
            </nav>

            <span class="careers-eyebrow">CAREERS AT ADVAITA</span>
            <h1 class="careers-title">Join Our <span>Teaching Team</span></h1>
            <p class="careers-lead">
                At Advaita School of Excellence, Parbhani, we believe great educators shape great citizens. If you are passionate about CBSE academics, student mentorship, and holistic learning, we invite you to share your CV with us.
            </p>

            <div class="careers-perks">
                <div class="careers-perk-card">
                    <div class="careers-perk-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
                    <div>
                        <h3>Supportive Academic Culture</h3>
                        <p>Collaborate with 80+ experienced educators across Pre-Primary, Primary, and Secondary wings.</p>
                    </div>
                </div>
                <div class="careers-perk-card">
                    <div class="careers-perk-icon"><i class="fa-solid fa-laptop-code"></i></div>
                    <div>
                        <h3>Smart Classrooms &amp; Modern Labs</h3>
                        <p>Teach with interactive panels, robotics kits, digital language tools, and well-resourced labs.</p>
                    </div>
                </div>
                <div class="careers-perk-card">
                    <div class="careers-perk-icon"><i class="fa-solid fa-envelope-open-text"></i></div>
                    <div>
                        <h3>Direct HR Contact</h3>
                        <p>Queries? Reach our office at {{ $schoolPhone ?? '+91 9689898973' }} or {{ $schoolEmail ?? 'admissions.advaita@gmail.com' }}.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="careers-form-card">
            <h2>Submit Your Application</h2>
            <p class="sub">Fill in your details and upload your latest CV / Resume.</p>

            <form action="{{ route('careers.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="text" name="website" value="" style="display:none;" tabindex="-1" autocomplete="off">

                <div class="careers-field">
                    <label for="career_name">Full Name <span style="color:#DC2626;">*</span></label>
                    <input type="text" id="career_name" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required>
                </div>

                <div class="careers-field">
                    <label for="career_subject">Subject / Role Applying For <span style="color:#DC2626;">*</span></label>
                    <input type="text" id="career_subject" name="subject" value="{{ old('subject') }}" placeholder="e.g., TGT Mathematics, PRT English, Pre-Primary Teacher" required>
                </div>

                <div class="careers-field">
                    <label for="career_phone">Phone Number <span style="color:#DC2626;">*</span></label>
                    <input type="tel" id="career_phone" name="phone" value="{{ old('phone') }}" placeholder="10-digit mobile number" pattern="[6-9][0-9]{9}" maxlength="10" required>
                </div>

                <div class="careers-field">
                    <label for="career_resume">Upload CV / Resume <span style="color:#DC2626;">*</span></label>
                    <input type="file" id="career_resume" name="resume" accept=".pdf,.doc,.docx" required>
                    <span class="careers-file-hint">Accepted formats: PDF, DOC, DOCX (Max size: 5 MB)</span>
                </div>

                <button type="submit" class="careers-submit-btn">
                    <span>Submit Application</span>
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</main>
@endsection
