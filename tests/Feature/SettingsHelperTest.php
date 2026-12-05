<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SettingsHelperTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create some test settings
        Setting::create([
            'key' => 'site_name',
            'value' => 'Test Site',
            'group' => 'general',
            'type' => 'text',
            'label' => 'Site Name'
        ]);

        Setting::create([
            'key' => 'contact_info',
            'value' => json_encode([
                'email' => 'test@example.com',
                'phone' => '123456789'
            ]),
            'group' => 'contact',
            'type' => 'json',
            'label' => 'Contact Information'
        ]);
    }

    /** @test */
    public function it_can_retrieve_basic_setting()
    {
        $this->assertEquals('Test Site', setting('site_name'));
    }

    /** @test */
    public function it_returns_default_value_for_missing_setting()
    {
        $this->assertEquals('Default Value', setting('non_existent', 'Default Value'));
    }

    /** @test */
    public function it_can_decode_json_settings()
    {
        $contactInfo = setting('contact_info');
        $this->assertIsArray($contactInfo);
        $this->assertEquals('test@example.com', $contactInfo['email']);
        $this->assertEquals('123456789', $contactInfo['phone']);
    }

    /** @test */
    public function it_caches_settings()
    {
        // First call to cache the setting
        $value = setting('site_name');

        // Modify the setting in database
        Setting::where('key', 'site_name')->update(['value' => 'Modified Site']);

        // Value should still be cached
        $this->assertEquals('Test Site', setting('site_name'));

        // Clear cache and check again
        Cache::forget('setting.site_name');
        $this->assertEquals('Modified Site', setting('site_name'));
    }

    /** @test */
    public function it_can_retrieve_multiple_settings()
    {
        $values = settings(['site_name', 'contact_info']);
        
        $this->assertArrayHasKey('site_name', $values);
        $this->assertArrayHasKey('contact_info', $values);
        $this->assertEquals('Test Site', $values['site_name']);
        $this->assertIsArray($values['contact_info']);
    }

    /** @test */
    public function it_handles_empty_values_correctly()
    {
        Setting::create([
            'key' => 'empty_setting',
            'value' => '',
            'group' => 'general',
            'type' => 'text',
            'label' => 'Empty Setting'
        ]);

        $this->assertEquals('default', setting('empty_setting', 'default'));
    }
} 