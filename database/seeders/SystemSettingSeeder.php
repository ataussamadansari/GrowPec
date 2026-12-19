<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        $supportPhones = [
            ['title' => 'Admission Helpline', 'number' => '+91 98765 43210'],
            ['title' => 'Counseling Desk', 'number' => '+91 98112 34567'],
            ['title' => 'Toll-Free Support', 'number' => '1800 123 4567'],
        ];

        $supportEmails = [
            ['title' => 'Admissions Desk', 'email' => 'admissions@growpec.com'],
            ['title' => 'Student Support', 'email' => 'support@growpec.com'],
            ['title' => 'University Relations', 'email' => 'partners@growpec.com'],
        ];

        $officeAddresses = [
            [
                'title' => 'Head Office — Noida (NCR)',
                'address' => 'Plot No. 10, Institutional Area, Sector 62, Noida, Uttar Pradesh - 201309',
                'map_url' => 'https://www.google.com/maps?q=Sector+62,+Noida,+Uttar+Pradesh+201309&output=embed',
            ],
            [
                'title' => 'Regional Office — Meerut',
                'address' => 'Garh Road, Near Medical College, Meerut, Uttar Pradesh - 250004',
                'map_url' => 'https://www.google.com/maps?q=Garh+Road,+Meerut,+Uttar+Pradesh+250004&output=embed',
            ],
            [
                'title' => 'Counseling Center — Varanasi',
                'address' => 'Sigra-Mahmoorganj Road, Varanasi, Uttar Pradesh - 221010',
                'map_url' => 'https://www.google.com/maps?q=Sigra,+Varanasi,+Uttar+Pradesh+221010&output=embed',
            ],
        ];

        $settings = [
            // General & Multi-Contact Directory
            ['key' => 'general.site_name', 'value' => 'GrowPec', 'group' => 'general', 'type' => 'string'],
            ['key' => 'general.tagline', 'value' => 'Discover. Apply. Grow.', 'group' => 'general', 'type' => 'string'],
            ['key' => 'general.support_phone', 'value' => '+91 98765 43210', 'group' => 'general', 'type' => 'string'],
            ['key' => 'general.support_phone_secondary', 'value' => '+91 98112 34567', 'group' => 'general', 'type' => 'string'],
            ['key' => 'general.support_phones', 'value' => json_encode($supportPhones), 'group' => 'general', 'type' => 'json'],
            ['key' => 'general.whatsapp_number', 'value' => '919876543210', 'group' => 'general', 'type' => 'string'],
            ['key' => 'general.support_email', 'value' => 'admissions@growpec.com', 'group' => 'general', 'type' => 'string'],
            ['key' => 'general.support_emails', 'value' => json_encode($supportEmails), 'group' => 'general', 'type' => 'json'],
            ['key' => 'general.office_address', 'value' => $officeAddresses[0]['address'], 'group' => 'general', 'type' => 'text'],
            ['key' => 'general.map_embed_url', 'value' => $officeAddresses[0]['map_url'], 'group' => 'general', 'type' => 'string'],
            ['key' => 'general.office_addresses', 'value' => json_encode($officeAddresses), 'group' => 'general', 'type' => 'json'],

            // Theme
            ['key' => 'theme.primary_color', 'value' => '#002B67', 'group' => 'theme', 'type' => 'color'],
            ['key' => 'theme.secondary_color', 'value' => '#008A43', 'group' => 'theme', 'type' => 'color'],
            ['key' => 'theme.accent_gold', 'value' => '#D9A400', 'group' => 'theme', 'type' => 'color'],

            // Features
            ['key' => 'features.maintenance_mode', 'value' => '0', 'group' => 'features', 'type' => 'boolean'],
            ['key' => 'features.enable_online_colleges', 'value' => '1', 'group' => 'features', 'type' => 'boolean'],
            ['key' => 'features.enable_floating_whatsapp', 'value' => '1', 'group' => 'features', 'type' => 'boolean'],
            ['key' => 'features.enable_lead_email_alert', 'value' => '1', 'group' => 'features', 'type' => 'boolean'],
            ['key' => 'features.enable_partner_strip', 'value' => '1', 'group' => 'features', 'type' => 'boolean'],
            ['key' => 'features.enable_comparison_dock', 'value' => '1', 'group' => 'features', 'type' => 'boolean'],

            // Ads
            ['key' => 'ads.enable_listing_ad', 'value' => '0', 'group' => 'ads', 'type' => 'boolean'],
            ['key' => 'ads.enable_home_ad', 'value' => '0', 'group' => 'ads', 'type' => 'boolean'],
            ['key' => 'ads.listing_banner', 'value' => '', 'group' => 'ads', 'type' => 'file'],
            ['key' => 'ads.home_banner', 'value' => '', 'group' => 'ads', 'type' => 'file'],

            // Social
            ['key' => 'social.facebook', 'value' => 'https://facebook.com/growpec', 'group' => 'social', 'type' => 'string'],
            ['key' => 'social.instagram', 'value' => 'https://instagram.com/growpec', 'group' => 'social', 'type' => 'string'],
            ['key' => 'social.youtube', 'value' => 'https://youtube.com/@growpec', 'group' => 'social', 'type' => 'string'],
            ['key' => 'social.linkedin', 'value' => 'https://linkedin.com/company/growpec', 'group' => 'social', 'type' => 'string'],
            ['key' => 'social.twitter', 'value' => 'https://x.com/growpec', 'group' => 'social', 'type' => 'string'],
        ];

        foreach ($settings as $setting) {
            SystemSetting::firstOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'group' => $setting['group'],
                    'type' => $setting['type'],
                ]
            );
        }

        SystemSetting::clearCache();
    }
}
