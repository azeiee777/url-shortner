<?php

namespace App\Http\Controllers;

use App\Http\Requests\QrCodeRequest;
use App\Services\QrCodeService;

class QrCodeController extends Controller
{
    private QrCodeService $qrCodeService;

    public function __construct(QrCodeService $qrCodeService)
    {
        $this->qrCodeService = $qrCodeService;
    }

    /**
     * Display the standalone QR code generator page.
     */
    public function index()
    {
        $sizePresets = $this->qrCodeService->getSizePresets();

        return view('tools.qr-code', compact('sizePresets'));
    }

    /**
     * Validate the URL and return the client-side QR config via JSON.
     * Generation itself happens in the browser — keeps the server stateless and fast.
     */
    public function generate(QrCodeRequest $request)
    {
        $validated = $request->validated();
        $url       = $validated['url'];
        $preset    = $validated['preset'] ?? 'md';

        return response()->json([
            'success'  => true,
            'config'   => $this->qrCodeService->buildClientConfig($url, $preset),
            'filename' => $this->qrCodeService->getDownloadFilename($url),
        ]);
    }
}
