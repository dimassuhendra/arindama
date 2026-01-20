<?php
namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run()
    {
        Setting::create([
            'site_name' => 'TechSolutions IT',
            'primary_color' => '#00A3E0',
            'secondary_color' => '#198754',
            'address' => 'Jl. Jendral Sudirman No. 123, Jakarta Selatan',
            'whatsapp' => '628123456789',
            'email_official' => 'info@techsolutions.com',
            'instagram_url' => 'https://instagram.com/techsolutions',
            'map_embed' => '<iframe src="https://www.google.com/maps/embed?pb=..." width="600" height="450"></iframe>',
            'footer_text' => '© 2024 TechSolutions IT. All Rights Reserved.',
        ]);
    }
}