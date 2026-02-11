<?php

namespace Tests\Feature;

use App\Models\DeviceInfo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WelcomeDeviceInfoTest extends TestCase
{
    use RefreshDatabase;

    public function test_visiting_welcome_page_saves_device_information(): void
    {
        $response = $this
            ->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->withHeaders([
                'User-Agent' => 'CodexTestBrowser/1.0',
                'Accept-Language' => 'en-US,en;q=0.9',
                'Referer' => 'https://example.com/from-test',
            ])
            ->get('/');

        $response->assertOk();

        $this->assertDatabaseHas('device_infos', [
            'ip_address' => '203.0.113.10',
            'user_agent' => 'CodexTestBrowser/1.0',
        ]);

        $deviceInfo = DeviceInfo::query()->firstOrFail();

        $this->assertDatabaseHas('device_info_details', [
            'device_info_id' => $deviceInfo->id,
            'request_path' => '/',
            'http_method' => 'GET',
            'referer' => 'https://example.com/from-test',
            'accept_language' => 'en-US,en;q=0.9',
        ]);
    }
}
