<?php

namespace App\Http\Controllers;

use App\Models\AcademicProgramme;
use App\Models\AcademicResult;
use App\Models\FeeStructure;
use App\Models\GalleryItem;
use App\Models\Setting;
use App\Models\StaffMember;
use App\Services\AdmissionGuidelinesPdfService;
use Database\Seeders\GalleryItemSeeder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Get SEO metadata for a given page key.
     *
     * @return array<string, string>
     */
    protected function getPageSeo(string $key, string $defaultTitle, string $defaultDesc, string $defaultKeys): array
    {
        return [
            'title' => Setting::get("seo_{$key}_title", $defaultTitle),
            'description' => Setting::get("seo_{$key}_description", $defaultDesc),
            'keywords' => Setting::get("seo_{$key}_keywords", $defaultKeys),
        ];
    }

    /**
     * Normalize the academic year string to enforce 2027–28 across the application.
     */
    protected function resolveAcademicYear(?string $rawYear = null): string
    {
        $trimmed = trim((string) ($rawYear ?: '2027–28'));
        if ($trimmed === '' || preg_match('/^202[0-6][–\-\/](?:20)?2[0-7]$/', $trimmed)) {
            return '2027–28';
        }

        return $trimmed;
    }

    /**
     * Get global site settings (contact numbers, emails, addresses, social links).
     *
     * @return array<string, string|null>
     */
    protected function getSiteSettings(): array
    {
        return [
            'school_name' => Setting::get('site_school_name', 'Advaita School of Excellence'),
            'affiliation_no' => Setting::get('site_affiliation_no', '1130920'),
            'phone_primary' => Setting::get('site_phone_primary', '094130 62851'),
            'phone_secondary' => Setting::get('site_phone_secondary', '9146066216'),
            'landline' => Setting::get('site_landline', '02452-224455'),
            'email_primary' => Setting::get('site_email_primary', 'principal.advaita2019@gmail.com'),
            'email_admissions' => Setting::get('site_email_admissions', 'principal.advaita2019@gmail.com'),
            'address' => Setting::get('site_address', 'Near Sanmati Campus, Jintur Road, Parbhani, Maharashtra - 431401'),
            'school_hours' => Setting::get('site_school_hours', 'Mon – Sat | 8:00 AM – 3:00 PM'),
            'whatsapp_number' => Setting::get('site_whatsapp_number', '919413062851'),
            'facebook_url' => Setting::get('site_facebook_url', 'https://facebook.com'),
            'instagram_url' => Setting::get('site_instagram_url', 'https://instagram.com'),
            'youtube_url' => Setting::get('site_youtube_url', 'https://youtube.com'),
            'linkedin_url' => Setting::get('site_linkedin_url', 'https://linkedin.com'),
            'google_map_embed' => Setting::get('site_google_map_embed', 'https://maps.google.com/maps?q=Advaita+School+of+Excellence,+Parbhani&t=&z=15&ie=UTF8&iwloc=&output=embed'),
            'google_map_link' => Setting::get('site_google_map_link', 'https://www.google.com/maps/place/Advaita+School+of+Excellence/@19.2634,76.7749,17z/'),
        ];
    }

    /**
     * Shared Vision & Mission statements used consistently across About Us and Vision & Mission pages.
     *
     * @return array<string, string>
     */
    protected function getSharedVisionMission(): array
    {
        return [
            'vision_title' => Setting::get('vision_title', 'To nurture confident, creative and responsible global citizens.'),
            'vision_text' => Setting::get('vision_text', 'We envision a progressive learning community where every child discovers their unique potential, builds a strong character and contributes positively to a brighter and better world.'),
            'mission_title' => Setting::get('mission_title', 'To provide a holistic, value-based education with strong academic foundations.'),
            'mission_text' => Setting::get('mission_text', 'Through innovative teaching, individual attention, modern facilities and strong NEET/IIT foundation programmes, we empower students to achieve excellence in competitive exams and life.'),
        ];
    }

    public function aboutUs(): View
    {
        $seo = $this->getPageSeo(
            'about_us',
            'About Us - Advaita School of Excellence, Parbhani | Nurturing Excellence',
            'Learn about Advaita School of Excellence, Parbhani, established in 2016 under the visionary leadership of Mr. Vishal Vattamwar, Chairman of Sanmati Sevabhavi Sanstha.',
            'About Advaita School, Parbhani CBSE school history, Vishal Vattamwar, Sanmati Sevabhavi Sanstha, CBSE school management Parbhani'
        );

        $sharedVmv = $this->getSharedVisionMission();

        $content = [
            // 1. Hero Section
            'hero_badge' => Setting::get('about_hero_badge', 'ABOUT OUR SCHOOL'),
            'hero_title' => Setting::get('about_hero_title', 'We Build Individuals with'),
            'hero_highlight' => Setting::get('about_hero_highlight', 'Curiosity.'),
            'hero_subtitle' => Setting::get('about_hero_subtitle', 'At Advaita School of Excellence, Parbhani, we believe education extends far beyond classrooms. We build individuals of curiosity, empathy and resilience.'),
            'hero_image' => Setting::get('about_hero_image', 'assets/images/about-hero-building.jpg'),

            // 2. Built on Values (Story) Section
            'story_image' => Setting::get('about_story_image', 'assets/images/student-girl-thumbsup.jpg'),
            'story_eyebrow' => Setting::get('about_story_eyebrow', 'BUILT ON A STRONG FOUNDATION'),
            'story_title' => Setting::get('about_story_title', 'Built on Values.'),
            'story_highlight' => Setting::get('about_story_highlight', 'Academic Excellence.'),
            'story_p1' => Setting::get('about_story_p1', 'At Advaita School of Excellence, we blend academic rigor, character development and future-focused learning to help every child grow into a confident, compassionate and capable individual.'),
            'story_p2' => Setting::get('about_story_p2', "Our focus on NEET/IIT foundation and various competitive exams, along with a strong CBSE curriculum, ensures that students are well-prepared for higher education and life's opportunities."),
            'story_badge_title' => Setting::get('about_story_badge_title', 'Best CBSE'),
            'story_badge_sub' => Setting::get('about_story_badge_sub', 'Result'),
            'story_badge_tag' => Setting::get('about_story_badge_tag', 'Year After Year'),
            'stat_students' => Setting::get('about_stat_students', '4,000'),
            'stat_years' => Setting::get('about_stat_years', '10+'),
            'stat_satisfaction' => Setting::get('about_stat_satisfaction', '100%'),

            // 3. Vision, Mission & Values (Shared Source)
            'vision_text' => $sharedVmv['vision_text'],
            'mission_text' => $sharedVmv['mission_text'],

            // 4. Education for Life (Philosophy) Section
            'philosophy_image' => Setting::get('about_philosophy_image', 'assets/images/student-science-lab.jpg'),
            'philosophy_eyebrow' => Setting::get('about_philosophy_eyebrow', 'PREPARING FOR A BRIGHTER TOMORROW'),
            'philosophy_title' => Setting::get('about_philosophy_title', 'Education for'),
            'philosophy_highlight' => Setting::get('about_philosophy_highlight', 'Not Just Exams.'),
            'philosophy_desc' => Setting::get('about_philosophy_desc', 'We integrate CBSE academics with a focused NEET/IIT foundation and training for various competitive exams. Our student-centric approach ensures conceptual clarity, critical thinking and real-world application — helping students achieve success in academics and beyond.'),
            'philosophy_badge_title' => Setting::get('about_philosophy_badge_title', 'Interactive Learning'),
            'philosophy_badge_sub' => Setting::get('about_philosophy_badge_sub', 'Conceptual Clarity & Beyond Textbooks'),

            // 5. Campus Showcase Section
            'campus_image' => Setting::get('about_campus_image', 'assets/images/about-campus-courtyard.jpg'),
            'campus_eyebrow' => Setting::get('about_campus_eyebrow', 'A SPACE TO GROW'),
            'campus_title' => Setting::get('about_campus_title', 'A Space to Learn,'),
            'campus_highlight' => Setting::get('about_campus_highlight', 'Explore and Excel.'),
            'campus_desc' => Setting::get('about_campus_desc', 'Our modern campus is designed to inspire curiosity, encourage collaboration and provide the best learning experience. From spacious classrooms to advanced labs and vibrant activity spaces, every corner of Advaita nurtures growth and opportunity.'),

            // 6. Admission Banner Section
            'cta_image' => Setting::get('about_cta_image', 'assets/images/about-cta-students-trio.png'),
            'cta_eyebrow' => Setting::get('about_cta_eyebrow', 'BE A PART OF ADVAITA'),
            'cta_headline' => Setting::get('about_cta_headline', "Together, Let's Build a Brighter Tomorrow."),
            'cta_subtext' => Setting::get('about_cta_subtext', 'Admissions are open for CBSE, NEET/IIT Foundation & Competitive Exams Programmes.'),
        ];

        $pillars = [
            [
                'title' => Setting::get('about_pillar1_title', 'Academic Excellence'),
                'icon' => 'fa-solid fa-graduation-cap',
                'icon_class' => 'blue',
            ],
            [
                'title' => Setting::get('about_pillar2_title', 'Holistic Development'),
                'icon' => 'fa-solid fa-trophy',
                'icon_class' => 'orange',
            ],
            [
                'title' => Setting::get('about_pillar3_title', 'Modern Infrastructure'),
                'icon' => 'fa-solid fa-school',
                'icon_class' => 'blue',
            ],
            [
                'title' => Setting::get('about_pillar4_title', 'Competitive Preparation'),
                'icon' => 'fa-solid fa-landmark',
                'icon_class' => 'orange',
            ],
            [
                'title' => Setting::get('about_pillar5_title', 'Safe & Supportive Environment'),
                'icon' => 'fa-solid fa-location-dot',
                'icon_class' => 'blue',
            ],
            [
                'title' => Setting::get('about_pillar6_title', 'Future-Ready Skills'),
                'icon' => 'fa-solid fa-user-astronaut',
                'icon_class' => 'purple',
            ],
        ];

        $academicStages = [
            [
                'title' => Setting::get('about_stage1_title', 'Foundational'),
                'subtitle' => Setting::get('about_stage1_sub', '(Play Group – Gr 2)'),
                'icon' => 'fa-solid fa-shapes',
                'color' => 'orange',
            ],
            [
                'title' => Setting::get('about_stage2_title', 'Preparatory'),
                'subtitle' => Setting::get('about_stage2_sub', '(Grades 3–5)'),
                'icon' => 'fa-solid fa-graduation-cap',
                'color' => 'blue',
            ],
            [
                'title' => Setting::get('about_stage3_title', 'Middle'),
                'subtitle' => Setting::get('about_stage3_sub', '(Grades 6–8)'),
                'icon' => 'fa-solid fa-chalkboard-user',
                'color' => 'green',
            ],
            [
                'title' => Setting::get('about_stage4_title', 'Secondary'),
                'subtitle' => Setting::get('about_stage4_sub', '(Grades 9–10)'),
                'icon' => 'fa-solid fa-users-line',
                'color' => 'purple',
            ],
        ];

        return view('pages.about-us', compact('seo', 'content', 'pillars', 'academicStages'));
    }

    public function visionMission(): View
    {
        $seo = $this->getPageSeo(
            'vision_mission',
            'Vision & Mission - Advaita School of Excellence, Parbhani',
            'Explore the vision, mission, and core values of Advaita School of Excellence. Guiding young minds to achieve academic brilliance, ethical integrity, and global wisdom.',
            'Advaita vision, school mission, core values, holistic education philosophy, Parbhani school principles'
        );

        $sharedVmv = $this->getSharedVisionMission();

        $content = [
            'hero_badge' => Setting::get('vision_hero_badge', 'OUR VISION & MISSION'),
            'hero_title' => Setting::get('vision_hero_title', 'Guiding Young Minds Towards a'),
            'hero_highlight' => Setting::get('vision_hero_highlight', 'Brighter Tomorrow.'),
            'hero_desc' => Setting::get('vision_hero_desc', 'At Advaita School of Excellence, our vision and mission reflect our unwavering commitment to academic excellence, strong values and the all-round development of every child.'),
            'vision_title' => $sharedVmv['vision_title'],
            'vision_text' => $sharedVmv['vision_text'],
            'mission_title' => $sharedVmv['mission_title'],
            'mission_text' => $sharedVmv['mission_text'],
            'cta_eyebrow' => Setting::get('vision_cta_eyebrow', 'TOGETHER TOWARDS A BRIGHTER TOMORROW'),
            'cta_headline' => Setting::get('vision_cta_headline', 'Be a Part of the Advaita Journey'),
            'cta_subtext' => Setting::get('vision_cta_subtext', 'Give your child the right start with strong academics, values and endless opportunities.'),

            // Imagery
            'hero_image' => Setting::get('vision_hero_image', 'assets/images/about-hero-building.jpg'),
            'vision_card_image' => Setting::get('vision_card_image', 'assets/images/vision-mountain-peak.jpg'),
            'mission_card_image' => Setting::get('mission_card_image', 'assets/images/mission-student-inspirational.jpg'),
            'cta_image' => Setting::get('vision_cta_image', 'assets/images/about-cta-students-trio.png'),
        ];

        return view('pages.vision-mission', compact('seo', 'content'));
    }

    public function chairmansDesk(): View
    {
        $seo = $this->getPageSeo(
            'chairmans_desk',
            "Chairman's Desk - Advaita School of Excellence, Parbhani",
            'Message from the Chairman of Advaita School of Excellence, inspiring students, parents, and educators toward continuous learning and societal responsibility.',
            'Advaita Chairman message, Chairman desk, Sanmati Sanstha Chairman, school leadership message'
        );

        $content = [
            'hero_eyebrow' => Setting::get('chairman_hero_eyebrow', 'FROM THE CHAIRMAN'),
            'hero_title' => Setting::get('chairman_hero_title', 'Building Stronger Foundations for'),
            'hero_highlight' => Setting::get('chairman_hero_highlight', 'Brighter Tomorrow.'),
            'chairman_name' => Setting::get('chairman_name', 'Dr. Sureshji Jain'),
            'chairman_designation' => Setting::get('chairman_designation', 'Chairman, Sanmati Sevabhavi Sanstha'),
            'chairman_quote' => Setting::get('chairman_quote', 'True education is not mere accumulation of facts; it is the ignition of the human spirit to serve society and seek excellence in every endeavor.'),
            'chairman_welcome' => Setting::get('chairman_welcome', 'A Message of Hope and Ambition'),
            'chairman_message_p1' => Setting::get('chairman_message_p1', 'Advaita School of Excellence was born from a deep conviction that children in Parbhani deserve the finest educational opportunities — matching the best in the nation while staying rooted in our timeless cultural values.'),
            'chairman_message_p2' => Setting::get('chairman_message_p2', 'Over the years, our campus has flourished into a vibrant sanctuary of learning, discovery, and sportsmanship. We invest continuously in modern labs, world-class teachers, and a secure environment so parents can entrust us with their children with utmost confidence.'),

            // Imagery
            'chairman_image' => Setting::get('chairman_image', 'assets/images/chairman-real.png'),
            'hero_image' => Setting::get('chairman_hero_image', 'assets/images/about-hero-building.jpg'),

            // Bottom CTA Banner
            'cta_eyebrow' => Setting::get('chairman_cta_eyebrow', 'BE A PART OF ADVAITA'),
            'cta_headline' => Setting::get('chairman_cta_headline', 'Together, Let’s Build a'),
            'cta_highlight' => Setting::get('chairman_cta_highlight', 'Brighter Tomorrow.'),
            'cta_subtext' => Setting::get('chairman_cta_subtext', 'Give your child the right start with strong academics, values and endless opportunities.'),
            'cta_btn1_text' => Setting::get('chairman_cta_btn1_text', 'Book a Campus Visit'),
            'cta_btn1_url' => Setting::get('chairman_cta_btn1_url', ''),
            'cta_btn2_text' => Setting::get('chairman_cta_btn2_text', 'Enquire Now'),
            'cta_btn2_url' => Setting::get('chairman_cta_btn2_url', ''),
            'cta_image' => Setting::get('chairman_cta_image', 'assets/images/about-cta-students-trio.png'),
        ];

        return view('pages.chairmans-desk', compact('seo', 'content'));
    }

    public function principalsDesk(): View
    {
        $seo = $this->getPageSeo(
            'principals_desk',
            "Principal's Desk - Advaita School of Excellence, Parbhani",
            'Message from the Principal of Advaita School of Excellence on academic innovation, student-centered learning, child safety, and creative growth.',
            'Principal message Advaita School, principal desk Parbhani, educational leadership'
        );

        $content = [
            'hero_eyebrow' => Setting::get('principal_hero_eyebrow', 'FROM THE PRINCIPAL'),
            'hero_title' => Setting::get('principal_hero_title', 'Nurturing Potential for a'),
            'hero_highlight' => Setting::get('principal_hero_highlight', 'Brighter Tomorrow.'),
            'hero_desc' => Setting::get('principal_hero_desc', 'At Advaita School of Excellence, we are committed to providing a nurturing and inspiring environment where every child is encouraged to learn, grow, and succeed.'),
            'principal_name' => Setting::get('principal_name', 'Mrs. Sunita S. Deshmukh'),
            'principal_designation' => Setting::get('principal_designation', 'Principal, Advaita School of Excellence, Parbhani'),
            'message_eyebrow' => Setting::get('principal_message_eyebrow', "PRINCIPAL'S MESSAGE"),
            'message_title_prefix' => Setting::get('principal_message_title_prefix', 'A Few Words from'),
            'message_title_highlight' => Setting::get('principal_message_title_highlight', 'Our Principal'),
            'salutation' => Setting::get('principal_salutation', 'Dear Students, Parents and Well-wishers,'),
            'principal_quote' => Setting::get('principal_quote', 'Every child enters our gates with unique curiosity. Our privilege and sacred duty is to nurture that spark into an unshakeable flame of confidence.'),
            'principal_welcome' => Setting::get('principal_welcome', 'Welcoming You to Our Family'),
            'principal_message_p1' => Setting::get('principal_message_p1', 'At Advaita School of Excellence, we are committed to providing a nurturing and inspiring environment where every child is encouraged to learn, grow, and succeed. Our aim is to create a strong academic foundation with a focus on overall personality development.'),
            'principal_message_p2' => Setting::get('principal_message_p2', "Education, in today's world, is not limited to textbooks. It is about building character, developing critical thinking, and preparing students to face real-life challenges with confidence. Along with CBSE academics, we provide integrated NEET/IIT foundation and preparation for various competitive exams, ensuring that students are well-prepared for the future."),
            'principal_message_p3' => Setting::get('principal_message_p3', 'We believe in encouraging curiosity, creativity, and participation in academics, sports, arts and co-curricular activities. Our goal is to guide every student towards excellence and help them realize their true potential.'),
            'principal_message_p4' => Setting::get('principal_message_p4', 'I extend my best wishes to all our students and parents for a successful and enriching journey with us.'),

            // Imagery
            'principal_image' => Setting::get('principal_image', 'assets/images/principal-desk.jpg'),
            'hero_image' => Setting::get('principal_hero_image', 'assets/images/about-hero-building.jpg'),
        ];

        return view('pages.principals-desk', compact('seo', 'content'));
    }

    public function ourStaff(): View
    {
        $seo = $this->getPageSeo(
            'our_staff',
            'Our Faculty & Staff - Advaita School of Excellence, Parbhani',
            'Meet our dedicated, experienced, and compassionate teaching faculty and staff members committed to mentoring and nurturing every child at Advaita.',
            'Advaita school teachers, CBSE faculty Parbhani, qualified teachers, experienced school educators'
        );

        $staffMembers = StaffMember::active()
            ->orderBy('order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $staffHeader = [
            'eyebrow' => Setting::get('staff_section_eyebrow', 'OUR EDUCATORS'),
            'title_prefix' => Setting::get('staff_section_title_prefix', 'The Teachers Behind Every'),
            'title_highlight' => Setting::get('staff_section_title_highlight', 'Advaita Learner.'),
            'description' => Setting::get(
                'staff_section_description',
                'Each one is here because they love what they teach — and because they care deeply about how every child grows. Our faculty bring expertise, experience and a genuine passion for guiding students towards academic and personal excellence.'
            ),
        ];

        $content = [
            'hero_eyebrow' => Setting::get('staff_hero_eyebrow', 'OUR FACULTY'),
            'hero_title_line1' => Setting::get('staff_hero_title_line1', 'Meet the Educators'),
            'hero_title_line2' => Setting::get('staff_hero_title_line2', 'Who Inspire Every'),
            'hero_title_highlight' => Setting::get('staff_hero_title_highlight', 'Advaita'),
            'hero_title_suffix' => Setting::get('staff_hero_title_suffix', 'Learner.'),
            'hero_desc' => Setting::get(
                'staff_hero_desc',
                'Our teachers are more than subject experts — they are mentors, role models and lifelong guides who nurture curiosity, build confidence and inspire every child to excel in academics and in life.'
            ),
            'hero_image' => Setting::get('staff_hero_image', 'assets/images/about-hero-building.jpg'),

            'stat1_num' => Setting::get('staff_stat1_num', '80+'),
            'stat1_label' => Setting::get('staff_stat1_label', 'Faculty'),
            'stat2_num' => Setting::get('staff_stat2_num', '10+'),
            'stat2_label' => Setting::get('staff_stat2_label', 'Departments'),
            'stat3_num' => Setting::get('staff_stat3_num', '10+'),
            'stat3_label' => Setting::get('staff_stat3_label', 'Years Average Experience'),
            'stat4_num' => Setting::get('staff_stat4_num', '100%'),
            'stat4_label' => Setting::get('staff_stat4_label', 'Trained Teachers'),

            'cta_eyebrow' => Setting::get('staff_cta_eyebrow', 'JOIN OUR TEAM'),
            'cta_title_prefix' => Setting::get('staff_cta_title_prefix', 'Want to Teach with'),
            'cta_title_highlight' => Setting::get('staff_cta_title_highlight', 'Us?'),
            'cta_desc' => Setting::get(
                'staff_cta_desc',
                'We are always looking for passionate educators who believe in creating brighter futures. Explore open roles or share your CV with us.'
            ),
            'cta_btn1_text' => Setting::get('staff_cta_btn1_text', 'See Open Roles'),
            'cta_btn1_url' => Setting::get('staff_cta_btn1_url', ''),
            'cta_btn2_text' => Setting::get('staff_cta_btn2_text', 'Send Your CV'),
            'cta_btn2_email' => Setting::get('staff_cta_btn2_email', 'principal.advaita2019@gmail.com'),
            'cta_image' => Setting::get('staff_cta_image', 'assets/images/about-cta-students-trio.png'),

            'showcase_title_line1' => Setting::get('staff_showcase_title_line1', 'Take a closer look'),
            'showcase_title_prefix' => Setting::get('staff_showcase_title_prefix', 'at life at'),
            'showcase_title_highlight' => Setting::get('staff_showcase_title_highlight', 'Advaita.'),
            'showcase_desc' => Setting::get(
                'staff_showcase_desc',
                'Visit our campus to meet our faculty, experience our learning environment and see how we shape brighter futures.'
            ),
            'showcase_img1' => Setting::get('staff_showcase_img1', 'assets/images/staff-thumb-1.jpg'),
            'showcase_img2' => Setting::get('staff_showcase_img2', 'assets/images/staff-thumb-2.jpg'),
            'showcase_img3' => Setting::get('staff_showcase_img3', 'assets/images/staff-thumb-3.jpg'),
            'showcase_btn1_text' => Setting::get('staff_showcase_btn1_text', 'Book a Campus Visit'),
            'showcase_btn1_url' => Setting::get('staff_showcase_btn1_url', ''),
            'showcase_btn2_text' => Setting::get('staff_showcase_btn2_text', 'Watch Campus Video'),
            'showcase_btn2_url' => Setting::get('staff_showcase_btn2_url', ''),
        ];

        return view('pages.our-staff', compact('seo', 'staffMembers', 'staffHeader', 'content'));
    }

    public function academics(): View
    {
        $seo = $this->getPageSeo(
            'academics',
            'Academics & Curriculum - Advaita School of Excellence, Parbhani',
            'Explore the CBSE academic curriculum, pedagogical approach, STEAM education, language labs, and developmental stages from Kindergarten to Class 10.',
            'CBSE curriculum Parbhani, academic programmes, STEAM labs, robotics education, school syllabus'
        );

        $content = [
            'hero_badge' => Setting::get('academics_hero_badge', 'OUR ACADEMICS'),
            'hero_title' => Setting::get('academics_hero_title', 'A Strong Foundation for a Brighter Tomorrow.'),
            'hero_desc' => Setting::get('academics_hero_desc', 'A thoughtfully designed curriculum that nurtures curiosity, builds strong concepts and prepares students for lifelong success.'),
            'affiliation_line' => Setting::get('academics_curriculum_affiliation', 'Affiliated with the Central Board of Secondary Education (CBSE), New Delhi. Affiliation No: 1130920.'),
            'cta_headline' => Setting::get('academics_cta_headline', 'Give Your Child the Advaita Advantage.'),
            'cta_subtext' => Setting::get('academics_cta_subtext', 'A strong academic foundation today, for a brighter and bolder tomorrow.'),

            // Imagery
            'hero_image' => Setting::get('academics_hero_image', 'assets/images/about-cta-students-clean.png'),
            'stream_image' => Setting::get('academics_stream_image', 'assets/images/about-philosophy-student.jpg'),
            'activity_image' => Setting::get('academics_activity_image', 'assets/images/about-story-student.jpg'),
        ];

        $prePrimaryProgrammes = AcademicProgramme::active()->byStage('pre_primary')->get();
        $primaryProgrammes = AcademicProgramme::active()->byStage('primary')->get();
        $secondaryProgrammes = AcademicProgramme::active()->byStage('secondary')->get();

        return view('pages.academics', compact('seo', 'content', 'prePrimaryProgrammes', 'primaryProgrammes', 'secondaryProgrammes'));
    }

    public function prePrimary(): View
    {
        $seo = $this->getPageSeo(
            'pre_primary',
            'Pre-Primary Wing (Play Group, Nursery, LKG, UKG) - Advaita School of Excellence, Parbhani',
            'Dedicated Pre-Primary landing page showcasing our play-based early learning curriculum, child-friendly facilities, and upcoming state-of-the-art new school building.',
            'Pre-Primary school Parbhani, Play Group Nursery admission Parbhani, Kindergarten CBSE, play school, early childhood education'
        );

        $content = [
            'hero_badge' => Setting::get('pre_hero_badge', 'FOUNDATIONAL STAGE · PRE-PRIMARY WING (PLAY GROUP · NURSERY · LKG · UKG)'),
            'hero_title' => Setting::get('pre_hero_title', 'Nurturing Curiosity in their'),
            'hero_highlight' => Setting::get('pre_hero_highlight', 'Wonder-Filled Years.'),
            'hero_subtitle' => Setting::get('pre_hero_subtitle', 'A joyful, play-based early childhood environment blending Montessori methods, sensory learning, and creative discovery.'),
            'hero_image' => Setting::get('pre_hero_image', 'assets/images/gallery/pre-primary-hero-collage.jpg'),

            // Panchakosha Vikas Section
            'panchakosha_badge' => Setting::get('pre_panchakosha_badge', 'NEP 2020 & NCF-FS COMPLIANT · AGES 3–6 YEARS'),
            'panchakosha_title' => Setting::get('pre_panchakosha_title', 'Aligned with NEP 2020 & NCF-FS for Holistic Development'),
            'panchakosha_highlight' => Setting::get('pre_panchakosha_highlight', '— Focusing on Panchakosha Vikas for children 3–6 years.'),
            'panchakosha_desc' => Setting::get('pre_panchakosha_desc', 'Rooted in the National Curriculum Framework for Foundational Stage (NCF-FS), our joyful early-years pedagogy nurtures all five layers of human potential through experiential play, loving care, and active sensory immersion.'),

            'kosha_1_title' => Setting::get('pre_kosha_1_title', 'Annamaya Kosha'),
            'kosha_1_desc' => Setting::get('pre_kosha_1_desc', 'Physical Health & Nutrition'),
            'kosha_1_image' => Setting::get('pre_kosha_1_image', 'assets/images/panchakosha/annamaya.png'),

            'kosha_2_title' => Setting::get('pre_kosha_2_title', 'Pranamaya Kosha'),
            'kosha_2_desc' => Setting::get('pre_kosha_2_desc', 'Breath, Vitality & Gross Motor'),
            'kosha_2_image' => Setting::get('pre_kosha_2_image', 'assets/images/panchakosha/pranamaya.png'),

            'kosha_3_title' => Setting::get('pre_kosha_3_title', 'Manomaya Kosha'),
            'kosha_3_desc' => Setting::get('pre_kosha_3_desc', 'Emotional Warmth & Peer Care'),
            'kosha_3_image' => Setting::get('pre_kosha_3_image', 'assets/images/panchakosha/manomaya.png'),

            'kosha_4_title' => Setting::get('pre_kosha_4_title', 'Vijnanamaya Kosha'),
            'kosha_4_desc' => Setting::get('pre_kosha_4_desc', 'Curiosity, Phonics & FLN Logic'),
            'kosha_4_image' => Setting::get('pre_kosha_4_image', 'assets/images/panchakosha/vijnanamaya.png'),

            'kosha_5_title' => Setting::get('pre_kosha_5_title', 'Anandamaya Kosha'),
            'kosha_5_desc' => Setting::get('pre_kosha_5_desc', 'Pure Joy, Wonder & Creativity'),
            'kosha_5_image' => Setting::get('pre_kosha_5_image', 'assets/images/panchakosha/anandamaya.png'),

            // 3 Institutional Pillars
            'pillar_1_title' => Setting::get('pre_pillar_1_title', 'Safety First'),
            'pillar_1_image' => Setting::get('pre_pillar_1_image', 'assets/images/fac-transport.jpg'),
            'pillar_2_title' => Setting::get('pre_pillar_2_title', 'Health & Hygiene'),
            'pillar_2_image' => Setting::get('pre_pillar_2_image', 'assets/images/gallery/gallery-splash-pool-fun.jpg'),
            'pillar_3_title' => Setting::get('pre_pillar_3_title', 'CBSE & NEP 2020 Ready'),
            'pillar_3_image' => Setting::get('pre_pillar_3_image', 'assets/images/gallery/gallery-foundation-achievers.jpg'),

            // Facilities Gallery
            'facilities_badge' => Setting::get('pre_facilities_badge', 'Infrastructure Highlights'),
            'facilities_title' => Setting::get('pre_facilities_title', 'Classrooms, Play Lawns &'),
            'facilities_highlight' => Setting::get('pre_facilities_highlight', 'Activity Spaces'),
            'facilities_desc' => Setting::get('pre_facilities_desc', 'Every square foot is thoughtfully child-proofed, colorfully curated, and equipped with safe learning instruments to inspire creativity.'),
            'fac_img_1' => Setting::get('pre_fac_img_1', 'assets/images/gallery/gallery-crawl-tunnel-kids.jpg'),
            'fac_img_2' => Setting::get('pre_fac_img_2', 'assets/images/gallery/gallery-art-studio-origami-planes.jpg'),
            'fac_img_3' => Setting::get('pre_fac_img_3', 'assets/images/gallery/gallery-hula-hoop-kid.jpg'),

            // Early Childhood Journeys / Experiences Section Header
            'exp_badge' => Setting::get('pre_exp_badge', 'Colorful Early Childhood Journeys'),
            'exp_title' => Setting::get('pre_exp_title', 'Every Day A'),
            'exp_highlight' => Setting::get('pre_exp_highlight', 'Joyful Adventure'),
            'exp_subtitle' => Setting::get('pre_exp_subtitle', 'Live moments from our classrooms, labs, lawns, and play zones — each capturing child-centered, screen-balanced experiential joy.'),

            // CTA Helpline
            'cta_eyebrow' => Setting::get('pre_cta_eyebrow', 'ADMISSIONS OPEN FOR SESSION 2027–28'),
            'cta_headline' => Setting::get('pre_cta_headline', 'Give Your Child the'),
            'cta_highlight' => Setting::get('pre_cta_highlight', 'Best Start in Life.'),
            'cta_subtext' => Setting::get('pre_cta_subtext', 'Admissions are now open for Play Group, Nursery, LKG, and UKG for the upcoming academic session. Limited seats per batch to preserve our 1:35 educator ratio.'),
            'cta_hours' => Setting::get('pre_cta_hours', 'Monday – Saturday (8:00 AM – 3:00 PM)'),

            // Upcoming New Building & Facilities (legacy / hidden)
            'new_building_badge' => Setting::get('pre_new_building_badge', 'COMING SOON · SESSION 2026'),
            'new_building_title' => Setting::get('pre_new_building_title', 'Our State-of-the-Art New Pre-Primary Wing'),
            'new_building_desc' => Setting::get('pre_new_building_desc', 'Designed specifically for early learners with air-conditioned thematic classrooms, splash pool, indoor sensory play stations, and child-safe infrastructure.'),
            'new_building_status' => Setting::get('pre_new_building_status', 'Under Construction · Opening for Next Academic Session'),
            'play_facilities_desc' => Setting::get('pre_play_facilities_desc', 'Spacious outdoor lawn playgrounds, splash pool, ball pool, crawl tunnels, and soft play areas engineered for safe motor skill development.'),
            'safety_hygiene_desc' => Setting::get('pre_safety_hygiene_desc', 'Round-the-clock CCTV surveillance, child-safe rounded furniture, sanitized play equipment, and dedicated female caretakers for compassionate supervision.'),
            'building_image' => Setting::get('pre_building_image', 'assets/images/gallery/campus-building.png'),
            'play_image' => Setting::get('pre_play_image', 'assets/images/gallery/gallery-splash-pool-kids-play.jpg'),
            'classroom_image' => Setting::get('pre_classroom_image', 'assets/images/gallery/gallery-art-circle-kids.jpg'),
        ];

        $experienceDefaults = [
            1 => ['theme' => 'theme-green', 'icon' => 'fa-solid fa-seedling', 'image' => 'assets/images/gallery/gallery-parachute-lawn-building.jpg', 'badge' => 'Nature & Empathy', 'title' => 'Mini Pet Corner & Organic Gardening Patch', 'desc' => 'Designed for empathy and nature connect. Toddlers nurture potted botanicals, water micro-greens, interact with gentle mini-pets, and form an early love for Mother Earth.', 'tags' => 'Empathy Connect, Green Patch, Nature Loving'],
            2 => ['theme' => 'theme-blue', 'icon' => 'fa-solid fa-book-open-reader', 'image' => 'assets/images/gallery/gallery-classroom-learning.jpg', 'badge' => 'Phonics & Reading', 'title' => 'Phonics & Language Lab / Reading Nook', 'desc' => 'Jolly Phonics based early reading programme. Multi-sensory sound blending, large picture books, tactile letter tracing, and cozy storytelling floor nests.', 'tags' => 'Jolly Phonics, Reading Nook, Sound Blending'],
            3 => ['theme' => 'theme-aqua', 'icon' => 'fa-solid fa-water', 'image' => 'assets/images/gallery/gallery-splash-pool-kids-play.jpg', 'badge' => 'Water & Sand Zone', 'title' => 'Sensory Sand Pit & Water Play Zone', 'desc' => 'Safe, shallow splash pool for summer water drills, kinetic sand pits, and pouring channels that build tactile brain pathways under certified lady supervision.', 'tags' => 'Splash Pool, Sand Sculpting, Sensory Touch'],
            4 => ['theme' => 'theme-orange', 'icon' => 'fa-solid fa-shapes', 'image' => 'assets/images/gallery/gallery-painted-hands-girl.jpg', 'badge' => 'Sensory & Hands-On', 'title' => 'Sensory & Hands-On Play', 'desc' => 'Montessori sensorial cylinders, textured fabrics, safe non-toxic finger colors, and therapeutic clay sculpting that build fine-motor agility and neural connections.', 'tags' => 'Montessori Blocks, Clay Modeling, Tactile Art'],
            5 => ['theme' => 'theme-purple', 'icon' => 'fa-solid fa-puzzle-piece', 'image' => 'assets/images/gallery/gallery-math-science-lab.jpg', 'badge' => 'Early STEAM', 'title' => 'Early STEAM & Puzzle Play', 'desc' => 'Age-appropriate STEM kits, giant building blocks, gear sets, spatial geometry sorting, and cognitive brain puzzles that spark early logic and mathematical curiosity.', 'tags' => 'STEM Kits, Brain Puzzles, Spatial Logic'],
            6 => ['theme' => 'theme-pink', 'icon' => 'fa-solid fa-wand-magic-sparkles', 'image' => 'assets/images/gallery/gallery-art-circle-kids.jpg', 'badge' => 'Story Magic', 'title' => 'Language & Story Magic', 'desc' => 'Jolly Phonics, Picture Talk circles, storytelling hand puppets, rhyme theatrette, and confidence-building Show-and-Tell sessions where every little voice is celebrated.', 'tags' => 'Picture Talk, Show & Tell, Puppet Stories'],
            7 => ['theme' => 'theme-coral', 'icon' => 'fa-solid fa-music', 'image' => 'assets/images/gallery/dance.jpg', 'badge' => 'Dance & Movement', 'title' => 'Music, Dance & Movement', 'desc' => 'For rhythm and gross motor skills. Free rhythmic dancing, Orff percussion instruments, action songs, and guided physical agility games that build body coordination.', 'tags' => 'Gross Motor, Rhythm Play, Creative Dance'],
            8 => ['theme' => 'theme-gold', 'icon' => 'fa-solid fa-heart', 'image' => 'assets/images/gallery/gallery-parachute-activity.jpg', 'badge' => 'Values & Life Skills', 'title' => 'Value & Life Skills', 'desc' => 'Sharing, Gratitude, and Good Manners. Guided daily peer circles where children practice shoe rack tidying, snack time gratitude, gentle words, and caring friendships.', 'tags' => 'Sharing & Care, Gratitude, Good Manners'],
            9 => ['theme' => 'theme-indigo', 'icon' => 'fa-solid fa-tv', 'image' => 'assets/images/fac-smart-class.jpg', 'badge' => 'Guided Smart Tech', 'title' => 'Screen-Free Smart Learning', 'desc' => 'Interactive smart panels with limited, teacher-guided use. We preserve healthy eyes with short audio-visual phonics sessions while prioritizing physical, touch-based instruments.', 'tags' => 'Interactive Panels, Guided Sessions, Eye Safe'],
        ];

        $experienceCards = [];
        foreach ($experienceDefaults as $idx => $def) {
            $rawTags = (string) Setting::get("pre_exp_{$idx}_tags", $def['tags']);
            $experienceCards[] = [
                'theme' => $def['theme'],
                'icon' => $def['icon'],
                'image' => Setting::get("pre_exp_{$idx}_image", $def['image']),
                'badge' => Setting::get("pre_exp_{$idx}_badge", $def['badge']),
                'title' => Setting::get("pre_exp_{$idx}_title", $def['title']),
                'desc' => Setting::get("pre_exp_{$idx}_desc", $def['desc']),
                'tags' => array_values(array_filter(array_map('trim', explode(',', $rawTags)))),
            ];
        }

        $site = Setting::siteSummary();
        $programmes = AcademicProgramme::active()->byStage('pre_primary')->get();

        return view('pages.academics.pre-primary', compact('seo', 'content', 'experienceCards', 'programmes', 'site'));
    }

    public function primary(): View
    {
        $seo = $this->getPageSeo(
            'primary',
            'Primary School (Classes 1 to 5) - Advaita School of Excellence, Parbhani',
            'Explore our primary curriculum (Classes 1-5) featuring foundational CBSE academics, integrated Abacus & mental arithmetic, Olympiad mentorship, and experiential activities.',
            'Primary school Parbhani, CBSE Class 1 to 5, Abacus school Parbhani, Olympiad coaching school, primary academics'
        );

        $content = [
            'hero_badge' => Setting::get('primary_hero_badge', 'PRIMARY WING (CLASSES 1 TO 5)'),
            'hero_title' => Setting::get('primary_hero_title', 'Building Strong Fundamentals in'),
            'hero_highlight' => Setting::get('primary_hero_highlight', 'Young Inquiring Minds.'),
            'hero_desc' => Setting::get('primary_hero_desc', 'Empowering primary students with deep conceptual clarity, linguistic confidence, and competitive exam readiness through joyful learning.'),
            'abacus_title' => Setting::get('primary_abacus_title', 'Abacus & Mental Arithmetic Programme'),
            'abacus_desc' => Setting::get('primary_abacus_desc', 'Integrated into the weekly curriculum to stimulate both brain hemispheres, enhance concentration, and build lightning-fast numerical calculation skills.'),
            'olympiad_title' => Setting::get('primary_olympiad_title', 'National & International Olympiad Mentorship'),
            'olympiad_desc' => Setting::get('primary_olympiad_desc', 'Structured training for SOF NSO, IMO, NCO, and IEO competitions with regular mock tests, concept worksheets, and state/national awards.'),

            // Imagery
            'hero_image' => Setting::get('primary_hero_image', 'assets/images/gallery/gallery-classroom-learning.jpg'),
            'abacus_image' => Setting::get('primary_abacus_image', 'assets/images/gallery/gallery-math-science-lab.jpg'),
            'activity_image' => Setting::get('primary_activity_image', 'assets/images/gallery/gallery-foundation-achievers.jpg'),
        ];

        $programmes = AcademicProgramme::active()->byStage('primary')->get();

        return view('pages.academics.primary', compact('seo', 'content', 'programmes'));
    }

    public function secondary(): View
    {
        $seo = $this->getPageSeo(
            'secondary',
            'NEET/JEE Foundation Wing (Grades 6 to 10) - Advaita School of Excellence, Parbhani',
            'NEET/JEE Foundation Wing CBSE education (Grades 6-10) with integrated NEET/IIT Foundation, advanced science laboratories, 100% board exam pass rate, and competitive mentoring.',
            'NEET/JEE Foundation Wing CBSE Parbhani, Grade 6 to 10, IIT foundation school Parbhani, NEET foundation, CBSE board exam toppers'
        );

        $content = [
            'hero_badge' => Setting::get('secondary_hero_badge', 'NEET/JEE FOUNDATION WING (GRADES 6 TO 10)'),
            'hero_title' => Setting::get('secondary_hero_title', 'CBSE Excellence & NEET / IIT'),
            'hero_highlight' => Setting::get('secondary_hero_highlight', 'Foundation Pathways.'),
            'hero_desc' => Setting::get('secondary_hero_desc', 'A rigorous secondary programme designed to build top board scores and instill early competitive mastery for India\'s premier entrance examinations.'),
            'iit_title' => Setting::get('secondary_iit_title', 'Dedicated NEET / IIT Foundation Programme'),
            'iit_desc' => Setting::get('secondary_iit_desc', 'Integrated coaching with CBSE academics, focusing on advanced conceptual problem solving, higher-order thinking skills (HOTS), and diagnostic testing.'),
            'board_title' => Setting::get('secondary_board_title', '100% Board Pass Record with District Toppers'),
            'board_desc' => Setting::get('secondary_board_desc', 'Class 10 CBSE Board Examinations delivered with 100% pass rates, over 35% students scoring above 90%, and district first rank triumphs.'),

            // Imagery
            'hero_image' => Setting::get('secondary_hero_image', 'assets/images/fac-science-lab.jpg'),
            'iit_image' => Setting::get('secondary_iit_image', 'assets/images/gallery/academic-learning.png'),
            'lab_image' => Setting::get('secondary_lab_image', 'assets/images/gallery/robotics-lab.png'),
        ];

        $programmes = AcademicProgramme::active()->byStage('secondary')->get();

        return view('pages.academics.secondary', compact('seo', 'content', 'programmes'));
    }

    public function results(Request $request): View
    {
        $seo = $this->getPageSeo(
            'results',
            'Board Results & Achievements - Advaita School of Excellence, Parbhani',
            'Discover the exemplary academic results, Class 10 CBSE board performance, 100% passing record, and national Olympiad achievements of Advaita students.',
            'Advaita board results, CBSE 10th result Parbhani, school toppers, 100% board passing record'
        );

        $content = [
            'badge' => Setting::get('results_hero_badge', 'OUR PERFORMANCE'),
            'title' => Setting::get('results_hero_title', 'Results that'),
            'subtitle' => Setting::get('results_hero_subtitle', 'speak for themselves.'),
            'hero_desc' => Setting::get('results_hero_desc', 'Year after year, our students continue to excel, making us proud with outstanding academic results.'),
            'pass_rate' => Setting::get('results_stat_pass_rate', '100%'),
            'stat_90_plus' => Setting::get('results_stat_90_plus', '35%'),
            'stat_80_plus' => Setting::get('results_stat_80_plus', '~33%'),
            'top_score' => Setting::get('results_stat_top_percentage', '98.40%'),
            'excellence_title' => Setting::get('results_excellence_title', 'Consistent Academic Excellence'),
            'excellence_desc' => Setting::get('results_excellence_desc', 'Our results reflect the hard work of our students, the guidance of our teachers and the trust of our parents. Together, we continue to set higher benchmarks.'),

            // Imagery
            'hero_image' => Setting::get('results_hero_image', 'assets/images/results-hero-campus-right.jpg'),
            'poster_toppers' => Setting::get('results_poster_toppers', 'assets/images/results-poster-toppers.jpg'),
            'poster_achievers' => Setting::get('results_poster_achievers', 'assets/images/results-poster-achievers.jpg'),
            'poster_full' => Setting::get('results_poster_full', 'assets/images/results-posters-full.jpg'),
        ];

        $selectedCategory = $request->query('category', 'all');
        $selectedYear = $request->query('year', 'all');

        $query = AcademicResult::active();

        if ($selectedCategory !== 'all' && array_key_exists($selectedCategory, AcademicResult::CATEGORIES)) {
            $query->where('category', $selectedCategory);
        }

        if ($selectedYear !== 'all') {
            $query->where('academic_year', $selectedYear);
        }

        $results = $query->get();
        $categories = AcademicResult::CATEGORIES;
        $academicYears = AcademicResult::distinct()->pluck('academic_year')->sortDesc()->values()->all();
        if (empty($academicYears)) {
            $academicYears = ['2025-26', '2024-25'];
        }

        // Category counts for badges
        $categoryCounts = [
            'all' => AcademicResult::where('is_active', true)->count(),
        ];
        foreach (array_keys($categories) as $cat) {
            $categoryCounts[$cat] = AcademicResult::where('is_active', true)->where('category', $cat)->count();
        }

        $featuredResults = AcademicResult::active()->featured()->take(3)->get();

        return view('pages.results', compact(
            'seo',
            'content',
            'results',
            'categories',
            'academicYears',
            'selectedCategory',
            'selectedYear',
            'categoryCounts',
            'featuredResults'
        ));
    }

    /**
     * Display the combined How to Apply page (Quick Inquiry Form + Admission Info & Guidelines).
     */
    public function howToApply(): View
    {
        $infoData = $this->admissionInfo()->getData();
        $guidelinesData = $this->admissionGuidelines()->getData();

        $seo = $this->getPageSeo(
            'how_to_apply',
            'How to Apply & Admission Guidelines - Advaita School of Excellence, Parbhani',
            'Submit a quick admission enquiry and explore complete CBSE admission steps, age criteria, required documents, and guidelines for Pre-Primary to Grade 10 at Advaita School of Excellence.',
            'How to apply Advaita School Parbhani, CBSE admission enquiry, school admission process, age criteria, required documents'
        );

        return view('pages.how-to-apply', array_merge(
            $infoData,
            [
                'content' => array_merge($guidelinesData['content'] ?? [], $infoData['content'] ?? []),
                'guidelinesContent' => $guidelinesData['content'] ?? [],
                'cutoffDate' => $guidelinesData['cutoffDate'] ?? '30 June',
                'ageCriteria' => $guidelinesData['ageCriteria'] ?? [],
                'phasedSchedule' => $guidelinesData['phasedSchedule'] ?? [],
                'requiredDocuments' => $guidelinesData['requiredDocuments'] ?? [],
                'procedureSteps' => $guidelinesData['procedureSteps'] ?? [],
                'classEligibility' => $guidelinesData['classEligibility'] ?? [],
                'importantInstructions' => $guidelinesData['importantInstructions'] ?? [],
                'seo' => $seo,
            ]
        ));
    }

    public function admissionInfo(): View
    {
        $seo = $this->getPageSeo(
            'admission_info',
            'Admission Information (2027-28) - Advaita School of Excellence',
            'Comprehensive admission guidelines, eligibility criteria, document requirements, admission process, transport facilities, uniform guidelines, and quick enquiry for Nursery to Class 10.',
            'School admissions Parbhani, CBSE admission 2027-28, Nursery admission, Class 1 to 10 school admission, school transport Parbhani'
        );

        $academicYear = $this->resolveAcademicYear(Setting::get('admission_academic_year'));
        $counsellorName = Setting::get('admission_counsellor_name', 'Ms. Vaishnavi');
        $counsellorPhone = Setting::get('admission_counsellor_phone', '9689898973');
        $schoolPhone1 = Setting::get('admission_school_phone1', '9689898973');
        $schoolPhone2 = Setting::get('admission_school_phone2', '9146066216');
        $contactPhone = $counsellorPhone;
        $contactEmail = Setting::get('contact_email', 'admissions@advaita.edu.in');
        $campusAddress = Setting::get('school_official_address', 'Near Sanmati Campus, Jintur Road, Parbhani, Maharashtra – 431401');
        $whatsappNumber = Setting::get('admission_whatsapp_number', '9689898973');
        $whatsappMessage = Setting::get(
            'admission_whatsapp_message',
            'Hello, I would like to enquire about school admission. Please share the admission process, eligibility criteria, required documents, and fee structure.'
        );
        $whatsappUrl = 'https://wa.me/91'.preg_replace('/[^0-9]/', '', $whatsappNumber).'?text='.rawurlencode($whatsappMessage);
        $directionsUrl = Setting::get(
            'school_maps_directions_url',
            'https://www.google.com/maps/dir/?api=1&destination=Advaita+School+of+Excellence,+Jintur+Road,+Parbhani,+Maharashtra+431401'
        );

        $content = [
            // Hero Section
            'hero_badge' => Setting::get('admission_hero_badge', 'ADMISSIONS'),
            'hero_title' => Setting::get('admission_hero_title', "Begin Your Child's Journey at"),
            'hero_highlight' => Setting::get('admission_hero_highlight', 'Advaita.'),
            'hero_desc' => Setting::get('admission_hero_desc', 'A simple, transparent and supportive admission process designed to help your child take the right step towards a brighter future.'),
            'hero_script' => Setting::get('admission_hero_script', 'More Than A School'),
            'hero_image' => Setting::get('admission_hero_image', 'assets/images/admission-hero-design.jpg'),
            'hero_students_image' => Setting::get('admission_hero_students_image', 'assets/images/about-cta-students-clean.png'),
            'hero_building_image' => Setting::get('admission_hero_building_image', 'assets/images/about-hero-building.jpg'),

            // The Admission Process Section
            'process_eyebrow' => Setting::get('admission_process_eyebrow', '— THE ADMISSION PROCESS —'),
            'process_title' => Setting::get('admission_process_title', 'From application to'),
            'process_highlight' => Setting::get('admission_process_highlight', 'welcome,'),
            'process_suffix' => Setting::get('admission_process_suffix', 'in five clear steps.'),
            'process_desc' => Setting::get('admission_process_desc', 'Admission is open to all children, irrespective of caste, creed or community, and decisions are communicated transparently, on merit and fit.'),

            // Guidelines Section
            'guidelines_eyebrow' => Setting::get('admission_guidelines_eyebrow', '— ADMISSION INFORMATION —'),
            'guidelines_title' => Setting::get('admission_guidelines_title', 'Guidelines for a smooth start at'),
            'guidelines_highlight' => Setting::get('admission_guidelines_highlight', 'Advaita.'),
            'guidelines_desc' => Setting::get('admission_guidelines_desc', 'We welcome applications from aspiring learners who are eager to grow in a nurturing and future-focused environment. Our admission process is fair, transparent and designed to ensure the best fit for every child.'),
            'guidelines_image' => Setting::get('admission_guidelines_image', 'assets/images/admission-guidelines-student.jpg'),

            // 4 Mini Feature Cards
            'feature1_title' => Setting::get('admission_feature1_title', 'Classes Offered'),
            'feature1_desc' => Setting::get('admission_feature1_desc', 'Nursery to Class X (As per availability)'),
            'feature2_title' => Setting::get('admission_feature2_title', 'Eligibility'),
            'feature2_desc' => Setting::get('admission_feature2_desc', 'Age-appropriate as per class guidelines'),
            'feature3_title' => Setting::get('admission_feature3_title', 'Selection Process'),
            'feature3_desc' => Setting::get('admission_feature3_desc', 'Based on interaction and assessment (as applicable)'),
            'feature4_title' => Setting::get('admission_feature4_title', 'Important Dates'),
            'feature4_desc' => preg_replace('/202[0-6][–\-\/](?:20)?2[0-7]/', $academicYear, Setting::get('admission_feature4_desc', 'Admissions open for the academic session '.$academicYear)),

            // Documents Required Section
            'docs_eyebrow' => Setting::get('admission_docs_eyebrow', '— DOCUMENTS REQUIRED —'),
            'docs_title' => Setting::get('admission_docs_title', 'Documents Required for a'),
            'docs_highlight' => Setting::get('admission_docs_highlight', 'faster process.'),
            'docs_desc' => Setting::get('admission_docs_desc', 'Please carry self-attested photocopies of the following documents at the time of admission.'),
            'docs_image' => Setting::get('admission_docs_image', 'assets/images/admission-required-documents.jpg'),

            // Two Action Cards
            'qe_tag' => Setting::get('admission_qe_tag', 'QUICK ENQUIRY REGISTRATION'),
            'qe_title' => Setting::get('admission_qe_title', "Share a few details and we'll get in touch."),
            'qe_desc' => Setting::get('admission_qe_desc', 'Fill in your basic details and our admissions team will connect with you shortly.'),
            'qe_btn' => Setting::get('admission_qe_btn', 'Quick Enquiry Form'),
            'qe_graphic' => Setting::get('admission_qe_graphic', 'assets/images/admission-qe-graphic.png'),

            'online_tag' => Setting::get('admission_online_tag', 'ONLINE ADMISSION REGISTRATION'),
            'online_title' => Setting::get('admission_online_title', 'Ready to apply? Complete the online form.'),
            'online_desc' => Setting::get('admission_online_desc', 'Fill in the detailed application form to formally register your ward for admission.'),
            'online_btn' => Setting::get('admission_online_btn', 'Apply Online'),
            'online_graphic' => Setting::get('admission_online_graphic', 'assets/images/admission-online-graphic.png'),

            // Fee Structure Section
            'fee_eyebrow' => Setting::get('admission_fee_eyebrow', '— FEE STRUCTURE —'),
            'fee_title' => Setting::get('admission_fee_title', 'Fees, paid in'),
            'fee_highlight' => Setting::get('admission_fee_highlight', 'simple terms.'),
            'fee_desc' => Setting::get('admission_fee_desc', 'Our fee structure is designed to be fair, transparent and value-driven.'),
            'fee_band1_title' => Setting::get('admission_fee_band1_title', 'Classes I to V'),
            'fee_band1_subtitle' => Setting::get('admission_fee_band1_subtitle', 'Strong foundation for a bright future.'),
            'fee_band2_title' => Setting::get('admission_fee_band2_title', 'Classes VI to X'),
            'fee_band2_subtitle' => Setting::get('admission_fee_band2_subtitle', 'Empowering learners for higher goals.'),

            'fee_info1_title' => Setting::get('admission_fee_info1_title', 'Annual Fee Details'),
            'fee_info1_desc' => Setting::get('admission_fee_info1_desc', 'Tuition, development and other charges'),
            'fee_info2_title' => Setting::get('admission_fee_info2_title', 'Transport Charges'),
            'fee_info2_desc' => Setting::get('admission_fee_info2_desc', 'Route-wise transport facility details'),
            'fee_info3_title' => Setting::get('admission_fee_info3_title', 'Payment Schedule'),
            'fee_info3_desc' => Setting::get('admission_fee_info3_desc', 'Term-wise / annual payment options'),
            'fee_info4_title' => Setting::get('admission_fee_info4_title', 'Important Notes'),
            'fee_info4_desc' => Setting::get('admission_fee_info4_desc', 'Fees are subject to the school policy for the academic session.'),

            // Pre-Footer Peach CTA
            'cta_pill' => Setting::get('admission_cta_pill', "LET'S BEGIN TOGETHER"),
            'cta_title' => Setting::get('admission_cta_title', 'Ready to take the first step?'),
            'cta_desc' => Setting::get('admission_cta_desc', 'Apply now and give your child the opportunity to grow, learn and excel at Advaita.'),
            'cta_primary_btn' => Setting::get('admission_cta_primary_btn', 'Apply for Admission'),
            'cta_secondary_btn' => Setting::get('admission_cta_secondary_btn', 'Schedule a Campus Visit'),
        ];

        $admissionSteps = [
            [
                'step' => '01',
                'badge_class' => 'step-pill-orange',
                'icon_class' => 'step-icon-orange',
                'icon' => Setting::get('admission_step1_icon', 'fa-solid fa-laptop'),
                'title' => Setting::get('admission_step1_title', 'Admission Information'),
                'desc' => Setting::get('admission_step1_desc', 'Find details about admission guidelines, eligibility criteria and important dates.'),
                'target' => '#admission-guidelines',
                'action_type' => 'scroll',
            ],
            [
                'step' => '02',
                'badge_class' => 'step-pill-teal',
                'icon_class' => 'step-icon-teal',
                'icon' => Setting::get('admission_step2_icon', 'fa-solid fa-file-lines'),
                'title' => Setting::get('admission_step2_title', 'Documents Required'),
                'desc' => Setting::get('admission_step2_desc', 'Get the complete list of documents needed for admission.'),
                'target' => '#required-documents',
                'action_type' => 'scroll',
            ],
            [
                'step' => '03',
                'badge_class' => 'step-pill-purple',
                'icon_class' => 'step-icon-purple',
                'icon' => Setting::get('admission_step3_icon', 'fa-solid fa-users'),
                'title' => Setting::get('admission_step3_title', 'Quick Enquiry Registration'),
                'desc' => Setting::get('admission_step3_desc', 'A short form to share basic details and connect with our admissions team.'),
                'target' => 'modal',
                'action_type' => 'enquiry_modal',
            ],
            [
                'step' => '04',
                'badge_class' => 'step-pill-green',
                'icon_class' => 'step-icon-green',
                'icon' => Setting::get('admission_step4_icon', 'fa-solid fa-clipboard-user'),
                'title' => Setting::get('admission_step4_title', 'Online Admission Registration'),
                'desc' => Setting::get('admission_step4_desc', 'A detailed form for parents who wish to formally register their ward for admission.'),
                'target' => route('online-registration'),
                'action_type' => 'link',
            ],
            [
                'step' => '05',
                'badge_class' => 'step-pill-gold',
                'icon_class' => 'step-icon-gold',
                'icon' => Setting::get('admission_step5_icon', 'fa-solid fa-coins'),
                'title' => Setting::get('admission_step5_title', 'Fee Structure'),
                'desc' => Setting::get('admission_step5_desc', 'Class-wise fee details and payment schedule.'),
                'target' => '#fee-structure',
                'action_type' => 'scroll',
            ],
        ];

        try {
            $primaryFees = FeeStructure::where('wing', 'primary')->orderBy('order')->get();
            $secondaryFees = FeeStructure::where('wing', 'secondary')->orderBy('order')->get();
        } catch (\Throwable $e) {
            $primaryFees = collect();
            $secondaryFees = collect();
        }
        $feePolicyNote = Setting::get('fee_installments_note', 'Fees can be conveniently paid in three term-wise installments or an annual one-time payment with special benefits.');
        $feeTransparencyNote = Setting::get('fee_transparency_note', 'No hidden charges or mandatory surprise fees. Detailed receipts are issued for all transactions.');

        $classList = ['Nursery', 'LKG', 'UKG'];
        for ($i = 1; $i <= 10; $i++) {
            $classList[] = "Class {$i}";
        }

        $eligibilityList = [
            [
                'grade' => 'Nursery',
                'wing' => 'Pre-Primary Wing',
                'wing_type' => 'preprimary',
                'age' => '3 Years +',
                'age_badge' => 'Minimum 3 Years',
                'age_note' => 'Completed as on 31st Dec 2027',
                'criterion' => 'Child must have completed 3 years of age as of 31st December 2027.',
                'doc_req' => 'Birth Certificate Mandatory',
                'entry' => 'Direct Admission',
            ],
            [
                'grade' => 'LKG',
                'wing' => 'Pre-Primary Wing',
                'wing_type' => 'preprimary',
                'age' => '4 Years +',
                'age_badge' => 'Minimum 4 Years',
                'age_note' => 'Completed as on 31st Dec 2027',
                'criterion' => 'Child must have completed 4 years of age as of 31st December 2027.',
                'doc_req' => 'Birth Certificate Mandatory',
                'entry' => 'Direct Admission',
            ],
            [
                'grade' => 'UKG',
                'wing' => 'Pre-Primary Wing',
                'wing_type' => 'preprimary',
                'age' => '5 Years +',
                'age_badge' => 'Minimum 5 Years',
                'age_note' => 'Completed as on 31st Dec 2027',
                'criterion' => 'Child must have completed 5 years of age as of 31st December 2027.',
                'doc_req' => 'Foundation Readiness',
                'entry' => 'Direct Admission',
            ],
            [
                'grade' => 'Class 1',
                'wing' => 'Primary Wing',
                'wing_type' => 'primary',
                'age' => '6 Years +',
                'age_badge' => 'Minimum 6 Years',
                'age_note' => 'As per NEP 2020 Guidelines',
                'criterion' => 'Child must have completed 6 years as per NEP guidelines. Original Birth Certificate required.',
                'doc_req' => 'Original Birth Certificate',
                'entry' => 'Direct / Merit',
            ],
            [
                'grade' => 'Classes 2 to 5',
                'wing' => 'Primary Wing',
                'wing_type' => 'primary',
                'age' => 'Grade Appropriate',
                'age_badge' => 'Grade-Appropriate',
                'age_note' => 'Previous Class Completion',
                'criterion' => 'Promoted from previous recognized school. Original Transfer Certificate (TC) & previous mark sheet required.',
                'doc_req' => 'Original TC & Marksheet',
                'entry' => 'Merit & TC Review',
            ],
            [
                'grade' => 'Classes 6 to 10',
                'wing' => 'Secondary Wing',
                'wing_type' => 'secondary',
                'age' => 'Grade Appropriate',
                'age_badge' => 'Grade-Appropriate',
                'age_note' => 'CBSE Affiliation Norms',
                'criterion' => 'Transfer Certificate counter-signed by competent authority. Document verification & counseling interaction.',
                'doc_req' => 'Countersigned TC Mandatory',
                'entry' => 'Merit & Interaction',
            ],
        ];

        $documentsList = [
            [
                'number' => 1,
                'title' => "Photocopy of the Student's Birth Certificate",
                'desc' => 'Official birth certificate issued by Municipal Corporation, Gram Panchayat, or Registrar of Births. (Original to be shown during verification).',
                'icon' => 'fa-solid fa-cake-candles',
                'mandatory' => true,
                'badge' => 'Photocopy',
            ],
            [
                'number' => 2,
                'title' => "Photocopy of the Student's Aadhaar Card",
                'desc' => "Clear, legible copy of the student's 12-digit UIDAI Aadhaar Card.",
                'icon' => 'fa-solid fa-id-card',
                'mandatory' => true,
                'badge' => 'Photocopy',
            ],
            [
                'number' => 3,
                'title' => 'Original School Leaving Certificate (SLC)',
                'desc' => 'Original School Leaving Certificate (SLC) / Transfer Certificate (TC) counter-signed by the competent education officer for Class 2 and above.',
                'icon' => 'fa-solid fa-file-signature',
                'mandatory' => true,
                'badge' => 'Original Document',
            ],
            [
                'number' => 4,
                'title' => 'Photocopy of Any One Address Proof',
                'desc' => 'Photocopy of any one valid residential proof: Ration Card, Electricity Bill, Passport, or Aadhaar Card.',
                'icon' => 'fa-solid fa-house-chimney',
                'mandatory' => true,
                'badge' => 'Photocopy (Any 1)',
                'options' => ['Ration Card', 'Electricity Bill', 'Passport', 'Aadhaar Card'],
            ],
            [
                'number' => 5,
                'title' => 'Photocopy of Aadhaar Card of Either Parent / Guardian',
                'desc' => 'Photocopy of the Aadhaar card of either father, mother, or legal guardian.',
                'icon' => 'fa-solid fa-user-shield',
                'mandatory' => true,
                'badge' => 'Photocopy',
            ],
            [
                'number' => 6,
                'title' => 'Photocopy of PAN Card of Either Parent / Guardian',
                'desc' => 'Photocopy of the Permanent Account Number (PAN) card of either parent or legal guardian.',
                'icon' => 'fa-solid fa-credit-card',
                'mandatory' => true,
                'badge' => 'Photocopy',
            ],
            [
                'number' => 7,
                'title' => 'Three Passport-size Photographs of the Student',
                'desc' => '3 recent identical, colored passport-size photographs of the student in formal appearance.',
                'icon' => 'fa-solid fa-camera',
                'mandatory' => true,
                'badge' => '3 Photographs',
            ],
            [
                'number' => 8,
                'title' => 'Caste Certificate (If Applicable)',
                'desc' => 'Competent authority caste certificate for candidates belonging to SC, ST, VJNT, NT, or OBC categories.',
                'icon' => 'fa-solid fa-certificate',
                'mandatory' => false,
                'badge' => 'If Applicable',
            ],
            [
                'number' => 9,
                'title' => 'UDISE Number of the Previous / Current School',
                'desc' => '11-digit Unified District Information System for Education (UDISE) code of the previous or currently enrolled school.',
                'icon' => 'fa-solid fa-hashtag',
                'mandatory' => true,
                'badge' => 'UDISE Code',
            ],
        ];

        $transportRoutes = [
            [
                'route' => 'Route 1: Station & Shivaji Chowk Corridor',
                'coverage' => 'Railway Station · Shivaji Chowk · Old Pedgaon Road · Bus Stand · Gangakhed Road',
                'icon' => 'fa-solid fa-route',
            ],
            [
                'route' => 'Route 2: Stadium & Jintur Road Corridor',
                'coverage' => 'District Stadium · Subhash Road · Gandhi Park · Zilla Parishad · Jintur Road',
                'icon' => 'fa-solid fa-road',
            ],
            [
                'route' => 'Route 3: Collector Office & Vasmat Corridor',
                'coverage' => 'Vasmat Road · Collector Office · Gyaneshwar Nagar · Dnyanopasak Campus · School Gate',
                'icon' => 'fa-solid fa-map-location-dot',
            ],
            [
                'route' => 'Route 4: Sambhaji Nagar & Dhar Corridor',
                'coverage' => 'Dhar Road · Sambhaji Nagar · Shaniwar Bazar · Karegaon Naka · School Campus',
                'icon' => 'fa-solid fa-location-crosshairs',
            ],
        ];

        return view('pages.admission-info', compact(
            'seo',
            'content',
            'admissionSteps',
            'classList',
            'academicYear',
            'counsellorName',
            'counsellorPhone',
            'schoolPhone1',
            'schoolPhone2',
            'whatsappNumber',
            'whatsappMessage',
            'whatsappUrl',
            'directionsUrl',
            'contactPhone',
            'contactEmail',
            'campusAddress',
            'eligibilityList',
            'documentsList',
            'transportRoutes',
            'primaryFees',
            'secondaryFees',
            'feePolicyNote',
            'feeTransparencyNote'
        ));
    }

    /**
     * Display the official Admission Guidelines & Eligibility page.
     */
    public function admissionGuidelines(): View
    {
        $seo = $this->getPageSeo(
            'admission_guidelines',
            'Admission Guidelines (Pre-Primary to Grade X) - Advaita School of Excellence, Parbhani',
            'Official admission guidelines, age criteria, phased implementation schedule, document checklists, 5-step admission procedure, and CBSE eligibility requirements for Pre-Primary to Grade X at Advaita School of Excellence, Parbhani.',
            'Advaita school admission guidelines, age criteria 30 June, CBSE admission rules Grade 9 10, Parbhani school admission process, required documents'
        );

        $academicYear = $this->resolveAcademicYear(Setting::get('admission_academic_year'));
        $cutoffDate = Setting::get('admission_age_cutoff', '30 June');
        $counsellorName = Setting::get('admission_counsellor_name', 'Ms. Vaishnavi');
        $counsellorPhone = Setting::get('admission_counsellor_phone', '9689898973');
        $schoolPhone1 = Setting::get('admission_school_phone1', '9689898973');
        $schoolPhone2 = Setting::get('admission_school_phone2', '9146066216');
        $campusAddress = Setting::get('school_official_address', 'Near Sanmati Campus, Jintur Road, Parbhani, Maharashtra – 431401');
        $whatsappNumber = Setting::get('admission_whatsapp_number', '9689898973');
        $whatsappMessage = Setting::get(
            'admission_whatsapp_message',
            'Hello, I would like to enquire about school admission. Please share the admission process, eligibility criteria, required documents, and fee structure.'
        );
        $whatsappUrl = 'https://wa.me/91'.preg_replace('/[^0-9]/', '', $whatsappNumber).'?text='.rawurlencode($whatsappMessage);
        $directionsUrl = Setting::get(
            'school_maps_directions_url',
            'https://www.google.com/maps/dir/?api=1&destination=Advaita+School+of+Excellence,+Jintur+Road,+Parbhani,+Maharashtra+431401'
        );

        $content = [
            'hero_badge' => Setting::get('guidelines_hero_badge', 'PRE-PRIMARY TO GRADE X · SESSION '.$academicYear),
            'hero_title' => Setting::get('guidelines_hero_title', 'Admission Guidelines &'),
            'hero_highlight' => Setting::get('guidelines_hero_highlight', 'Eligibility Protocol.'),
            'hero_desc' => Setting::get(
                'guidelines_hero_desc',
                'Official, transparent guidelines covering minimum age criteria, phased implementation schedules, required documents, 5-step admission procedure, and CBSE regulatory compliance for Advaita School of Excellence, Parbhani.'
            ),
            'hero_script_tag' => Setting::get('guidelines_hero_script_tag', "Official\nGuidelines"),
            'hero_image' => Setting::get('guidelines_hero_image', 'assets/images/student-group-reading.jpg'),
            'hero_btn1_text' => Setting::get('guidelines_hero_btn1_text', 'Download Guidelines PDF'),
            'hero_btn1_url' => Setting::get('guidelines_hero_btn1_url', ''),
            'hero_btn2_text' => Setting::get('guidelines_hero_btn2_text', 'Online Registration'),
            'hero_btn2_url' => Setting::get('guidelines_hero_btn2_url', ''),
            'hero_btn3_text' => Setting::get('guidelines_hero_btn3_text', 'Check Required Documents'),
            'hero_btn3_url' => Setting::get('guidelines_hero_btn3_url', '#documents-required'),
            'policy_notice' => Setting::get(
                'guidelines_policy_notice',
                'The age criteria and phased implementation schedule are subject to applicable government notifications (Government of Maharashtra School Education Department) and Advaita School of Excellence policy.'
            ),
            'cbse_note' => Setting::get(
                'guidelines_cbse_note',
                'Direct admission to Grade X is strictly NOT permitted except under specific exemptions prescribed by CBSE (e.g., interstate transfer of parent in government/defence service or certified relocation).'
            ),
        ];

        // Section A: Age Criteria Table
        $ageCriteria = [
            [
                'class' => 'Nursery',
                'eligibility' => 'Minimum 3 years',
                'phased_year' => 'Academic Year 2027–28',
                'notes' => 'Child must have completed minimum 3 years of age as on 30 June of the admission academic year.',
            ],
            [
                'class' => 'Junior KG',
                'eligibility' => 'Minimum 4 years',
                'phased_year' => 'Academic Year 2028–29',
                'notes' => 'Child must have completed minimum 4 years of age as on 30 June of the admission academic year.',
            ],
            [
                'class' => 'Senior KG',
                'eligibility' => 'Minimum 5 years',
                'phased_year' => 'Academic Year 2029–30',
                'notes' => 'Child must have completed minimum 5 years of age as on 30 June of the admission academic year.',
            ],
            [
                'class' => 'Grade I',
                'eligibility' => 'Minimum 6 years',
                'phased_year' => 'Academic Year 2030–31',
                'notes' => 'Child must have completed minimum 6 years of age as on 30 June as per NEP 2020 & state guidelines.',
            ],
            [
                'class' => 'Grades II–VIII',
                'eligibility' => 'As per applicable Maharashtra Government rules and previous class completion',
                'phased_year' => 'Currently Open for Enrollment',
                'notes' => 'Promoted from previous recognized school with certified transfer certificate and annual mark sheet.',
            ],
            [
                'class' => 'Grades IX–X',
                'eligibility' => 'As per applicable CBSE admission rules and eligibility requirements',
                'phased_year' => 'Currently Open for Enrollment',
                'notes' => 'Grade IX requires Class VIII pass from recognized board. Grade X strictly restricted to specific CBSE transfer exemptions.',
            ],
        ];

        // Phased Implementation Schedule Highlights
        $phasedSchedule = [
            ['grade' => 'Nursery', 'year' => 'Academic Year 2027–28', 'status' => 'Upcoming Phase'],
            ['grade' => 'Junior KG', 'year' => 'Academic Year 2028–29', 'status' => 'Upcoming Phase'],
            ['grade' => 'Senior KG', 'year' => 'Academic Year 2029–30', 'status' => 'Upcoming Phase'],
            ['grade' => 'Grade I', 'year' => 'Academic Year 2030–31', 'status' => 'Upcoming Phase'],
        ];

        // Section B: 7 Required Document Categories
        $requiredDocuments = [
            [
                'number' => 1,
                'name' => 'Birth Certificate',
                'description' => 'Original birth certificate issued by Municipal Corporation or Gram Panchayat (shown for verification) along with self-attested photocopy.',
                'icon' => 'fa-solid fa-cake-candles',
                'badge' => 'Mandatory for All',
            ],
            [
                'number' => 2,
                'name' => "Student's Passport-Size Photographs",
                'description' => '3 to 5 recent identical passport-size color photographs of the student in formal clothing against a plain background.',
                'icon' => 'fa-solid fa-camera',
                'badge' => '3-5 Color Photos',
            ],
            [
                'number' => 3,
                'name' => 'Aadhaar Details, Where Applicable',
                'description' => 'Clear photocopy of the student’s 12-digit Aadhaar Card along with UID recording on the official application form.',
                'icon' => 'fa-solid fa-id-card',
                'badge' => 'UIDAI Verified',
            ],
            [
                'number' => 4,
                'name' => 'Previous Class Report Card',
                'description' => 'Comprehensive progress card / annual mark sheet demonstrating successful completion of the preceding academic class from a recognised school.',
                'icon' => 'fa-solid fa-file-lines',
                'badge' => 'Class 2 and Above',
            ],
            [
                'number' => 5,
                'name' => 'Transfer Certificate (TC), Where Applicable',
                'description' => 'Original School Leaving Certificate (SLC) / Transfer Certificate countersigned by the competent Education Officer / CBSE authority.',
                'icon' => 'fa-solid fa-file-signature',
                'badge' => 'Original Document',
            ],
            [
                'number' => 6,
                'name' => "Parent's Identity and Address Proof, Where Required",
                'description' => 'Photocopy of identity and residential proof (Aadhaar Card, Passport, Electricity Bill, or Ration Card) of either parent/legal guardian.',
                'icon' => 'fa-solid fa-house-chimney-user',
                'badge' => 'Either Parent / Guardian',
            ],
            [
                'number' => 7,
                'name' => 'Additional Documents, If Prescribed by the Authorities',
                'description' => 'Caste Certificate (for SC/ST/VJNT/OBC categories), UDISE student number from previous school, or certified medical/disability records if applicable.',
                'icon' => 'fa-solid fa-folder-open',
                'badge' => 'As Applicable',
            ],
        ];

        // Section C: Admission Procedure (5-Step Sequence)
        $procedureSteps = [
            [
                'step' => 1,
                'title' => 'Submit Online Enquiry or Registration Form',
                'desc' => 'Begin by submitting either our Quick Admission Enquiry or the comprehensive Online Registration Form with applicant and academic details.',
                'icon' => 'fa-solid fa-laptop-file',
            ],
            [
                'step' => 2,
                'title' => 'Submit the Required Documents',
                'desc' => 'Submit copies of the prescribed documents (Birth Certificate, Photographs, Aadhaar, previous report cards) for administrative verification.',
                'icon' => 'fa-solid fa-clipboard-check',
            ],
            [
                'step' => 3,
                'title' => 'Attend an Interaction or Assessment, If Applicable',
                'desc' => 'Parents and applicant attend a friendly, supportive interaction with teachers/counsellors or grade-appropriate assessment of learning readiness.',
                'icon' => 'fa-solid fa-comments',
            ],
            [
                'step' => 4,
                'title' => 'Complete Prescribed Admission Formalities and Fee Payment',
                'desc' => 'Upon document verification and eligibility confirmation, complete admission formalities and fee installment payment via school fee counter/portal.',
                'icon' => 'fa-solid fa-receipt',
            ],
            [
                'step' => 5,
                'title' => 'Receive Admission Confirmation',
                'desc' => 'Receive formal admission confirmation letter, unique Student Enrollment ID, class & section allotment, and school commencement timetable.',
                'icon' => 'fa-solid fa-circle-check',
            ],
        ];

        // Section D: Class Eligibility Rules
        $classEligibility = [
            [
                'classes' => 'Grades II–VIII',
                'rule' => 'Successful completion of the previous class, subject to applicable rules.',
                'detail' => 'Candidates must have successfully cleared the preceding grade from a recognised school and present valid marksheets along with counter-signed Transfer Certificate.',
                'icon' => 'fa-solid fa-graduation-cap',
            ],
            [
                'classes' => 'Grade IX',
                'rule' => 'Successful completion of Grade VIII from a recognised school.',
                'detail' => 'Must have passed Class 8 from a CBSE or state-recognised school with fundamental proficiency in Mathematics, Science, and Languages.',
                'icon' => 'fa-solid fa-award',
            ],
            [
                'classes' => 'Grade X',
                'rule' => 'Direct admission is not permitted except under specific exceptions prescribed by CBSE.',
                'detail' => 'As per standard CBSE Examination Bye-Laws, direct admission in Class X is strictly prohibited except under verified transfer of parents in defence/government service, interstate relocation, or board-approved exceptional circumstances.',
                'icon' => 'fa-solid fa-shield-halved',
            ],
        ];

        // Section E: Important Instructions
        $importantInstructions = [
            'All information and documents must be accurate and authentic.',
            'Registration does not guarantee admission.',
            'Admissions are subject to seat availability and applicable rules.',
            'Admission to Grades IX and X is subject to applicable CBSE requirements.',
            'Parents must complete all formalities within the stipulated time.',
        ];

        return view('pages.admission-guidelines', compact(
            'seo',
            'academicYear',
            'cutoffDate',
            'counsellorName',
            'counsellorPhone',
            'schoolPhone1',
            'schoolPhone2',
            'campusAddress',
            'whatsappUrl',
            'directionsUrl',
            'ageCriteria',
            'phasedSchedule',
            'requiredDocuments',
            'procedureSteps',
            'classEligibility',
            'importantInstructions',
            'content'
        ));
    }

    /**
     * Download the official Admission Guidelines PDF document.
     */
    public function downloadAdmissionGuidelinesPdf(AdmissionGuidelinesPdfService $pdfService): Response
    {
        $pdfContent = $pdfService->generate();

        return response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="Admission_Guidelines_Advaita_School_Parbhani.pdf"',
            'Cache-Control' => 'no-cache, must-revalidate',
        ]);
    }

    /**
     * Display the print-optimized view of the Admission Guidelines.
     */
    public function printAdmissionGuidelines(): View
    {
        $academicYear = $this->resolveAcademicYear(Setting::get('admission_academic_year'));
        $cutoffDate = Setting::get('admission_age_cutoff', '30 June');
        $counsellorName = Setting::get('admission_counsellor_name', 'Ms. Vaishnavi');
        $counsellorPhone = Setting::get('admission_counsellor_phone', '9689898973');
        $schoolPhone1 = Setting::get('admission_school_phone1', '9689898973');
        $schoolPhone2 = Setting::get('admission_school_phone2', '9146066216');
        $campusAddress = Setting::get('school_official_address', 'Near Sanmati Campus, Jintur Road, Parbhani, Maharashtra – 431401');

        return view('pages.admission-guidelines-print', compact(
            'academicYear',
            'cutoffDate',
            'counsellorName',
            'counsellorPhone',
            'schoolPhone1',
            'schoolPhone2',
            'campusAddress'
        ));
    }

    public function feeStructure(): View
    {
        $seo = $this->getPageSeo(
            'fee_structure',
            'Fee Structure (2027-28) - Advaita School of Excellence, Parbhani',
            'Official fee structure and installment guidelines for Pre-Primary, Primary, and Secondary classes at Advaita School of Excellence, Parbhani.',
            'Advaita school fee structure, Parbhani school fees, CBSE school tuition fees, installment plans, CBSE fee schedule'
        );

        $isPublished = (bool) Setting::get('fee_structure_published', true);
        $academicYear = $this->resolveAcademicYear(Setting::get('fee_academic_year', '2027-28'));
        $lastUpdated = Setting::get('fee_last_updated', date('F Y'));
        $pendingNotice = Setting::get('fee_pending_notice', 'The class-wise fee structure for Academic Session 2027–28 is currently under final review and will be published shortly upon approval by school management. For provisional fee estimates or immediate admission counseling, please contact our admissions office or submit a Quick Enquiry.');

        $prePrimaryFees = FeeStructure::where('wing', 'pre_primary')->orderBy('order')->get();
        $primaryFees = FeeStructure::where('wing', 'primary')->orderBy('order')->get();
        $secondaryFees = FeeStructure::where('wing', 'secondary')->orderBy('order')->get();
        $allFees = FeeStructure::orderBy('order')->get();

        if ($allFees->isEmpty()) {
            $allFees = collect([
                (object) ['class_name' => 'Play & Nursery', 'wing' => 'pre_primary', 'admission_fee' => 0, 'tuition_fee' => 30000, 'annual_total' => 30000, 'term1_fee' => 10000, 'term2_fee' => 10000, 'term3_fee' => 10000, 'formatted_annual_total' => '₹ 30,000'],
                (object) ['class_name' => 'Jr. Kg. to Sr. Kg.', 'wing' => 'pre_primary', 'admission_fee' => 2000, 'tuition_fee' => 38000, 'annual_total' => 40000, 'term1_fee' => 12667, 'term2_fee' => 12667, 'term3_fee' => 12666, 'formatted_annual_total' => '₹ 40,000'],
                (object) ['class_name' => 'I to V', 'wing' => 'primary', 'admission_fee' => 3000, 'tuition_fee' => 51000, 'annual_total' => 54000, 'term1_fee' => 17000, 'term2_fee' => 17000, 'term3_fee' => 17000, 'formatted_annual_total' => '₹ 54,000'],
                (object) ['class_name' => 'VI to VIII', 'wing' => 'secondary', 'admission_fee' => 5000, 'tuition_fee' => 56000, 'annual_total' => 61000, 'term1_fee' => 18667, 'term2_fee' => 18667, 'term3_fee' => 18666, 'formatted_annual_total' => '₹ 61,000'],
                (object) ['class_name' => 'IX & X', 'wing' => 'secondary', 'admission_fee' => 7000, 'tuition_fee' => 60000, 'annual_total' => 67000, 'term1_fee' => 20000, 'term2_fee' => 20000, 'term3_fee' => 20000, 'formatted_annual_total' => '₹ 67,000'],
            ]);
        }

        $content = [
            'hero_badge' => Setting::get('fee_hero_badge', 'ADMISSIONS 2027–28'),
            'hero_title' => Setting::get('fee_hero_title', 'Fees, paid in simple terms.'),
            'hero_desc' => Setting::get('fee_hero_desc', 'A clear, transparent fee structure designed to make quality education accessible for every child.'),
            'academic_year' => $academicYear,
            'installments_note' => Setting::get('fee_installments_note', 'Fees can be conveniently paid in three term-wise installments or an annual one-time payment with special benefits.'),
            'transparency_note' => Setting::get('fee_transparency_note', 'No hidden charges or mandatory surprise fees. Detailed receipts are issued for all transactions.'),
            'hero_image' => Setting::get('fee_hero_image', 'assets/images/about-cta-students-clean.png'),
            'cta_image' => Setting::get('fee_cta_image', 'assets/images/about-story-student.jpg'),
        ];

        return view('pages.fee-structure', compact(
            'seo',
            'content',
            'isPublished',
            'academicYear',
            'lastUpdated',
            'pendingNotice',
            'prePrimaryFees',
            'primaryFees',
            'secondaryFees',
            'allFees'
        ));
    }

    public function facilities(): View
    {
        $seo = $this->getPageSeo(
            'facilities',
            'Campus Facilities & Infrastructure - Advaita School of Excellence, Parbhani',
            'Explore verified facilities across our 10,000 sq. mtr. campus featuring smart classrooms, robotics and science laboratories, sports lawn, library, and 24x7 security.',
            'School facilities Parbhani, robotics lab, smart classes, sports ground, library, campus infrastructure, 10000 sq mtr campus'
        );

        $content = [
            'hero_badge' => Setting::get('facilities_hero_badge', 'OUR CAMPUS'),
            'hero_title' => Setting::get('facilities_hero_title', 'An Inspiring Smart Campus'),
            'hero_desc' => Setting::get('facilities_hero_desc', 'Our campus is thoughtfully designed to provide a safe, modern and inspiring environment where every child can learn, explore and excel across 10,000 sq. mtrs. of dedicated infrastructure.'),
            'campus_area' => Setting::get('facilities_campus_area', '10,000 Sq. Mtrs. (~2.47 Acres)'),
            'classrooms_count' => Setting::get('facilities_classrooms_count', '25 Smart Classrooms'),
            'labs_count' => Setting::get('facilities_labs_count', '3 Dedicated Labs'),
            'section_pill' => Setting::get('facilities_section_pill', 'Campus Infrastructure & Amenities'),
            'section_title' => Setting::get('facilities_section_title', 'Spaces That'),
            'section_title_highlight' => Setting::get('facilities_section_title_highlight', 'Inspire'),
            'section_title_suffix' => Setting::get('facilities_section_title_suffix', 'Every Day.'),
            'section_desc' => Setting::get('facilities_section_desc', 'From technology-enabled learning to outdoor physical fitness, every facility at Advaita School of Excellence is verified and maintained to high educational and safety benchmarks.'),
            'cta_headline' => Setting::get('facilities_cta_headline', 'Take a Campus Tour.'),
            'cta_desc' => Setting::get('facilities_cta_desc', 'Visit our campus and explore the facilities that make learning at Advaita a truly enriching experience.'),

            // Verified Imagery
            'hero_image' => Setting::get('facilities_hero_image', 'assets/images/about-campus-courtyard.jpg'),
            'card1_image' => Setting::get('facilities_card1_image', 'assets/images/fac-smart-class.jpg'),
            'card2_image' => Setting::get('facilities_card2_image', 'assets/images/gallery/science-lab.png'),
            'card3_image' => Setting::get('facilities_card3_image', 'assets/images/gallery/robotics-lab.png'),
            'card4_image' => Setting::get('facilities_card4_image', 'assets/images/fac-library.jpg'),
            'card5_image' => Setting::get('facilities_card5_image', 'assets/images/gallery/gallery-parachute-lawn-building.jpg'),
            'card6_image' => Setting::get('facilities_card6_image', 'assets/images/gallery-assembly.jpg'),
            'card7_image' => Setting::get('facilities_card7_image', 'assets/images/fac-transport.jpg'),
            'card8_image' => Setting::get('facilities_card8_image', 'assets/images/fac-security.jpg'),
            'dance_image' => Setting::get('facilities_dance_image', 'assets/images/gallery/dance.jpg'),
            'computer_image' => Setting::get('facilities_computer_image', 'assets/images/gallery/computer-lab.png'),
            'music_image' => Setting::get('facilities_music_image', 'assets/images/gallery/gallery-school-band.jpg'),
            'cricket_image' => Setting::get('facilities_cricket_image', 'assets/images/gallery/gallery-sports-field-agility.jpg'),
            'courts_image' => Setting::get('facilities_courts_image', 'assets/images/fac-sports.jpg'),
            'football_image' => Setting::get('facilities_football_image', 'assets/images/gallery/gallery-football-match-sprint.jpg'),
            'math_image' => Setting::get('facilities_math_image', 'assets/images/gallery/academic-learning.png'),
            'card9_image' => Setting::get('facilities_card9_image', 'assets/images/gallery-day-1.jpg'),
            'card10_image' => Setting::get('facilities_card10_image', 'assets/images/prog-early-years.jpg'),
            'card11_image' => Setting::get('facilities_card11_image', 'assets/images/gallery/campus-building.png'),
            'card12_image' => Setting::get('facilities_card12_image', 'assets/images/gallery/gallery-art-circle-kids.jpg'),
        ];

        $facilityCards = [
            [
                'image' => Setting::get('facilities_card4_image', 'assets/images/fac-library.jpg'),
                'images_raw' => Setting::get('facilities_f1_images', "assets/images/fac-library.jpg\nassets/images/gallery/academic-learning.png"),
                'icon' => 'fa-solid fa-book-bookmark',
                'badge' => Setting::get('facilities_f1_badge', 'Modern Library'),
                'tag' => Setting::get('facilities_f1_tag', 'CBSE Curriculum'),
                'tag_style' => 'color: #4338ca; background: #eef2ff; border: 1px solid #c7d2fe;',
                'spec' => Setting::get('facilities_f1_spec', '10,000+ Volumes'),
                'title' => Setting::get('facilities_f1_title', 'Well-Equipped Modern Library'),
                'desc' => Setting::get('facilities_f1_desc', "A peaceful, high-tech reading sanctuary housing 10,000+ curated volumes, children's literature, encyclopedias, journals, and digital research bays that nurture lifelong inquisitive minds."),
                'btn' => Setting::get('facilities_f1_btn', 'Explore Library'),
                'url' => route('gallery'),
            ],
            [
                'image' => Setting::get('facilities_dance_image', 'assets/images/gallery/dance.jpg'),
                'icon' => 'fa-solid fa-person-chalkboard',
                'badge' => Setting::get('facilities_f2_badge', 'Dance Studio'),
                'tag' => Setting::get('facilities_f2_tag', 'Performing Arts'),
                'tag_style' => 'color: #c026d3; background: #fdf4ff; border: 1px solid #f5d0fe;',
                'spec' => Setting::get('facilities_f2_spec', 'Mirrored Floor'),
                'title' => Setting::get('facilities_f2_title', 'Dedicated Dance and Music Room'),
                'desc' => Setting::get('facilities_f2_desc', 'Spacious performing arts studio designed for Indian classical dance, Bharatnatyam, folk choreography, and rhythm movement under specialized instructors to develop poise and grace.'),
                'btn' => Setting::get('facilities_f2_btn', 'View Dance Performances'),
                'url' => route('gallery'),
            ],
            [
                'image' => Setting::get('facilities_computer_image', 'assets/images/gallery/computer-lab.png'),
                'icon' => 'fa-solid fa-desktop',
                'badge' => Setting::get('facilities_f3_badge', 'Computer Lab'),
                'tag' => Setting::get('facilities_f3_tag', '56 m² IT Arena'),
                'tag_style' => 'color: #0284c7; background: #f0f9ff; border: 1px solid #bae6fd;',
                'spec' => Setting::get('facilities_f3_spec', '1:1 Student Ratio'),
                'title' => Setting::get('facilities_f3_title', 'High-Tech Computer Lab'),
                'desc' => Setting::get('facilities_f3_desc', 'State-of-the-art computer workstations connected to high-speed fiber internet for AI coding, Python programming, Typing Master, and foundational digital literacy in a secure environment.'),
                'btn' => Setting::get('facilities_f3_btn', 'Explore Digital Skills'),
                'url' => route('academics'),
            ],
            [
                'image' => Setting::get('facilities_card6_image', 'assets/images/gallery-assembly.jpg'),
                'icon' => 'fa-solid fa-masks-theater',
                'badge' => Setting::get('facilities_f5_badge', 'Auditorium'),
                'tag' => Setting::get('facilities_f5_tag', 'Central Space'),
                'tag_style' => 'color: #b45309; background: #fffbeb; border: 1px solid #fde68a;',
                'spec' => Setting::get('facilities_f5_spec', 'Acoustic Sound & Lights'),
                'title' => Setting::get('facilities_f5_title', 'Auditorium & Assembly Hall'),
                'desc' => Setting::get('facilities_f5_desc', 'Magnificent multi-purpose indoor auditorium equipped with theatrical stage lighting, modern acoustic sound systems, and seating for annual gatherings, debates, seminars, and fests.'),
                'btn' => Setting::get('facilities_f5_btn', 'View Cultural Events'),
                'url' => route('gallery'),
            ],
            [
                'image' => Setting::get('facilities_card5_image', 'assets/images/gallery/gallery-parachute-lawn-building.jpg'),
                'icon' => 'fa-solid fa-clover',
                'badge' => Setting::get('facilities_f6_badge', 'Big Green Lawn'),
                'tag' => Setting::get('facilities_f6_tag', 'Lush Turf'),
                'tag_style' => 'color: #15803d; background: #f0fdf4; border: 1px solid #bbf7d0;',
                'spec' => Setting::get('facilities_f6_spec', 'Campus Frontage'),
                'title' => Setting::get('facilities_f6_title', 'Big Playing Green Lawn'),
                'desc' => Setting::get('facilities_f6_desc', 'Expansive, manicured natural grass lawn in front of the main campus building dedicated to morning community bonding, parachute activities, open-air physical training, and free play.'),
                'btn' => Setting::get('facilities_f6_btn', 'View Lawn Activities'),
                'url' => route('gallery'),
            ],
            [
                'image' => Setting::get('facilities_cricket_image', 'assets/images/gallery/gallery-sports-field-agility.jpg'),
                'icon' => 'fa-solid fa-baseball-bat-ball',
                'badge' => Setting::get('facilities_f7_badge', 'Cricket Arena'),
                'tag' => Setting::get('facilities_f7_tag', 'Cricket Nets'),
                'tag_style' => 'color: #d97706; background: #fffbeb; border: 1px solid #fde68a;',
                'spec' => Setting::get('facilities_f7_spec', 'Turf Pitch'),
                'title' => Setting::get('facilities_f7_title', 'Cricket Field & Practice Nets'),
                'desc' => Setting::get('facilities_f7_desc', 'Dedicated cricket ground with practice turf nets for batting drills, bowling run-ups, and fielding reflexes under the expert supervision of qualified cricket mentors.'),
                'btn' => Setting::get('facilities_f7_btn', 'View Cricket Drills'),
                'url' => route('gallery'),
            ],
            [
                'image' => Setting::get('facilities_courts_image', 'assets/images/fac-sports.jpg'),
                'icon' => 'fa-solid fa-volleyball',
                'badge' => Setting::get('facilities_f8_badge', 'Court Sports'),
                'tag' => Setting::get('facilities_f8_tag', 'Hardcourt Surface'),
                'tag_style' => 'color: #dc2626; background: #fef2f2; border: 1px solid #fecaca;',
                'spec' => Setting::get('facilities_f8_spec', 'Standard Marking'),
                'title' => Setting::get('facilities_f8_title', 'Basketball & Volleyball Courts'),
                'desc' => Setting::get('facilities_f8_desc', 'Professionally surfaced outdoor multi-sport courts for basketball and volleyball, fostering quick agility, vertical jumping, hand-eye coordination, and tournament-ready teamwork.'),
                'btn' => Setting::get('facilities_f8_btn', 'View Court Sports'),
                'url' => route('gallery'),
            ],
            [
                'image' => Setting::get('facilities_football_image', 'assets/images/gallery/gallery-football-match-sprint.jpg'),
                'icon' => 'fa-solid fa-futbol',
                'badge' => Setting::get('facilities_f9_badge', 'Football Ground'),
                'tag' => Setting::get('facilities_f9_tag', 'Lush Grass Pitch'),
                'tag_style' => 'color: #16a34a; background: #f0fdf4; border: 1px solid #bbf7d0;',
                'spec' => Setting::get('facilities_f9_spec', 'Regulation Posts'),
                'title' => Setting::get('facilities_f9_title', 'Full-Sized Football Ground'),
                'desc' => Setting::get('facilities_f9_desc', 'Lush natural grass football ground with regulation goalposts where students train in competitive sprint stamina, passing precision, and inter-house football championship matches.'),
                'btn' => Setting::get('facilities_f9_btn', 'View Football Matches'),
                'url' => route('gallery'),
            ],
            [
                'image' => Setting::get('facilities_card2_image', 'assets/images/gallery/science-lab.png'),
                'icon' => 'fa-solid fa-flask-vial',
                'badge' => Setting::get('facilities_f10_badge', 'Science Labs'),
                'tag' => Setting::get('facilities_f10_tag', 'Physics · Chem · Bio'),
                'tag_style' => 'color: #0891b2; background: #ecfeff; border: 1px solid #a5f3fc;',
                'spec' => Setting::get('facilities_f10_spec', '56 m² CBSE Lab'),
                'title' => Setting::get('facilities_f10_title', 'Composite Science Laboratories'),
                'desc' => Setting::get('facilities_f10_desc', 'Fully equipped composite science laboratory for hands-on experimentation across Physics, Chemistry, and Biology with high-grade optical microscopes and strict safety protocols.'),
                'btn' => Setting::get('facilities_f10_btn', 'Explore Science Labs'),
                'url' => route('academics'),
            ],
            [
                'image' => Setting::get('facilities_card3_image', 'assets/images/gallery/robotics-lab.png'),
                'icon' => 'fa-solid fa-robot',
                'badge' => Setting::get('facilities_f11_badge', 'Robotics & STEAM'),
                'tag' => Setting::get('facilities_f11_tag', 'Microcontrollers & AI'),
                'tag_style' => 'color: #7c3aed; background: #f5f3ff; border: 1px solid #ddd6fe;',
                'spec' => Setting::get('facilities_f11_spec', 'Hands-On Kits'),
                'title' => Setting::get('facilities_f11_title', 'Robotics & STEAM Innovation Lab'),
                'desc' => Setting::get('facilities_f11_desc', 'Experiential robotics arena with microcontrollers, motorized building kits, sensors, and coding puzzles where young innovators build automated projects and computational logic.'),
                'btn' => Setting::get('facilities_f11_btn', 'Explore Robotics Track'),
                'url' => route('academics'),
            ],
            [
                'image' => Setting::get('facilities_math_image', 'assets/images/gallery/academic-learning.png'),
                'icon' => 'fa-solid fa-calculator',
                'badge' => Setting::get('facilities_f12_badge', 'Math & Abacus'),
                'tag' => Setting::get('facilities_f12_tag', 'Speed Arithmetic'),
                'tag_style' => 'color: #0284c7; background: #f0f9ff; border: 1px solid #bae6fd;',
                'spec' => Setting::get('facilities_f12_spec', '47 m² Lab'),
                'title' => Setting::get('facilities_f12_title', 'Mathematics & Abacus Lab'),
                'desc' => Setting::get('facilities_f12_desc', 'Dedicated math activity space featuring Abacus apparatus, tactile geometric kits, 3D solids, and mental math tools making arithmetic intuitive and engaging for all age groups.'),
                'btn' => Setting::get('facilities_f12_btn', 'Explore Abacus Track'),
                'url' => route('academics.primary').'#abacus-section',
            ],
            [
                'image' => Setting::get('facilities_card1_image', 'assets/images/fac-smart-class.jpg'),
                'icon' => 'fa-solid fa-chalkboard-user',
                'badge' => Setting::get('facilities_f13_badge', 'Smart Classrooms'),
                'tag' => Setting::get('facilities_f13_tag', '25 Classrooms'),
                'tag_style' => 'color: #ea580c; background: #fff7ed; border: 1px solid #fed7aa;',
                'spec' => Setting::get('facilities_f13_spec', '47.08 m² each'),
                'title' => Setting::get('facilities_f13_title', 'Interactive Smart Classrooms'),
                'desc' => Setting::get('facilities_f13_desc', 'Well-ventilated, spacious air-cooled classrooms adhering to CBSE spatial norms, equipped with interactive multimedia panels, natural airflow, and child-safe ergonomic furniture.'),
                'btn' => Setting::get('facilities_f13_btn', 'Explore Classrooms'),
                'url' => route('academics'),
            ],
            [
                'image' => Setting::get('facilities_card7_image', 'assets/images/fac-transport.jpg'),
                'icon' => 'fa-solid fa-bus',
                'badge' => Setting::get('facilities_f14_badge', 'GPS Fleet'),
                'tag' => Setting::get('facilities_f14_tag', 'Third Party'),
                'tag_style' => 'color: #ea580c; background: #fff7ed; border: 1px solid #fed7aa;',
                'spec' => Setting::get('facilities_f14_spec', 'Head: Shakir Bhai'),
                'title' => Setting::get('facilities_f14_title', 'GPS-Enabled School Transport'),
                'desc' => Setting::get('facilities_f14_desc', 'Dedicated school transport provided via a verified third party, managed by Transport Head Shakir Bhai (+91 99237 47775) with GPS tracking, speed governors, and female attendants.'),
                'btn' => Setting::get('facilities_f14_btn', 'View Bus Routes'),
                'url' => route('admission-info').'#fee-structure',
            ],
            [
                'image' => Setting::get('facilities_card8_image', 'assets/images/fac-security.jpg'),
                'icon' => 'fa-solid fa-shield-halved',
                'badge' => Setting::get('facilities_f15_badge', '24/7 Monitored'),
                'tag' => Setting::get('facilities_f15_tag', 'CCTV Network'),
                'tag_style' => 'color: #0369a1; background: #f0f9ff; border: 1px solid #bae6fd;',
                'spec' => Setting::get('facilities_f15_spec', 'Full-Time Nurse'),
                'title' => Setting::get('facilities_f15_title', '24/7 CCTV Campus Safety & Infirmary'),
                'desc' => Setting::get('facilities_f15_desc', 'Full perimeter boundary wall, round-the-clock CCTV cameras across checkpoints and corridors, guarded gates, campus sick bay with full-time nurse, and pure RO drinking water stations.'),
                'btn' => Setting::get('facilities_f15_btn', 'View Safety Certifications'),
                'url' => route('mandatory-disclosure'),
            ],
        ];

        $defaultSecondaryImages = [
            1 => ['assets/images/gallery/academic-learning.png', 'assets/images/gallery/gallery-classroom-learning.jpg'],
            2 => ['assets/images/gallery/cultural.jpg', 'assets/images/gallery/student-life.jpg'],
            3 => ['assets/images/gallery/robotics-lab.png', 'assets/images/gallery/academic-learning.png'],
            4 => ['assets/images/gallery/cultural.jpg', 'assets/images/gallery/student-life.jpg'],
            5 => ['assets/images/gallery/cultural.jpg', 'assets/images/gallery/achievements.jpg'],
            6 => ['assets/images/gallery/gallery-parachute-activity.jpg', 'assets/images/gallery/yoga.jpg'],
            7 => ['assets/images/gallery/sports.jpg', 'assets/images/gallery/gallery-sports-field-agility.jpg'],
            8 => ['assets/images/gallery/sports.jpg', 'assets/images/gallery/gallery-hula-hoop-kid.jpg'],
            9 => ['assets/images/gallery/gallery-football-juggling-boy.jpg', 'assets/images/gallery/sports.jpg'],
            10 => ['assets/images/gallery/science-exhibition.jpg', 'assets/images/gallery/gallery-math-science-lab.jpg'],
            11 => ['assets/images/gallery/computer-lab.png', 'assets/images/gallery/science-exhibition.jpg'],
            12 => ['assets/images/gallery/gallery-math-science-lab.jpg', 'assets/images/gallery/gallery-classroom-learning.jpg'],
            13 => ['assets/images/gallery/gallery-classroom-learning.jpg', 'assets/images/gallery/academic.jpg'],
            14 => ['assets/images/gallery/educational-tour.jpg', 'assets/images/gallery/campus.jpg'],
            15 => ['assets/images/gallery/yoga.jpg', 'assets/images/gallery/student-life.jpg'],
        ];

        foreach ($facilityCards as $idx => &$card) {
            $num = ($idx < 3) ? ($idx + 1) : ($idx + 2);
            $slide2 = trim((string) Setting::get("facilities_f{$num}_image_2", $defaultSecondaryImages[$num][0] ?? ''));
            $slide3 = trim((string) Setting::get("facilities_f{$num}_image_3", $defaultSecondaryImages[$num][1] ?? ''));
            $raw = Setting::get("facilities_f{$num}_images", '');
            $extra = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', (string) $raw) ?: [])));
            $card['images'] = array_values(array_unique(array_filter(array_merge(
                [$card['image'], $slide2, $slide3],
                $extra
            ))));
        }
        unset($card);

        return view('pages.facilities', compact('seo', 'content', 'facilityCards'));
    }

    public function gallery(): View
    {
        $seo = $this->getPageSeo(
            'gallery',
            'Photo Gallery & Life at Campus - Advaita School of Excellence',
            'Browse high-resolution photographs showcasing daily life, annual day celebrations, sports tournaments, science exhibitions, and cultural fests at Advaita.',
            'Advaita school photos, campus life pictures, school sports gallery, events and celebrations'
        );

        if (GalleryItem::count() === 0) {
            (new GalleryItemSeeder)->run();
        }

        $galleryItems = GalleryItem::where('is_active', true)
            ->orderBy('order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $categories = GalleryItem::CATEGORIES;

        $content = [
            'hero_image' => Setting::get('gallery_hero_image', 'assets/images/about-hero-building.jpg'),
        ];

        return view('pages.gallery', compact('seo', 'galleryItems', 'categories', 'content'));
    }

    public function blog(Request $request): View
    {
        $seo = $this->getPageSeo(
            'blog',
            'Blog & School News - Advaita School of Excellence, Parbhani',
            'Stay updated with school announcements, upcoming events, parenting tips, student articles, and educational insights from Advaita School of Excellence.',
            'Advaita school blog, school news Parbhani, educational articles, student achievements'
        );

        $activeCategory = (string) $request->query('category', 'all');

        $content = [
            'hero_badge' => Setting::get('blog_hero_badge', 'ADVAITA CHRONICLES & BLOG'),
            'hero_title' => Setting::get('blog_hero_title', 'Our'),
            'hero_highlight' => Setting::get('blog_hero_highlight', 'Story'),
            'hero_desc' => Setting::get('blog_hero_desc', 'Discover the latest news, achievements, events, and inspiring stories from Advaita School of Excellence.'),
            'hero_script_tag' => Setting::get('blog_hero_script_tag', "More\nThan A School"),
            'hero_image' => Setting::get('blog_hero_image', 'assets/images/about-hero-building.jpg'),
        ];

        return view('pages.blog', compact('seo', 'content', 'activeCategory'));
    }

    public function mandatoryDisclosure(): View
    {
        $seo = $this->getPageSeo(
            'mandatory_disclosure',
            'Mandatory Public Disclosure (CBSE) - Advaita School of Excellence',
            'Official CBSE mandatory disclosure details for Advaita School of Excellence (Affiliation No. 1130920), including certificates, society documents, and compliance records.',
            'CBSE mandatory disclosure, Affiliation 1130920, school NOC, recognition certificate, SARAS compliance'
        );

        $isPublished = true;

        $docs = [
            'b1' => Setting::get('disclosure_doc_b1', ''),
            'b2' => Setting::get('disclosure_doc_b2', ''),
            'b3' => Setting::get('disclosure_doc_b3', ''),
            'b4' => Setting::get('disclosure_doc_b4', ''),
            'b5' => Setting::get('disclosure_doc_b5', ''),
            'b6' => Setting::get('disclosure_doc_b6', ''),
            'b7' => Setting::get('disclosure_doc_b7', ''),
            'b8' => Setting::get('disclosure_doc_b8', ''),
            'c1' => Setting::get('disclosure_doc_c1', ''),
            'c2' => Setting::get('disclosure_doc_c2', ''),
            'c3' => Setting::get('disclosure_doc_c3', ''),
            'c4' => Setting::get('disclosure_doc_c4', ''),
            'c5' => Setting::get('disclosure_doc_c5', ''),
        ];

        $content = [
            'hero_badge' => Setting::get('disclosure_hero_badge', 'OUR COMMITMENT'),
            'hero_title' => Setting::get('disclosure_hero_title', 'Mandatory Public Disclosure'),
            'hero_desc' => Setting::get('disclosure_hero_desc', 'In compliance with CBSE guidelines, we provide the following mandatory information to ensure transparency and accuracy.'),
            'affiliation_period' => Setting::get('disclosure_affiliation_period', '2023 to 2028'),
            'society_name' => Setting::get('disclosure_society_name', 'Sanmati Sevabhavi Sanstha, Parbhani'),
            'trust_reg_no' => Setting::get('disclosure_trust_reg_no', 'F-3420 (Parbhani)'),
            'principal_qualification' => Setting::get('disclosure_principal_qualification', 'M.Sc., M.Ed., Ph.D.'),
            'pending_notice' => Setting::get('disclosure_pending_notice', 'Official CBSE Mandatory Public Disclosure PDF documents are currently under verification and will be published shortly. For any immediate compliance or admission queries, please contact our school office.'),

            // Imagery
            'hero_image' => Setting::get('disclosure_hero_image', 'assets/images/about-hero-building.jpg'),
        ];

        return view('pages.mandatory-disclosure', compact('seo', 'content', 'isPublished', 'docs'));
    }
}
