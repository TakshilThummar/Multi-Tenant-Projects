<?php

use App\Models\Site;
use Illuminate\Support\Facades\Route;

// Dynamically build tenant domain from the configured app URL so local
// development (for example `tenant.localhost:8000`) works without hardcoding
// a specific domain like `discuss.test`.
$appUrl   = config('app.url');
$host     = parse_url($appUrl, PHP_URL_HOST) ?: preg_replace('#https?://#', '', $appUrl);
$port     = parse_url($appUrl, PHP_URL_PORT);
$baseHost = $host . ($port ? ':' . $port : '');

Route::domain("{subdomain}.{$baseHost}")->group(function () {
    Route::get('/', function ($subdomain) {
        $site = Site::where('subdomain', $subdomain)->firstOrFail();
        $posts = $site->posts()->with('user')->latest()->paginate(15);

        return view('public.sites.home', [
            'site' => $site,
            'posts' => $posts,
        ]);
    })->name('site.home');
});

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('sites/manage/{site}', 'sites.manage')
    ->middleware(['auth', 'verified'])
    ->name('sites.manage');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
