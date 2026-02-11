<?php

namespace Tests\Feature;

use App\Models\DeviceInfo;
use Illuminate\Support\Facades\Http;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeviceInfoControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_shows_total_count_and_table_data(): void
    {
        $firstRecord = DeviceInfo::query()->create([
            'ip_address' => '203.0.113.10',
            'user_agent' => 'ExampleAgent/1.0',
            'visited_at' => '2026-02-10 10:00:00',
        ]);

        $firstRecord->details()->create([
            'request_url' => 'https://example.test/one',
            'request_path' => '/one',
            'http_method' => 'GET',
            'referer' => 'https://google.com',
            'accept_language' => 'id-ID',
        ]);

        DeviceInfo::query()->create([
            'ip_address' => '203.0.113.11',
            'user_agent' => 'ExampleAgent/2.0',
            'visited_at' => '2026-02-11 10:00:00',
        ]);

        DeviceInfo::query()->create([
            'ip_address' => '203.0.113.12',
            'user_agent' => 'ExampleAgent/3.0',
            'visited_at' => '2026-02-12 10:00:00',
        ]);

        $response = $this->get('/device-info');

        $response->assertOk();
        $response->assertSeeText('Data Device Info');
        $response->assertSeeText('Total Device Info Tercatat');
        $response->assertSeeText('203.0.113.10');
        $response->assertSeeText('Lihat Detail');
    }

    public function test_index_can_filter_records_by_date_range(): void
    {
        DeviceInfo::query()->create([
            'ip_address' => '203.0.113.21',
            'user_agent' => 'AgentOutsideRange/1.0',
            'visited_at' => '2026-02-08 09:00:00',
        ]);

        DeviceInfo::query()->create([
            'ip_address' => '203.0.113.22',
            'user_agent' => 'AgentInRange/1.0',
            'visited_at' => '2026-02-10 09:00:00',
        ]);

        $response = $this->get('/device-info?start_date=2026-02-10&end_date=2026-02-10');

        $response->assertOk();
        $response->assertSeeText('203.0.113.22');
        $response->assertDontSeeText('203.0.113.21');
    }

    public function test_show_displays_detail_data_and_ip_info(): void
    {
        config()->set('services.ipinfo.base_url', 'https://ipinfo.io');
        config()->set('services.ipinfo.token', '93f78662e08af1');

        $deviceInfo = DeviceInfo::query()->create([
            'ip_address' => '8.8.8.8',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120.0 Safari/537.36',
            'visited_at' => '2026-02-10 10:00:00',
        ]);

        $deviceInfo->details()->create([
            'request_url' => 'https://example.test/device-info',
            'request_path' => '/device-info',
            'http_method' => 'GET',
            'referer' => 'https://example.test',
            'accept_language' => 'id-ID,id;q=0.9',
        ]);

        Http::fake([
            'https://ipinfo.io/8.8.8.8' => Http::response([
                'ip' => '8.8.8.8',
                'city' => 'Mountain View',
                'region' => 'California',
                'country' => 'US',
                'org' => 'AS15169 Google LLC',
            ]),
        ]);

        $response = $this->get(route('device-info.show', $deviceInfo));

        $response->assertOk();
        $response->assertSeeText('Detail Device Info #'.$deviceInfo->id);
        $response->assertSeeText('IP Information (ipinfo.io)');
        $response->assertSeeText('Mountain View');
        $response->assertSeeText('AS15169 Google LLC');
        $response->assertSeeText('/device-info');

        Http::assertSent(function ($request): bool {
            return $request->url() === 'https://ipinfo.io/8.8.8.8'
                && $request->hasHeader('Authorization', 'Bearer 93f78662e08af1');
        });
    }
}
