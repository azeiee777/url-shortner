<?php
// CLI-only synthetic HTTPS smoke test; never seed or authenticate real customers.
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (!$app->environment('staging') || config('app.url') !== 'https://staging.tinyurls.in'
    || config('database.connections.mysql.database') !== 'u481666576_tiny_staging'
    || !config('deployment.staging_database_isolated')) {
    fwrite(STDERR, "Refusing non-isolated staging environment.\n");
    exit(1);
}
function verify(bool $condition, string $message): void {
    if (!$condition) { throw new RuntimeException($message); }
}
function requestPage($curl, string $path, ?array $data = null): array {
    curl_setopt_array($curl, [CURLOPT_URL => 'https://staging.tinyurls.in'.$path,
        CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT => 30, CURLOPT_POST => $data !== null,
        CURLOPT_HTTPHEADER => ['Accept: text/html']]);
    if ($data !== null) { curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data)); }
    $body = curl_exec($curl);
    verify($body !== false, 'HTTPS request failed: '.curl_error($curl));
    return [curl_getinfo($curl, CURLINFO_RESPONSE_CODE), $body];
}
$run = bin2hex(random_bytes(8));
try {
foreach (['free', 'creator', 'growth'] as $plan) {
    $user = null;
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_COOKIEFILE, '');
    try {
        $password = bin2hex(random_bytes(24));
        $user = App\Models\User::create(['name' => 'Staging Smoke '.$plan,
            'email' => "smoke-$run-$plan@example.invalid",
            'password' => Illuminate\Support\Facades\Hash::make($password)]);
        if ($plan !== 'free') {
            $user->subscriptions()->create(['provider' => 'staging-smoke', 'plan' => $plan,
                'status' => 'active', 'current_period_ends_at' => now()->addHour()]);
        }
        $link = $user->links()->create(['url' => 'https://example.com', 'shortened_url' => "smoke-$run-$plan"]);
        foreach ([null, '', 'https://example.com'] as $referrer) {
            App\Models\LinkClick::create(['link_id' => $link->id, 'referrer' => $referrer]);
        }
        [$status, $html] = requestPage($curl, '/login');
        verify($status === 200 && preg_match('/name="_token"[^>]*value="([^"]+)"/', $html, $token) === 1, 'Login token unavailable');
        [$status] = requestPage($curl, '/login', ['_token' => html_entity_decode($token[1]), 'email' => $user->email, 'password' => $password]);
        verify($status === 302, "$plan login failed");
        foreach (['/', '/dashboard', '/dashboard/analytics', '/dashboard/links/'.$link->id.'/analytics', '/dashboard/api', '/billing/manage', '/pricing'] as $path) {
            [$status, $html] = requestPage($curl, $path);
            verify($status === 200, "$plan $path returned $status");
            if ($plan !== 'free') {
                verify(!str_contains($html, 'data-ad-placement=') && !str_contains($html, 'adsbygoogle.js'), "$plan ads were not suppressed");
            }
        }
        [$status] = requestPage($curl, '/dashboard/analytics/export');
        verify($status === ($plan === 'free' ? 302 : 200), "$plan CSV entitlement failed");
        [$status] = requestPage($curl, '/dashboard/bulk');
        verify($status === ($plan === 'growth' ? 200 : 302), "$plan bulk entitlement failed (HTTP $status)");
        verify($user->plan() === $plan, "$plan resolved incorrectly");
        verify($user->analyticsRetentionDays() === ['free'=>30,'creator'=>365,'growth'=>730][$plan], "$plan analytics window incorrect");
        echo strtoupper($plan).": HTTPS login, dashboard, billing, analytics, CSV/bulk gates and paid ad suppression PASS\n";
    } finally {
        curl_close($curl);
        // Remove only this run's own synthetic records; never broadly truncate.
        if ($user && $user->email === "smoke-$run-$plan@example.invalid") {
            $user->subscriptions()->where('provider', 'staging-smoke')->delete();
            $user->links()->where('shortened_url', "smoke-$run-$plan")->delete();
            $user->delete();
        }
    }
}
echo "Synthetic accounts removed. No provider checkout or real payment was performed.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'Staging smoke FAILED: '.$error->getMessage()."\n");
    exit(1);
}
