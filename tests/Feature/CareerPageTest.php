<?php

namespace Tests\Feature;

use App\Models\CareerOpening;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CareerPageTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Advaita Administrator',
            'email' => 'admin@advaita.com',
            'password' => Hash::make('admin123'),
        ]);
    }

    public function test_public_careers_page_displays_dynamic_content_and_active_openings(): void
    {
        Setting::set('careers_eyebrow', 'WE ARE HIRING');
        Setting::set('careers_title_prefix', 'Build Your');
        Setting::set('careers_title_highlight', 'Future Here');

        CareerOpening::create([
            'title' => 'TGT Mathematics',
            'department' => 'Secondary Wing',
            'employment_type' => 'Full-Time',
            'qualification' => 'B.Sc., B.Ed.',
            'description' => 'Teach CBSE Mathematics for Grades 6 to 10.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        CareerOpening::create([
            'title' => 'Hidden Role',
            'department' => 'Admin',
            'employment_type' => 'Part-Time',
            'is_active' => false,
            'sort_order' => 2,
        ]);

        $response = $this->get(route('careers'));

        $response->assertOk();
        $response->assertSee('WE ARE HIRING');
        $response->assertSee('Build Your');
        $response->assertSee('Future Here');
        $response->assertSee('principal.advaita2019@gmail.com');
        $response->assertSee('TGT Mathematics');
        $response->assertSee('Secondary Wing');
        $response->assertDontSee('Hidden Role');
    }

    public function test_admin_can_manage_career_openings_and_page_content(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.careers.openings.store'), [
                'title' => 'PRT English',
                'department' => 'Primary Wing',
                'employment_type' => 'Full-Time',
                'qualification' => 'B.A., D.Ed.',
                'description' => 'Primary English teacher.',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect();

        $opening = CareerOpening::where('title', 'PRT English')->firstOrFail();
        $this->assertTrue($opening->is_active);

        $this->actingAs($this->admin)
            ->patch(route('admin.careers.openings.toggle', $opening))
            ->assertRedirect();

        $this->assertFalse($opening->fresh()->is_active);

        $this->actingAs($this->admin)
            ->put(route('admin.careers.openings.update', $opening), [
                'title' => 'PRT English & Literature',
                'department' => 'Primary Wing',
                'employment_type' => 'Full-Time',
                'qualification' => 'M.A., B.Ed.',
                'description' => 'Updated description.',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->assertSame('PRT English & Literature', $opening->fresh()->title);

        $this->actingAs($this->admin)
            ->get(route('admin.careers.index'))
            ->assertOk()
            ->assertSee('PRT English & Literature');

        $this->actingAs($this->admin)
            ->get(route('admin.pages.edit', 'careers'))
            ->assertOk()
            ->assertSee('Careers / Join Our Team');

        $this->actingAs($this->admin)
            ->delete(route('admin.careers.openings.destroy', $opening))
            ->assertRedirect();

        $this->assertDatabaseMissing('career_openings', ['id' => $opening->id]);
    }

    public function test_guests_cannot_manage_career_openings(): void
    {
        $this->post(route('admin.careers.openings.store'), [
            'title' => 'Unauthorized Role',
            'employment_type' => 'Full-Time',
        ])->assertRedirect(route('admin.login'));
    }
}
