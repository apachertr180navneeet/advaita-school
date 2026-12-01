<?php

namespace Database\Seeders;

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
    }
}
