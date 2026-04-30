<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user    = Auth::user();
        $tab     = $request->query('tab', 'links');
        $links   = $user->links()->paginate(15, ['*'], 'links_page');
        $qrCodes = $user->qrCodes()->paginate(15, ['*'], 'qr_page');

        return view('dashboard.index', compact('user', 'links', 'qrCodes', 'tab'));
    }

    public function deleteLink($id)
    {
        Auth::user()->links()->findOrFail($id)->delete();
        return back()->with('success', 'Link deleted successfully.');
    }

    public function deleteQr($id)
    {
        Auth::user()->qrCodes()->findOrFail($id)->delete();
        return back()->with('success', 'QR code deleted successfully.');
    }
}
