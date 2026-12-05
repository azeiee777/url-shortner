<?php
// CLI-only deployment guard. Never emits keys, session IDs or customer records.
if (PHP_SAPI !== 'cli') exit(1);
umask(0077);
$root = getenv('TINYURLS_ROOT') ?: dirname(__DIR__);
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$mode = $argv[1] ?? '';
$profile = [
    'key_hash' => hash('sha256', (string)config('app.key')),
    'driver' => config('session.driver'), 'files' => config('session.files'),
    'connection' => config('session.connection'), 'table' => config('session.table'), 'store' => config('session.store'),
    'cookie' => config('session.cookie'), 'domain' => config('session.domain'), 'path' => config('session.path'),
    'serialization' => config('session.serialization', 'php'), 'encrypt' => config('session.encrypt'),
    'secure' => config('session.secure'), 'http_only' => config('session.http_only'), 'same_site' => config('session.same_site'),
    'lifetime' => config('session.lifetime'), 'expire_on_close' => config('session.expire_on_close'),
];
if ($mode === 'inspect') {
    echo json_encode(['driver' => $profile['driver'], 'serialization' => $profile['serialization'],
        'storage_writable' => $profile['driver'] !== 'file' || is_writable($profile['files']),
        'cookie_secure' => (bool)$profile['secure'], 'cookie_http_only' => (bool)$profile['http_only'],
        'lifetime_minutes' => $profile['lifetime'], 'user_idle_minutes' => config('session.idle_minutes', 30),
        'admin_idle_minutes' => config('session.admin_idle_minutes', 15)]).PHP_EOL;
    exit;
}
if (!in_array($mode, ['capture', 'verify'], true)) throw new RuntimeException('Use capture, verify or inspect.');
$path = $argv[2] ?? '';
$parent = realpath(dirname($path));
$webroot = realpath($root.'/public');
if (!$parent || !$path || is_link($path) || $parent === $webroot || str_starts_with($parent, $webroot.DIRECTORY_SEPARATOR)) throw new RuntimeException('Use a private profile path outside the public directory.');
if ($mode === 'capture') {
    if (!config('app.key') || in_array($profile['driver'], ['array', null], true)) throw new RuntimeException('Non-persistent production sessions.');
    $probe = null;
    if ($profile['driver'] === 'file') {
        if (!is_writable($profile['files'])) throw new RuntimeException('Session store is not writable.');
        $probe = ['name' => bin2hex(random_bytes(20)), 'value' => bin2hex(random_bytes(24))];
        if (file_put_contents($profile['files'].'/'.$probe['name'], serialize(['deploy_probe' => $probe['value']])) === false) throw new RuntimeException('Probe failed');
    }
    if (file_put_contents($path, json_encode(['profile' => $profile, 'probe' => $probe], JSON_THROW_ON_ERROR)) === false) throw new RuntimeException('Capture failed');
    chmod($path, 0600);
    echo "Private session compatibility profile captured.\n";
} else {
    $before = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
    if ($before['profile'] !== $profile) throw new RuntimeException('Session compatibility changed. Do not reopen deployment; preserve APP_KEY/cookies/store/serialization.');
    if ($before['probe']) {
        $probe = $before['probe'];
        if (!preg_match('/\A[a-f0-9]{40}\z/', $probe['name'])) throw new RuntimeException('Invalid probe');
        $probePath = $profile['files'].'/'.$probe['name'];
        $value = is_file($probePath) ? unserialize(file_get_contents($probePath), ['allowed_classes' => false]) : null;
        if (($value['deploy_probe'] ?? null) !== $probe['value']) throw new RuntimeException('Session storage was cleared or replaced.');
        unlink($probePath); // Only our exact synthetic probe, never a user session.
    }
    echo "Session compatibility and persistent store verified.\n";
}
