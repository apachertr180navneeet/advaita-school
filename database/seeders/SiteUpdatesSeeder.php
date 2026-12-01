<?php

namespace Database\Seeders;

use App\Models\FeeStructure;
use App\Models\Pillar;
use App\Models\Setting;
use App\Models\StaffMember;
use Illuminate\Database\Seeder;

class SiteUpdatesSeeder extends Seeder
{
    /**
     * Sync database settings, staff, and pillars with the latest website updates.
     */
    public function run(): void
    {
        // 1. Update Dinesh Halge prefix to Dr.
        $staffRows = StaffMember::where('name', 'like', '%Dinesh%Halge%')->get();
        foreach ($staffRows as $staff) {
            $newName = preg_replace('/^(Mr\.|Mrs\.|Ms\.)\s+/i', 'Dr. ', $staff->name);
            if ($newName === $staff->name && ! str_starts_with($staff->name, 'Dr.')) {
                $newName = 'Dr. '.$staff->name;
            }
            if ($newName !== $staff->name) {
                $staff->name = $newName;
                $staff->save();
            }
        }

        // 2. Global text & terminology normalization in settings
        $programmePatterns = [
            '/\bPrograms\b/' => 'Programmes',
            '/\bprograms\b/' => 'programmes',
            '/\bProgram\b/' => 'Programme',
            '/\bprogram\b/' => 'programme',
        ];

        foreach (Setting::all() as $setting) {
            $val = $setting->value;
            if (! is_string($val) || $val === '') {
                continue;
            }

            $newVal = str_replace(
                [
                    'Parbhani (MS)',
                    'Brighter Tomorrows',
                    'brighter tomorrows',
                    'Tomorrows',
                    'tomorrows',
                    'Futuristic Library',
                    'Dedicated Dance Room',
                    'Book A Campus Visit',
                    '2026–27 / ',
                    '2026-27 / ',
                    '2026–27/',
                    '2026-27/',
                ],
                [
                    'Parbhani (MH)',
                    'Brighter Tomorrow',
                    'Brighter Tomorrow',
                    'Tomorrow',
                    'tomorrow',
                    'Modern Library',
                    'Dedicated Dance and Music Room',
                    'Book a campus visit',
                    '',
                    '',
                    '',
                    '',
                ],
                $val
            );

            $newVal = str_ireplace(['J / J Foundation', 'J/J Foundation'], 'NEET/JEE Foundation Wing', $newVal);
            $newVal = preg_replace(array_keys($programmePatterns), array_values($programmePatterns), $newVal) ?? $newVal;

            if ($newVal !== $val) {
                $setting->value = $newVal;
                $setting->save();
            }
        }

        // 3. Enforce updated About, Staff & Facilities settings
        $forcedSettings = [
            'about_stat_students' => '4,000',
            'about_stat_years' => '10+',
            'about_stat_satisfaction' => '100%',
            'about_story_badge_title' => 'Best CBSE',
            'about_story_badge_sub' => 'Result',
            'about_story_badge_tag' => 'Year After Year',
            'staff_stat1_label' => 'Faculty',
            'staff_stat2_num' => '10+',
            'staff_stat2_label' => 'Departments',
            'staff_stat3_label' => 'Years Average Experience',
            'staff_stat4_label' => 'Trained Teachers',
            'facilities_hero_title' => 'An Inspiring Smart Campus',
        ];

        foreach ($forcedSettings as $key => $val) {
            $existing = Setting::where('key', $key)->first();
            if ($existing && $existing->value !== $val) {
                $existing->value = $val;
                $existing->save();
            }
        }

        // 4. Normalize Pillar titles, descriptions, and tags (Program -> Programme)
        foreach (Pillar::all() as $pillar) {
            $changed = false;
            foreach (['title', 'description'] as $col) {
                if (is_string($pillar->$col)) {
                    $updated = preg_replace(array_keys($programmePatterns), array_values($programmePatterns), $pillar->$col);
                    if ($updated !== null && $updated !== $pillar->$col) {
                        $pillar->$col = $updated;
                        $changed = true;
                    }
                }
            }

            if (is_array($pillar->tags)) {
                $tags = $pillar->tags;
                foreach ($tags as &$tag) {
                    if (is_array($tag) && isset($tag['label'])) {
                        $updatedLabel = preg_replace(array_keys($programmePatterns), array_values($programmePatterns), $tag['label']);
                        if ($updatedLabel !== null && $updatedLabel !== $tag['label']) {
                            $tag['label'] = $updatedLabel;
                            $changed = true;
                        }
                    }
                }
                unset($tag);
                $pillar->tags = $tags;
            }

            if ($changed) {
                $pillar->save();
            }
        }

        // 5. Replace previous session fee structures with official 2027-28 Fee Structure
        FeeStructure::query()->delete();
        $feeRows = [
            ['class_name' => 'Play & Nursery', 'wing' => 'pre_primary', 'admission_fee' => 0, 'tuition_fee' => 30000, 'order' => 1],
            ['class_name' => 'Jr. Kg. to Sr. Kg.', 'wing' => 'pre_primary', 'admission_fee' => 2000, 'tuition_fee' => 38000, 'order' => 2],
            ['class_name' => 'I to V', 'wing' => 'primary', 'admission_fee' => 3000, 'tuition_fee' => 51000, 'order' => 3],
            ['class_name' => 'VI to VIII', 'wing' => 'secondary', 'admission_fee' => 5000, 'tuition_fee' => 56000, 'order' => 4],
            ['class_name' => 'IX & X', 'wing' => 'secondary', 'admission_fee' => 7000, 'tuition_fee' => 60000, 'order' => 5],
        ];
        foreach ($feeRows as $row) {
            $term = round($row['tuition_fee'] / 3, 2);
            FeeStructure::create([
                'class_name' => $row['class_name'],
                'wing' => $row['wing'],
                'academic_year' => '2027-28',
                'admission_fee' => $row['admission_fee'],
                'tuition_fee' => $row['tuition_fee'],
                'development_fee' => 0,
                'exam_fee' => 0,
                'annual_total' => $row['admission_fee'] + $row['tuition_fee'],
                'term1_fee' => $term,
                'term2_fee' => $term,
                'term3_fee' => $row['tuition_fee'] - (2 * $term),
                'is_published' => true,
                'notes' => 'Official Fee Structure for Academic Session 2027-28.',
                'order' => $row['order'],
            ]);
        }
        Setting::set('fee_structure_published', '1');
        Setting::set('fee_academic_year', '2027-28');
    }
}
