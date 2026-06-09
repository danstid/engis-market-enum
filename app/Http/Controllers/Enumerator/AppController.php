<?php

namespace App\Http\Controllers\Enumerator;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class AppController extends Controller
{
    public function index(): View
    {
        return view('enumerator.screens.login');
    }

    public function app(): View
    {
        return view('enumerator.layouts.app');
    }

    public function manifest(): JsonResponse
    {
        return response()->json([
            'name'             => 'IMERMS Enumerator',
            'short_name'       => 'IMERMS',
            'description'      => 'Field enumeration app for IMERMS market management',
            'start_url'        => '/enumerator/app',
            'display'          => 'standalone',
            'background_color' => '#0f172a',
            'theme_color'      => '#0066CC',
            'orientation'      => 'portrait',
            'icons'            => [
                ['src' => '/img/icon-192.png', 'sizes' => '192x192', 'type' => 'image/png'],
                ['src' => '/img/icon-512.png', 'sizes' => '512x512', 'type' => 'image/png'],
            ],
        ]);
    }
}
