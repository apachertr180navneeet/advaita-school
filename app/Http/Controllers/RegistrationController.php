<?php

namespace App\Http\Controllers;

use App\Mail\FormSubmissionMail;
use App\Models\OnlineRegistration;
use App\Models\Setting;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function create()
    {
        $seo = [
            'title' => Setting::get('seo_online_registration_title', 'Online Student Registration (2027-28) - Advaita School of Excellence'),
            'description' => Setting::get('seo_online_registration_description', 'Apply online for student admission at Advaita School of Excellence, Parbhani. Fast, secure, and hassle-free registration form for academic year 2027-28.'),
            'keywords' => Setting::get('seo_online_registration_keywords', 'Online school admission form, student registration Parbhani, Advaita online admission'),
        ];

        $contactPhone = Setting::get('admission_counsellor_phone', Setting::get('site_phone_primary', '+91 9689898973'));
        $contactEmail = Setting::get('contact_email', 'principal.advaita2019@gmail.com');
        $schoolHours = Setting::get('site_school_hours', 'Mon – Sat | 8:00 AM – 3:00 PM');

        $content = [
            'hero_badge' => Setting::get('reg_hero_badge', 'ADMISSIONS 2027–28'),
            'hero_title' => Setting::get('reg_hero_title', 'Online'),
            'hero_highlight' => Setting::get('reg_hero_highlight', 'Registration'),
            'hero_desc' => Setting::get('reg_hero_desc', 'Complete the form in a few simple steps — our admissions counselor will reach out to you within a working day.'),
            'hero_script_tag' => Setting::get('reg_hero_script_tag', "More\nThan A School"),
            'hero_image' => Setting::get('reg_hero_image', 'assets/images/about-cta-students-clean.png'),
        ];

        return view('pages.online-registration', compact('seo', 'content', 'contactPhone', 'contactEmail', 'schoolHours'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'full_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'branch' => 'nullable|string|max:255',
            'academic_year' => 'nullable|string|max:50',
            'parent_course' => 'nullable|string|max:255',
            'applying_class' => 'nullable|string|max:100',
            'highest_qualification' => 'nullable|string|max:255',
            'percentage' => 'nullable|string|max:50',
            'year_passed' => 'nullable|string|max:50',
            'prev_school_name' => 'nullable|string|max:255',
            'prev_school_address' => 'nullable|string',
            'first_name' => 'nullable|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:50',
            'dob' => 'nullable|date',
            'place_of_birth' => 'nullable|string|max:255',
            'blood_group' => 'nullable|string|max:50',
            'nationality' => 'nullable|string|max:100',
            'religion' => 'nullable|string|max:100',
            'caste' => 'nullable|string|max:100',
            'mother_tongue' => 'nullable|string|max:100',
            'aadhar_no' => 'nullable|string|max:50',
            'father_name' => 'nullable|string|max:255',
            'father_occupation' => 'nullable|string|max:255',
            'father_phone' => 'nullable|string|max:50',
            'mother_name' => 'nullable|string|max:255',
            'mother_occupation' => 'nullable|string|max:255',
            'mother_phone' => 'nullable|string|max:50',
            'residential_address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:20',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:50',
            'transportation_required' => 'nullable|string|max:50',
            'doc_photo' => 'nullable|file|max:5120',
            'doc_marksheet' => 'nullable|file|max:5120',
            'doc_tc' => 'nullable|file|max:5120',
            'doc_eligibility' => 'nullable|file|max:5120',
        ]);

        // File uploads
        if ($request->hasFile('doc_photo')) {
            $validated['student_photo_path'] = $request->file('doc_photo')->store('registrations/photos', 'public');
        }
        if ($request->hasFile('doc_marksheet')) {
            $validated['prev_marksheet_path'] = $request->file('doc_marksheet')->store('registrations/marksheets', 'public');
        }
        if ($request->hasFile('doc_tc')) {
            $validated['transfer_certificate_path'] = $request->file('doc_tc')->store('registrations/tc', 'public');
        }
        if ($request->hasFile('doc_eligibility')) {
            $validated['birth_certificate_path'] = $request->file('doc_eligibility')->store('registrations/eligibility', 'public');
        }

        unset(
            $validated['doc_photo'],
            $validated['doc_marksheet'],
            $validated['doc_tc'],
            $validated['doc_eligibility'],
        );

        // Generate application reference number
        $count = OnlineRegistration::count() + 1;
        $applicationNo = 'ADV-'.date('Y').'-'.str_pad($count, 4, '0', STR_PAD_LEFT);
        $validated['application_no'] = $applicationNo;
        $validated['declaration_accepted'] = true;
        $validated['status'] = 'submitted';

        $registration = OnlineRegistration::create($validated);

        $studentName = $registration->full_name
            ?: trim(implode(' ', array_filter([$registration->first_name, $registration->middle_name, $registration->last_name])))
            ?: $applicationNo;

        $attachmentPaths = array_values(array_filter([
            $registration->student_photo_path,
            $registration->prev_marksheet_path,
            $registration->transfer_certificate_path,
            $registration->birth_certificate_path,
        ]));

        (new FormSubmissionMail(
            formTitle: 'New Online Student Registration',
            emailSubject: "[Online Registration Form] ({$applicationNo}) {$studentName}",
            fields: [
                'Form Source' => 'Online Student Registration Form',
                'Application No' => $applicationNo,
                'Student Name' => $studentName,
                'Applying Class' => $registration->applying_class,
                'Academic Year' => $registration->academic_year,
                'Branch' => $registration->branch,
                'Email' => $registration->email,
                'Phone' => $registration->phone,
                'Date of Birth' => $registration->dob,
                'Gender' => $registration->gender,
                'Father Name' => $registration->father_name,
                'Father Phone' => $registration->father_phone,
                'Mother Name' => $registration->mother_name,
                'Mother Phone' => $registration->mother_phone,
                'Previous School' => $registration->prev_school_name,
                'Residential Address' => $registration->residential_address,
                'City' => $registration->city,
                'State' => $registration->state,
                'Pincode' => $registration->pincode,
                'Emergency Contact' => trim(implode(' - ', array_filter([$registration->emergency_contact_name, $registration->emergency_contact_phone]))),
                'Transportation Required' => $registration->transportation_required,
            ],
            replyToEmail: $registration->email,
            replyToName: $studentName,
            attachmentPaths: $attachmentPaths,
            formSource: 'Online Student Registration Form',
        ))->sendToAdmissions();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'application_no' => $applicationNo,
                'message' => "Application submitted successfully! Your Application ID is {$applicationNo}. Our admissions team will contact you shortly.",
                'redirect_url' => route('online-registration.success', $applicationNo),
                'registration' => $registration,
            ]);
        }

        return redirect()->route('online-registration.success', $applicationNo)->with(
            'success',
            "Application submitted successfully! Your Application ID is {$applicationNo}."
        );
    }

    /**
     * Display the application success & printable acknowledgement receipt page.
     */
    public function success(string $applicationNo)
    {
        $registration = OnlineRegistration::where('application_no', $applicationNo)->firstOrFail();

        $seo = [
            'title' => "Application Submitted ({$applicationNo}) - Advaita School of Excellence",
            'description' => "Your admission registration has been submitted successfully with Application ID {$applicationNo}.",
            'keywords' => 'Admission confirmation, application receipt, Advaita School of Excellence',
        ];

        return view('pages.registration-success', compact('registration', 'seo'));
    }
}
