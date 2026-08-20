<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void { parent::setUp(); $this->seed(); }

    public function test_super_admin_can_update_site_settings_and_reporter_cannot_access_them(): void
    {
        $admin = User::where('email', 'admin@banglanews.test')->firstOrFail();
        $this->actingAs($admin)->put('/admin/settings', ['site_name' => 'নতুন সংবাদ', 'contact_email' => 'news@example.test', 'default_seo_title' => 'নতুন সংবাদ | খবর', 'default_seo_description' => 'পরীক্ষার বিবরণ', 'footer_text' => 'ফুটার লেখা'])->assertRedirect('/admin/settings');
        $this->assertSame('নতুন সংবাদ', Setting::valueFor('site_name'));
        $reporter = User::where('email', 'reporter@banglanews.test')->firstOrFail();
        $this->actingAs($reporter)->get('/admin/settings')->assertForbidden();
    }
}
