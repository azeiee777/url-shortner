<?php

namespace App\Http\Controllers;

use App\Helpers\SafeUrl;
use App\Http\Requests\QrCodeRequest;
use App\Models\Link;
use App\Models\QrCode;
use App\Services\LinkManagementService;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class QrCodeController extends Controller
{
    public function __construct(private QrCodeService $qrCodeService)
    {
    }

    public function index(Request $request)
    {
        $saved = null;
        $user = $request->user();
        if ($user && ctype_digit((string) $request->query('code'))) {
            $saved = $user->qrCodes()->find($request->query('code'))?->url;
        } elseif ($user && is_string($request->query('link'))) {
            $link = $user->links()->where('shortened_url', $request->query('link'))->first();
            $saved = $link ? url($link->shortened_url) : null;
        }

        return view('tools.qr-code', ['saved' => $saved]);
    }

    /** Saves the QR code once. Colours, size and logo are applied in the browser afterwards. */
    public function generate(QrCodeRequest $request, LinkManagementService $manager)
    {
        $user = $request->user();
        $url = $request->validated('url');
        $preset = $request->validated('preset') ?? QrCodeService::DEFAULT_PRESET;
        $link = $this->ownLink($request, $url);

        if (!$link && $request->boolean('trackable')) {
            // Scanning the same destination again should not litter the workspace with duplicates.
            $link = $user->links()->where('url', $url)->whereNull('blocked_at')->whereNull('expires_at')->first()
                ?? $manager->create(['url' => $url], $user);
        } elseif (!$link) {
            $safety = SafeUrl::check($url);
            if (!$safety['safe']) {
                throw ValidationException::withMessages(['url' => $safety['reason']]);
            }
        }

        $encoded = $link ? url($link->shortened_url) : $url;
        $code = QrCode::firstOrCreate(['user_id' => $user->id, 'url' => $encoded], ['preset' => $preset, 'link_id' => $link?->id]);
        $code->update(['preset' => $preset]);

        return response()->json([
            'success' => true,
            'text' => $encoded,
            'trackable' => (bool) $link,
            'config' => $this->qrCodeService->buildClientConfig($encoded, $preset),
            'filename' => $this->qrCodeService->getDownloadFilename($url),
        ]);
    }

    /** A QR code may point at one of the user's own short links, which the shortener itself refuses. */
    private function ownLink(Request $request, string $url): ?Link
    {
        if (parse_url($url, PHP_URL_HOST) !== parse_url(config('app.url'), PHP_URL_HOST)) {
            return null;
        }
        $link = $request->user()->links()->where('shortened_url', trim((string) parse_url($url, PHP_URL_PATH), '/'))->first();
        if (!$link) {
            throw ValidationException::withMessages(['url' => 'Use one of your own short links, or the original web address.']);
        }

        return $link;
    }
}
