<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Setting::set('pre_hero_image', 'assets/images/gallery/pre-primary-hero-collage.jpg');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Setting::set('pre_hero_image', 'assets/images/gallery/gallery-painted-hands-girl.jpg');
    }
};
