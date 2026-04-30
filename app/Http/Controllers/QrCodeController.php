<?php

namespace App\Http\Controllers;

use App\Http\Requests\QrCodeRequest;
use App\Models\QrCode;
use App\Services\QrCodeService;
use Illuminate\Support\Facades\Auth;

class QrCodeController extends Controller
{
    private QrCodeService $qrCodeService;

    public function __construct(QrCodeService $qrCodeService)
    {
        $this->qrCodeService = $qrCodeService;
    }

    public function index()
    {
        $sizePresets = $this->qrCodeService->getSizePresets();

        return view('tools.qr-code', compact('sizePresets'));
    }

    public function generate(QrCodeRequest $request)
    {
        $validated = $request->validated();
        $url       = $validated['url'];
        $preset    = $validated['preset'] ?? 'md';

        QrCode::create([
            'user_id' => Auth::id(),
            'url'     => $url,
            'preset'  => $preset,
        ]);

        return response()->json([
            'success'  => true,
            'config'   => $this->qrCodeService->buildClientConfig($url, $preset),
            'filename' => $this->qrCodeService->getDownloadFilename($url),
        ]);
    }
}
