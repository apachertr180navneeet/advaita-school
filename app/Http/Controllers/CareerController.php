<?php

namespace App\Http\Controllers;

use App\Mail\FormSubmissionMail;
use App\Models\CareerApplication;
use App\Models\CareerOpening;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CareerController extends Controller
{
    /**
     * Display the Careers / Join Our Team page.
     */
    public function index(): View
    {
        $seo = [
            'title' => Setting::get('seo_careers_title', 'Careers & Join Our Team - Advaita School of Excellence, Parbhani'),
            'description' => Setting::get('seo_careers_description', 'Apply to join the teaching and academic faculty at Advaita School of Excellence, Parbhani. Explore open positions and submit your resume online.'),
            'keywords' => Setting::get('seo_careers_keywords', 'Advaita school careers, teaching jobs Parbhani, CBSE teacher recruitment, join our team'),
        ];

        $schoolEmail = Setting::get('careers_hr_email', 'principal.advaita2019@gmail.com');
        $schoolPhone = Setting::get('site_phone_primary', '+91 9689898973');

        $content = [
            'eyebrow' => Setting::get('careers_eyebrow', 'CAREERS AT ADVAITA'),
            'breadcrumb_label' => Setting::get('careers_breadcrumb_label', 'Careers / Join Our Team'),
            'title_prefix' => Setting::get('careers_title_prefix', 'Join Our'),
            'title_highlight' => Setting::get('careers_title_highlight', 'Teaching Team'),
            'lead' => Setting::get('careers_lead', 'At Advaita School of Excellence, Parbhani, we believe great educators shape great citizens. If you are passionate about CBSE academics, student mentorship, and holistic learning, we invite you to share your CV with us.'),

            'perk_1_icon' => Setting::get('careers_perk_1_icon', 'fa-solid fa-chalkboard-user'),
            'perk_1_title' => Setting::get('careers_perk_1_title', 'Supportive Academic Culture'),
            'perk_1_desc' => Setting::get('careers_perk_1_desc', 'Collaborate with 80+ experienced educators across Pre-Primary, Primary, and Secondary wings.'),

            'perk_2_icon' => Setting::get('careers_perk_2_icon', 'fa-solid fa-laptop-code'),
            'perk_2_title' => Setting::get('careers_perk_2_title', 'Smart Classrooms & Modern Labs'),
            'perk_2_desc' => Setting::get('careers_perk_2_desc', 'Teach with interactive panels, robotics kits, digital language tools, and well-resourced labs.'),

            'perk_3_icon' => Setting::get('careers_perk_3_icon', 'fa-solid fa-envelope-open-text'),
            'perk_3_title' => Setting::get('careers_perk_3_title', 'Direct HR Contact'),
            'perk_3_desc' => Setting::get('careers_perk_3_desc') ?: "Queries? Reach our office at {$schoolPhone} or {$schoolEmail}.",

            'openings_eyebrow' => Setting::get('careers_openings_eyebrow', 'OPEN POSITIONS'),
            'openings_title' => Setting::get('careers_openings_title', 'Current Job Openings'),
            'openings_subtitle' => Setting::get('careers_openings_subtitle', 'Explore our active teaching and non-teaching vacancies. Click Apply Now to pre-fill your role.'),
            'openings_apply_btn' => Setting::get('careers_openings_apply_btn', 'Apply for this Role'),

            'form_title' => Setting::get('careers_form_title', 'Submit Your Application'),
            'form_subtitle' => Setting::get('careers_form_subtitle', 'Fill in your details and upload your latest CV / Resume.'),
            'form_name_label' => Setting::get('careers_form_name_label', 'Full Name'),
            'form_name_placeholder' => Setting::get('careers_form_name_placeholder', 'Enter your full name'),
            'form_subject_label' => Setting::get('careers_form_subject_label', 'Subject / Role Applying For'),
            'form_subject_placeholder' => Setting::get('careers_form_subject_placeholder', 'e.g., TGT Mathematics, PRT English, Pre-Primary Teacher'),
            'form_phone_label' => Setting::get('careers_form_phone_label', 'Phone Number'),
            'form_phone_placeholder' => Setting::get('careers_form_phone_placeholder', '10-digit mobile number'),
            'form_resume_label' => Setting::get('careers_form_resume_label', 'Upload CV / Resume'),
            'form_resume_hint' => Setting::get('careers_form_resume_hint', 'Accepted formats: PDF, DOC, DOCX (Max size: 5 MB)'),
            'form_btn_text' => Setting::get('careers_form_btn_text', 'Submit Application'),
        ];

        $openings = CareerOpening::where('is_active', true)
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return view('pages.careers', compact('seo', 'schoolEmail', 'schoolPhone', 'content', 'openings'));
    }

    /**
     * Store a submitted career application and resume file.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return redirect()->back()->with('success', 'Thank you for applying! Our HR team will review your application.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^[6-9]\d{9}$/'],
            'resume' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ], [
            'name.required' => 'Please enter your full name.',
            'subject.required' => 'Please enter the subject or role you are applying for.',
            'phone.required' => 'Please enter your 10-digit phone number.',
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9.',
            'resume.required' => 'Please upload your CV / Resume (PDF, DOC, or DOCX).',
            'resume.mimes' => 'Resume must be a PDF, DOC, or DOCX file.',
            'resume.max' => 'Resume file size must not exceed 5 MB.',
        ]);

        $resumePath = $request->file('resume')->store('resumes', 'public');

        CareerApplication::create([
            'name' => $validated['name'],
            'subject' => $validated['subject'],
            'phone' => $validated['phone'],
            'resume_path' => $resumePath,
            'status' => 'new',
        ]);

        (new FormSubmissionMail(
            formTitle: 'New Career Application',
            emailSubject: "[Careers Form] {$validated['name']} ({$validated['subject']})",
            fields: [
                'Form Source' => 'Careers / Join Our Team Form',
                'Applicant Name' => $validated['name'],
                'Subject / Role' => $validated['subject'],
                'Phone Number' => $validated['phone'],
            ],
            attachmentPaths: [$resumePath],
            formSource: 'Careers / Join Our Team Form',
        ))->sendToAdmissions();

        return redirect()->back()->with('success', 'Thank you, '.$validated['name'].'! Your CV has been submitted successfully. Our academic leadership team will review your profile and contact you.');
    }
}
