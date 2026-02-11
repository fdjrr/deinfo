<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeviceInfoIndexRequest;
use App\Models\DeviceInfo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class DeviceInfoController extends Controller
{
    public function index(DeviceInfoIndexRequest $request): View
    {
        $startDate = (string) ($request->validated('start_date') ?? '');
        $endDate = (string) ($request->validated('end_date') ?? '');
        $deviceInfoQuery = DeviceInfo::query()
            ->orderByDesc('visited_at')
            ->orderByDesc('id');

        if ($startDate !== '') {
            $deviceInfoQuery->whereDate('visited_at', '>=', $startDate);
        }

        if ($endDate !== '') {
            $deviceInfoQuery->whereDate('visited_at', '<=', $endDate);
        }

        return view('device-info.index', [
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'totalDeviceInfoCount' => DeviceInfo::query()->count(),
            'filteredDeviceInfoCount' => (clone $deviceInfoQuery)->count(),
            'deviceInfos' => $deviceInfoQuery->paginate(10)->withQueryString(),
        ]);
    }

    public function show(DeviceInfo $deviceInfo): View
    {
        $userAgent = (string) ($deviceInfo->user_agent ?? '');

        return view('device-info.show', [
            'deviceInfo' => $deviceInfo,
            'deviceInsights' => [
                'browser' => $this->detectBrowser($userAgent),
                'platform' => $this->detectPlatform($userAgent),
                'deviceType' => $this->detectDeviceType($userAgent),
            ],
            'ipInfo' => $this->fetchIpInformation((string) ($deviceInfo->ip_address ?? '')),
        ]);
    }

    /**
     * @return array{status: string, message: string, data: array<string, string>}
     */
    private function fetchIpInformation(string $ipAddress): array
    {
        if ($ipAddress === '') {
            return [
                'status' => 'unavailable',
                'message' => 'No valid IP address available for lookup.',
                'data' => [],
            ];
        }

        $token = (string) config('services.ipinfo.token', '');

        if ($token === '') {
            return [
                'status' => 'unavailable',
                'message' => 'IP info token is not configured.',
                'data' => [],
            ];
        }

        try {
            $response = $this->ipInfoRequest($token)->get('/'.$ipAddress);
        } catch (Throwable $exception) {
            return [
                'status' => 'error',
                'message' => 'Unable to connect to ipinfo.io.',
                'data' => [],
            ];
        }

        if ($response->failed()) {
            return [
                'status' => 'error',
                'message' => 'ipinfo.io request failed with status '.$response->status().'.',
                'data' => [],
            ];
        }

        $payload = $response->json();

        if (! is_array($payload)) {
            return [
                'status' => 'error',
                'message' => 'ipinfo.io returned an unexpected response payload.',
                'data' => [],
            ];
        }

        return [
            'status' => 'ok',
            'message' => 'IP information loaded from ipinfo.io.',
            'data' => [
                'ip' => $this->stringFromPayload($payload, 'ip', $ipAddress),
                'city' => $this->stringFromPayload($payload, 'city'),
                'region' => $this->stringFromPayload($payload, 'region'),
                'country' => $this->stringFromPayload($payload, 'country'),
                'location' => $this->stringFromPayload($payload, 'loc'),
                'organization' => $this->stringFromPayload($payload, 'org'),
                'postal' => $this->stringFromPayload($payload, 'postal'),
                'timezone' => $this->stringFromPayload($payload, 'timezone'),
                'hostname' => $this->stringFromPayload($payload, 'hostname'),
            ],
        ];
    }

    private function ipInfoRequest(string $token): PendingRequest
    {
        return Http::baseUrl((string) config('services.ipinfo.base_url', 'https://ipinfo.io'))
            ->acceptJson()
            ->withToken($token)
            ->timeout(5)
            ->retry(2, 200, throw: false);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function stringFromPayload(array $payload, string $key, string $fallback = 'Unavailable'): string
    {
        $value = $payload[$key] ?? null;

        if (is_string($value) && $value !== '') {
            return $value;
        }

        return $fallback;
    }

    private function detectBrowser(string $userAgent): string
    {
        if ($userAgent === '') {
            return 'Unknown';
        }

        return match (true) {
            Str::contains($userAgent, 'Edg/', true) => 'Microsoft Edge',
            Str::contains($userAgent, 'Firefox/', true) => 'Mozilla Firefox',
            Str::contains($userAgent, ['OPR/', 'Opera'], true) => 'Opera',
            Str::contains($userAgent, 'Chrome/', true) && ! Str::contains($userAgent, ['Edg/', 'OPR/'], true) => 'Google Chrome',
            Str::contains($userAgent, 'Safari/', true) && ! Str::contains($userAgent, 'Chrome/', true) => 'Safari',
            default => 'Unknown',
        };
    }

    private function detectPlatform(string $userAgent): string
    {
        if ($userAgent === '') {
            return 'Unknown';
        }

        return match (true) {
            Str::contains($userAgent, ['Windows NT', 'Win64'], true) => 'Windows',
            Str::contains($userAgent, ['Macintosh', 'Mac OS X'], true) => 'macOS',
            Str::contains($userAgent, 'iPhone', true) => 'iOS',
            Str::contains($userAgent, 'iPad', true) => 'iPadOS',
            Str::contains($userAgent, 'Android', true) => 'Android',
            Str::contains($userAgent, 'Linux', true) => 'Linux',
            default => 'Unknown',
        };
    }

    private function detectDeviceType(string $userAgent): string
    {
        if ($userAgent === '') {
            return 'Unknown';
        }

        return match (true) {
            Str::contains($userAgent, ['Tablet', 'iPad', 'Nexus 7', 'Nexus 10', 'Kindle'], true) => 'Tablet',
            Str::contains($userAgent, ['Mobile', 'iPhone', 'Android'], true) => 'Mobile',
            default => 'Desktop',
        };
    }
}
