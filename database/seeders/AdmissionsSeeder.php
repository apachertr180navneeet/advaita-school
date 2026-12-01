<?php

namespace Database\Seeders;

use App\Models\AdmissionEnquiry;
use App\Models\FeeStructure;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class AdmissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Initial Global Admissions & Fee Settings
        Setting::updateOrCreate(
            ['key' => 'fee_structure_published'],
            ['value' => '0'] // Default to under-review notice as per requirements
        );

        Setting::updateOrCreate(
            ['key' => 'fee_academic_year'],
            ['value' => '2027–28']
        );

        Setting::updateOrCreate(
            ['key' => 'admission_academic_year'],
            ['value' => '2027–28']
        );

        Setting::updateOrCreate(
            ['key' => 'fee_last_updated'],
            ['value' => date('F Y')]
        );

        Setting::updateOrCreate(
            ['key' => 'fee_pending_notice'],
            ['value' => 'The class-wise fee structure for Academic Session 2027–28 is currently under final review and will be published shortly upon approval by school management. For provisional fee estimates or immediate admission counseling, please contact our admissions office or submit a Quick Enquiry.']
        );

        Setting::updateOrCreate(
            ['key' => 'admission_counsellor_name'],
            ['value' => 'Ms. Vaishnavi']
        );

        Setting::updateOrCreate(
            ['key' => 'admission_counsellor_phone'],
            ['value' => '9689898973']
        );

        Setting::updateOrCreate(
            ['key' => 'admission_school_phone1'],
            ['value' => '9689898973']
        );

        Setting::updateOrCreate(
            ['key' => 'admission_school_phone2'],
            ['value' => '9146066216']
        );

        Setting::updateOrCreate(
            ['key' => 'admission_whatsapp_number'],
            ['value' => '9689898973']
        );

        Setting::updateOrCreate(
            ['key' => 'admission_whatsapp_message'],
            ['value' => 'Hello, I would like to enquire about school admission. Please share the admission process, eligibility criteria, required documents, and fee structure.']
        );

        Setting::updateOrCreate(
            ['key' => 'school_official_address'],
            ['value' => 'Near Sanmati Campus, Jintur Road, Parbhani, Maharashtra – 431401']
        );

        Setting::updateOrCreate(
            ['key' => 'school_maps_destination'],
            ['value' => 'Advaita School of Excellence, Jintur Road, Parbhani, Maharashtra 431401']
        );

        Setting::updateOrCreate(
            ['key' => 'school_maps_directions_url'],
            ['value' => 'https://www.google.com/maps/dir/?api=1&destination=Advaita+School+of+Excellence,+Jintur+Road,+Parbhani,+Maharashtra+431401']
        );

        Setting::updateOrCreate(
            ['key' => 'admission_helpline_phone'],
            ['value' => '9689898973']
        );

        Setting::updateOrCreate(
            ['key' => 'admission_helpline_email'],
            ['value' => 'admissions@advaita.edu.in']
        );

        // 2. Class-Wise Fee Structures (Official 2027-28 Schedule)
        FeeStructure::query()->delete();

        $classes = [
            ['class_name' => 'Play & Nursery', 'wing' => 'pre_primary', 'admission_fee' => 0, 'tuition_fee' => 30000, 'order' => 1],
            ['class_name' => 'Jr. Kg. to Sr. Kg.', 'wing' => 'pre_primary', 'admission_fee' => 2000, 'tuition_fee' => 38000, 'order' => 2],
            ['class_name' => 'I to V', 'wing' => 'primary', 'admission_fee' => 3000, 'tuition_fee' => 51000, 'order' => 3],
            ['class_name' => 'VI to VIII', 'wing' => 'secondary', 'admission_fee' => 5000, 'tuition_fee' => 56000, 'order' => 4],
            ['class_name' => 'IX & X', 'wing' => 'secondary', 'admission_fee' => 7000, 'tuition_fee' => 60000, 'order' => 5],
        ];

        foreach ($classes as $item) {
            $annualTotal = $item['admission_fee'] + $item['tuition_fee'];
            $term = round($item['tuition_fee'] / 3, 2);

            FeeStructure::updateOrCreate(
                [
                    'class_name' => $item['class_name'],
                    'academic_year' => '2027-28',
                ],
                [
                    'wing' => $item['wing'],
                    'admission_fee' => $item['admission_fee'],
                    'tuition_fee' => $item['tuition_fee'],
                    'development_fee' => 0,
                    'exam_fee' => 0,
                    'annual_total' => $annualTotal,
                    'term1_fee' => $term,
                    'term2_fee' => $term,
                    'term3_fee' => $item['tuition_fee'] - (2 * $term),
                    'is_published' => true,
                    'notes' => 'Official Fee Structure for Academic Session 2027-28.',
                    'order' => $item['order'],
                ]
            );
        }

        // 3. Sample Admission Enquiries
        $enquiries = [
            [
                'parent_name' => 'Dr. Rajesh Patil',
                'ward_name' => 'Aarav Patil',
                'mobile_number' => '9822012345',
                'applying_class' => 'Nursery',
                'academic_year' => '2027-28',
                'notes' => 'Interested in Pre-Primary wing upcoming campus, inquiry for transport from Station Road.',
                'status' => 'new',
            ],
            [
                'parent_name' => 'Mrs. Sneha Deshmukh',
                'ward_name' => 'Isha Deshmukh',
                'mobile_number' => '9423156789',
                'applying_class' => 'Class 6',
                'academic_year' => '2027-28',
                'notes' => 'Inquiry for NEET / IIT Foundation integrated mentorship and Olympiads.',
                'status' => 'contacted',
                'admin_notes' => 'Called parent on 25 Oct. Invited for campus counseling session on Saturday.',
            ],
            [
                'parent_name' => 'Mr. Vikram Shinde',
                'ward_name' => 'Aditya Shinde',
                'mobile_number' => '9890123456',
                'applying_class' => 'Class 1',
                'academic_year' => '2027-28',
                'notes' => 'Seeking admission for Class 1, inquiry about Abacus and mental arithmetic curriculum.',
                'status' => 'follow_up',
                'admin_notes' => 'Shared brochure on WhatsApp. Scheduled document verification.',
            ],
        ];

        foreach ($enquiries as $enq) {
            AdmissionEnquiry::updateOrCreate(
                ['mobile_number' => $enq['mobile_number'], 'ward_name' => $enq['ward_name']],
                $enq
            );
        }
    }
}
