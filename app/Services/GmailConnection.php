<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class GmailConnection
{
    public const SEND_SCOPE = 'https://www.googleapis.com/auth/gmail.send';

    public function configured(): bool
    {
        return (bool) config('gmail.enabled') && is_file(config('gmail.client_file', ''));
    }

    public function connected(): bool
    {
        if (!$this->configured() || !is_file(config('gmail.token_file', ''))) {
            return false;
        }
        try {
            $token = $this->readToken();
            return !empty($token['refresh_token']) && ($token['sender'] ?? '') === config('gmail.sender');
        } catch (Throwable) {
            return false;
        }
    }

    public function authorizationUrl(string $state, string $challenge): string
    {
        $client = $this->client();
        return 'https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => $client['client_id'],
            'redirect_uri' => config('gmail.redirect_uri'),
            'response_type' => 'code',
            'scope' => 'openid email '.self::SEND_SCOPE,
            'access_type' => 'offline',
            'prompt' => 'consent',
            'login_hint' => config('gmail.sender'),
            'state' => $state,
            'code_challenge' => $challenge,
            'code_challenge_method' => 'S256',
        ], '', '&', PHP_QUERY_RFC3986);
    }

    public function connect(string $code, string $verifier): void
    {
        $client = $this->client();
        try {
            $response = Http::asForm()->connectTimeout(5)->timeout(15)->post('https://oauth2.googleapis.com/token', [
                'code' => $code, 'code_verifier' => $verifier,
                'client_id' => $client['client_id'], 'client_secret' => $client['client_secret'],
                'redirect_uri' => config('gmail.redirect_uri'), 'grant_type' => 'authorization_code',
            ]);
            if (!$response->successful()) {
                throw new RuntimeException('Google authorization failed. Please reconnect.');
            }
            $token = $response->json();
            $scopes = explode(' ', (string) ($token['scope'] ?? ''));
            $allowed = ['openid', 'email', 'https://www.googleapis.com/auth/userinfo.email', self::SEND_SCOPE];
            if (empty($token['access_token']) || empty($token['refresh_token']) || !in_array(self::SEND_SCOPE, $scopes, true)
                || array_diff($scopes, $allowed)) {
                throw new RuntimeException('Google did not grant persistent send-only access.');
            }
            // Identity-only access verifies the sender, without reading mailbox data.
            $identity = Http::withToken($token['access_token'])->connectTimeout(5)->timeout(15)
                ->get('https://openidconnect.googleapis.com/v1/userinfo');
            if (!$identity->successful() || $identity->json('email_verified') !== true
                || strtolower((string) $identity->json('email')) !== strtolower(config('gmail.sender'))) {
                throw new RuntimeException('Authorize the configured Zehn sender account, not another mailbox.');
            }
            $token['sender'] = config('gmail.sender');
            $token['expires_at'] = time() + (int) ($token['expires_in'] ?? 3600);
            $this->withLock(function () use ($token) { $this->writeToken($token); });
        } catch (Throwable) {
            // Never attach the original HTTP exception: it may contain tokens or secrets.
            throw new RuntimeException('Google mail connection failed. Check the sender and consent, then retry.');
        }
    }

    public function accessToken(): string
    {
        return $this->withLock(function () {
            $token = $this->readToken();
            if (($token['sender'] ?? '') !== config('gmail.sender') || empty($token['refresh_token'])) {
                throw new RuntimeException('Google mail must be reconnected by the owner.');
            }
            if (!empty($token['access_token']) && ($token['expires_at'] ?? 0) > time() + 60) {
                return $token['access_token'];
            }
            $client = $this->client();
            try {
                $response = Http::asForm()->connectTimeout(5)->timeout(15)->post('https://oauth2.googleapis.com/token', [
                    'client_id' => $client['client_id'], 'client_secret' => $client['client_secret'],
                    'refresh_token' => $token['refresh_token'], 'grant_type' => 'refresh_token',
                ]);
                if (!$response->successful() || !$response->json('access_token')) {
                    throw new RuntimeException('Google mail needs reconnection.');
                }
                $token['access_token'] = $response->json('access_token');
                $token['expires_at'] = time() + (int) $response->json('expires_in', 3600);
                $this->writeToken($token);
                return $token['access_token'];
            } catch (Throwable) {
                throw new RuntimeException('Google mail credentials require owner reconnection.');
            }
        });
    }

    private function client(): array
    {
        if (!$this->configured()) {
            throw new RuntimeException('Google mail is not configured.');
        }
        try {
            $client = json_decode(file_get_contents(config('gmail.client_file')), true, 512, JSON_THROW_ON_ERROR)['web'] ?? [];
            if (empty($client['client_id']) || empty($client['client_secret'])
                || !in_array(config('gmail.redirect_uri'), $client['redirect_uris'] ?? [], true)) {
                throw new RuntimeException('Invalid mail client configuration.');
            }
            return $client;
        } catch (Throwable) {
            throw new RuntimeException('Google mail client configuration is invalid.');
        }
    }

    private function readToken(): array
    {
        try {
            return json_decode(Crypt::decryptString(file_get_contents(config('gmail.token_file'))), true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            throw new RuntimeException('Google mail token is unavailable.');
        }
    }

    private function writeToken(array $token): void
    {
        // Keep only the minimum needed fields; do not retain ID tokens or provider responses.
        $payload = array_intersect_key($token, array_flip(['sender', 'refresh_token', 'access_token', 'expires_at']));
        $path = config('gmail.token_file');
        $temporary = $path.'.'.bin2hex(random_bytes(8)).'.tmp';
        $handle = fopen($temporary, 'x');
        if (!$handle) {
            throw new RuntimeException('Cannot save Google mail token.');
        }
        try {
            chmod($temporary, 0600);
            $encrypted = Crypt::encryptString(json_encode($payload, JSON_THROW_ON_ERROR));
            if (fwrite($handle, $encrypted) !== strlen($encrypted)) {
                throw new RuntimeException('Cannot save Google mail token.');
            }
            fclose($handle);
            $handle = null;
            if (!rename($temporary, $path)) {
                throw new RuntimeException('Cannot save Google mail token.');
            }
        } finally {
            if (is_resource($handle)) { fclose($handle); }
            if (is_file($temporary)) { unlink($temporary); }
        }
    }

    private function withLock(callable $callback): mixed
    {
        $directory = dirname(config('gmail.token_file'));
        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new RuntimeException('Private mail storage is unavailable.');
        }
        $lock = fopen(config('gmail.token_file').'.lock', 'c');
        if (!$lock) { throw new RuntimeException('Private mail storage is unavailable.'); }
        chmod(config('gmail.token_file').'.lock', 0600);
        try {
            // Non-blocking: do not hold HTTP workers indefinitely during refresh contention.
            if (!flock($lock, LOCK_EX | LOCK_NB)) { throw new RuntimeException('Google mail is busy. Retry shortly.'); }
            return $callback();
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
}
