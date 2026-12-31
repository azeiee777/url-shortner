<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GreetingCard;
use Illuminate\Http\Request;

class GreetingCardsController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['status' => ['nullable', 'in:all,reported,blocked'], 'q' => ['nullable', 'string', 'max:300']]);
        $status = $filters['status'] ?? 'all';
        $search = basename((string) parse_url(trim($filters['q'] ?? ''), PHP_URL_PATH));
        $cards = GreetingCard::with(['user', 'reports'])->withCount(['replies', 'reports'])
            ->when($status === 'reported', fn ($query) => $query->has('reports')->whereNull('blocked_at'))
            ->when($status === 'blocked', fn ($query) => $query->whereNotNull('blocked_at'))
            ->when($search !== '', fn ($query) => $query->where('slug', $search))
            ->latest('id')->paginate(20)->withQueryString();

        return response()->view('admin.cards', [
            'cards' => $cards, 'status' => $status,
            'summary' => [
                'Cards made' => GreetingCard::count(), 'Made today' => GreetingCard::where('created_at', '>=', today())->count(),
                'Times opened' => (int) GreetingCard::sum('opens'), 'Blocked' => GreetingCard::whereNotNull('blocked_at')->count(),
            ],
        ])->header('Cache-Control', 'private, no-store')->header('Referrer-Policy', 'no-referrer');
    }

    public function block(int $id)
    {
        $card = GreetingCard::findOrFail($id);
        $card->forceFill(['blocked_at' => $card->blocked_at ? null : now()])->save();

        return back()->with('success', $card->blocked_at ? 'Card blocked. Its link no longer opens.' : 'Card unblocked. Its link works again.');
    }
}
