<?php

// Local-only visual QA. Never reads or migrates the application's configured DB.
if (!in_array(PHP_SAPI, ['cli', 'cli-server'], true)) {
    http_response_code(404); exit;
}
if (PHP_SAPI === 'cli-server' && !in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(403); exit;
}
$root = dirname(__DIR__);
if (PHP_SAPI === 'cli-server') {
    $path = realpath($root . '/public/' . rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)));
    if ($path && str_starts_with($path, realpath($root . '/public') . DIRECTORY_SEPARATOR) && is_file($path) && pathinfo($path, PATHINFO_EXTENSION) !== 'php') {
        return false;
    }
}
require $root . '/vendor/autoload.php';
$app = require $root . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$previewDirectory = $root . '/storage/framework/testing';
\Illuminate\Support\Facades\File::ensureDirectoryExists($previewDirectory);
$previewDatabase = $previewDirectory . '/tinyurls-preview.sqlite';
config([
    'app.env' => 'local', 'app.debug' => true, 'app.url' => 'http://127.0.0.1:8098',
    'app.key' => 'base64:' . base64_encode(str_repeat('p', 32)),
    'database.default' => 'sqlite', 'database.connections.sqlite.database' => $previewDatabase,
    'database.connections.sqlite.url' => null, 'session.driver' => 'file', 'session.cookie' => 'tinyurls_preview',
    'session.domain' => null, 'session.secure' => false, 'cache.default' => 'array', 'mail.default' => 'log',
    'services.google.safe_browsing_key' => null, 'services.google_analytics.id' => null,
    'services.dodo.api_key' => 'preview-only', 'services.dodo.webhook_key' => 'preview-only', 'services.dodo.base_url' => 'https://test.dodopayments.com',
    'services.dodo.pro_monthly_product_id' => 'preview_monthly', 'services.dodo.pro_lifetime_product_id' => 'preview_lifetime', 'ads.enabled' => false,
]);
$app['db']->purge('sqlite');
if (PHP_SAPI === 'cli') {
    if (($argv[1] ?? null) !== 'seed') { echo "Usage: php scripts/preview.php seed\nServe: php -S 127.0.0.1:8098 -t public scripts/preview.php\n"; exit(1); }
    if (!file_exists($previewDatabase)) { touch($previewDatabase); }
    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    \Illuminate\Support\Facades\DB::beginTransaction();
    // Addresses are encrypted, so accounts are found through the keyed index.
    $account = fn (string $email, string $name) => \App\Models\User::whereEmailIs($email)->first()
        ?? \App\Models\User::create(['email' => $email, 'name' => $name, 'password' => \Illuminate\Support\Facades\Hash::make('preview-only-password')]);
    $admin = $account('admin@preview.test', 'Preview Administrator');
    $admin->forceFill(['is_admin' => true])->save();
    foreach (['free', 'pro'] as $plan) {
        $user = $account($plan . '@preview.test', $plan === 'pro' ? 'Asha Verma' : 'Rohan Mehta');
        if ($plan !== 'free') {
            \App\Models\Subscription::updateOrCreate(['user_id' => $user->id, 'provider_subscription_id' => 'preview_' . $plan], ['plan' => $plan, 'status' => 'active', 'current_period_ends_at' => now()->addMonth(), 'billing_interval' => 'monthly']);
        }
        foreach (['summer-launch', 'newsletter', 'product-guide', 'instagram-bio'] as $index => $alias) {
            $link = \App\Models\Link::firstOrCreate(['shortened_url' => $plan . '-' . $alias], ['user_id' => $user->id, 'url' => 'https://example.com/' . $alias, 'campaign' => $index < 2 ? 'Summer launch' : 'Always on']);
            if (!\App\Models\LinkClick::where('link_id', $link->id)->exists()) {
                for ($day = 29; $day >= 0; $day--) {
                    for ($click = 0; $click < 2 + (($day * 7 + $index * 3) % 13); $click++) {
                        \Illuminate\Support\Facades\DB::table('link_clicks')->insert(['link_id' => $link->id, 'country' => ['India', 'United States', 'United Kingdom'][$click % 3], 'device' => $click % 3 ? 'mobile' : 'desktop', 'browser' => $click % 2 ? 'Chrome' : 'Safari', 'os' => $click % 2 ? 'Android' : 'iOS', 'referrer' => $click % 2 ? 'https://example.com/newsletter' : null, 'created_at' => now()->subDays($day)->subHours(2)]);
                    }
                }
                $link->forceFill(['click_count' => \App\Models\LinkClick::where('link_id', $link->id)->count()])->save();
            }
        }
    }
    $geographyLink = \App\Models\Link::firstOrCreate(['shortened_url' => 'preview-geography'], ['user_id' => $admin->id, 'url' => 'https://example.com/geography']);
    if (!\App\Models\LinkClick::where('link_id', $geographyLink->id)->exists()) {
        foreach (['Japan', 'Nigeria', 'South Africa', 'Brazil', 'Germany', 'France', 'Canada', 'Australia', 'Singapore', 'South Korea'] as $index => $country) {
            for ($click = 0; $click <= $index; $click++) {
                \Illuminate\Support\Facades\DB::table('link_clicks')->insert(['link_id' => $geographyLink->id, 'country' => $country, 'device' => 'desktop', 'browser' => 'Firefox', 'os' => 'Windows', 'referrer' => 'https://example.com/campaign-' . $index, 'created_at' => now()->subDays($index)]);
            }
        }
    }
    \App\Models\UnsafeUrl::firstOrCreate(['url' => 'https://paypal-login.example.com/a-long-destination-for-review?campaign=sample'], ['user_id' => $admin->id, 'reason' => 'Possible brand impersonation detected (paypal)', 'source' => 'local', 'status' => 'blocked', 'ip_address' => '2402:a00:192:2bbd:1530:37a7:9e4:ead7']);
    \App\Models\UnsafeUrl::firstOrCreate(['url' => 'https://example.com/reviewed-destination'], ['reason' => 'Detected as unsafe by Google Safe Browsing', 'source' => 'google', 'status' => 'blocked', 'ip_address' => '203.0.113.10']);
    foreach (['https://sbi-kyc-update.web.app/verify/otp' => 'sbi-offer', 'https://paypa1-account.example.top/login' => 'refund-help', 'https://docs.google.com/forms/d/e/claim-prize-winner/viewform' => 'lucky-draw'] as $url => $alias) {
        if (!\App\Models\Link::where('shortened_url', $alias)->exists()) {
            app(\App\Services\SecurityAlerts::class)->inspect(\App\Models\Link::create(['url' => $url, 'shortened_url' => $alias, 'user_id' => $account('free@preview.test', 'Rohan Mehta')->id]));
        }
    }
    \Illuminate\Support\Facades\DB::commit();
    echo "Isolated preview prepared. Accounts: free@preview.test, pro@preview.test. Password: preview-only-password\n";
    exit;
}
if (!file_exists($previewDatabase)) { http_response_code(503); echo 'Run php scripts/preview.php seed first.'; exit; }
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle($request = \Illuminate\Http\Request::capture());
$response->send();
$kernel->terminate($request, $response);
