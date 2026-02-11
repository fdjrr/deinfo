<?php

namespace App\Http\Controllers;

use App\Models\DeviceInfo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WelcomeController extends Controller
{
    public function index(Request $request): View
    {
        $deviceInfo = DeviceInfo::query()->create([
            'url' => $request->fullUrl(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'visited_at' => now(),
        ]);

        return view('welcome');
    }
}
