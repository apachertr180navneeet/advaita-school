<?php

namespace App\Http\Controllers;

use App\Models\CareerApplication;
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
            'title' => 'Careers & Join Our Team - Advaita School of Excellence, Parbhani',
            'description' => 'Apply to join the teaching and academic faculty at Advaita School of Excellence, Parbhani. Submit your resume online.',
            'keywords' => 'Advaita school careers, teaching jobs Parbhani, CBSE teacher recruitment, join our team',
        ];

        $schoolEmail = Setting::get('site_email_primary', 'admissions.advaita@gmail.com');
        $schoolPhone = Setting::get('site_phone_primary', '+91 9689898973');

        return view('pages.careers', compact('seo', 'schoolEmail', 'schoolPhone'));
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

        return redirect()->back()->with('success', 'Thank you, ' . $validated['name'] . '! Your CV has been submitted successfully. Our academic leadership team will review your profile and contact you.');
    }
}
