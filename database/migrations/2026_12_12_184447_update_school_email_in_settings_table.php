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
        Setting::where('value', 'admissions.advaita@gmail.com')
            ->update(['value' => 'principal.advaita2019@gmail.com']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Setting::where('value', 'principal.advaita2019@gmail.com')
            ->update(['value' => 'admissions.advaita@gmail.com']);
    }
};
