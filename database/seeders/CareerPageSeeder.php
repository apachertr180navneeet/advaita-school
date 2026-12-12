<?php

namespace Database\Seeders;

use App\Models\CareerOpening;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class CareerPageSeeder extends Seeder
{
    /**
     * Seed default Careers page content, SEO metadata, and sample job openings.
     */
    public function run(): void
    {
        $settings = [
            'careers_eyebrow' => 'CAREERS AT ADVAITA',
            'careers_breadcrumb_label' => 'Careers / Join Our Team',
            'careers_title_prefix' => 'Join Our',
            'careers_title_highlight' => 'Teaching Team',
            'careers_lead' => 'At Advaita School of Excellence, Parbhani, we believe great educators shape great citizens. If you are passionate about CBSE academics, student mentorship, and holistic learning, we invite you to share your CV with us.',

            'careers_perk_1_icon' => 'fa-solid fa-chalkboard-user',
            'careers_perk_1_title' => 'Supportive Academic Culture',
            'careers_perk_1_desc' => 'Collaborate with 80+ experienced educators across Pre-Primary, Primary, and Secondary wings.',

            'careers_perk_2_icon' => 'fa-solid fa-laptop-code',
            'careers_perk_2_title' => 'Smart Classrooms & Modern Labs',
            'careers_perk_2_desc' => 'Teach with interactive panels, robotics kits, digital language tools, and well-resourced labs.',

            'careers_perk_3_icon' => 'fa-solid fa-envelope-open-text',
            'careers_perk_3_title' => 'Direct HR Contact',
            'careers_hr_email' => 'principal.advaita2019@gmail.com',
            'careers_perk_3_desc' => '',

            'careers_openings_eyebrow' => 'OPEN POSITIONS',
            'careers_openings_title' => 'Current Job Openings',
            'careers_openings_subtitle' => 'Explore our active teaching and non-teaching vacancies. Click Apply Now to pre-fill your role.',
            'careers_openings_apply_btn' => 'Apply for this Role',

            'careers_form_title' => 'Submit Your Application',
            'careers_form_subtitle' => 'Fill in your details and upload your latest CV / Resume.',
            'careers_form_name_label' => 'Full Name',
            'careers_form_name_placeholder' => 'Enter your full name',
            'careers_form_subject_label' => 'Subject / Role Applying For',
            'careers_form_subject_placeholder' => 'e.g., TGT Mathematics, PRT English, Pre-Primary Teacher',
            'careers_form_phone_label' => 'Phone Number',
            'careers_form_phone_placeholder' => '10-digit mobile number',
            'careers_form_resume_label' => 'Upload CV / Resume',
            'careers_form_resume_hint' => 'Accepted formats: PDF, DOC, DOCX (Max size: 5 MB)',
            'careers_form_btn_text' => 'Submit Application',

            'seo_careers_title' => 'Careers & Join Our Team - Advaita School of Excellence, Parbhani',
            'seo_careers_description' => 'Apply to join the teaching and academic faculty at Advaita School of Excellence, Parbhani. Explore open positions and submit your resume online.',
            'seo_careers_keywords' => 'Advaita school careers, teaching jobs Parbhani, CBSE teacher recruitment, join our team',
        ];

        foreach ($settings as $key => $value) {
            Setting::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        $openings = [
            [
                'title' => 'TGT Mathematics',
                'department' => 'Secondary Wing (Grades 6–10)',
                'employment_type' => 'Full-Time',
                'qualification' => 'B.Sc. / M.Sc. (Mathematics), B.Ed. · Min 2 yrs CBSE experience',
                'description' => 'Deliver conceptual CBSE Mathematics instruction and mentor students for Olympiad & foundation exams.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'PRT English',
                'department' => 'Primary Wing (Grades 1–5)',
                'employment_type' => 'Full-Time',
                'qualification' => 'B.A. / M.A. (English), D.Ed. / B.Ed.',
                'description' => 'Build strong reading, writing, and communication foundations through activity-based classroom teaching.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Pre-Primary (NTT / ECCE) Teacher',
                'department' => 'Pre-Primary Wing (Play Group – UKG)',
                'employment_type' => 'Full-Time',
                'qualification' => 'Graduate with NTT / ECCE Diploma',
                'description' => 'Create a warm, joyful, play-way learning environment for early childhood learners.',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Computer & Robotics Instructor',
                'department' => 'STEAM & Computer Lab',
                'employment_type' => 'Full-Time',
                'qualification' => 'B.C.A. / B.Sc. (CS) / B.Tech.',
                'description' => 'Guide students in coding fundamentals, interactive smart-lab projects, and robotics kits.',
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($openings as $opening) {
            CareerOpening::firstOrCreate(
                ['title' => $opening['title']],
                $opening
            );
        }
    }
}
