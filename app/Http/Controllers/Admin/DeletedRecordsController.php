<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Link, QrCode, UnsafeUrl, Celebration, GreetingCard};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeletedRecordsController extends Controller
{
    private const TYPES = ['users' => User::class, 'links' => Link::class,
        'qr_codes' => QrCode::class, 'unsafe_urls' => UnsafeUrl::class, 'celebrations' => Celebration::class, 'greeting_cards' => GreetingCard::class];

    public function index(Request $request)
    {
        $request->validate(['type' => 'nullable|in:'.implode(',', array_keys(self::TYPES)), 'q' => 'nullable|string|max:200']);
        $type = $request->input('type', 'links');
        $query = self::TYPES[$type]::onlyTrashed();
        if ($request->filled('q') && $type === 'users') {
            $query->matching($request->input('q'));
        } elseif ($request->filled('q')) {
            $query->where(function ($query) use ($request, $type) {
                $columns = ['celebrations' => ['name', 'slug'], 'greeting_cards' => ['slug']][$type] ?? ['url'];
                foreach ($columns as $column) $query->orWhere($column, 'like', '%'.$request->input('q').'%');
                if ($type === 'links') $query->orWhere('shortened_url', 'like', '%'.$request->input('q').'%');
            });
        }
        $records = $query->orderByDesc('deleted_at')->orderByDesc('id')->paginate(20)->withQueryString();
        $events = DB::table('record_deletion_events')->where('record_type', $type)
            ->whereIn('record_id', $records->pluck('id'))->orderByDesc('id')->get()->groupBy('record_id');
        $counts = collect(self::TYPES)->map(fn ($model) => $model::onlyTrashed()->count());
        return response()->view('admin.deleted-records', compact('records', 'type', 'events', 'counts'))
            ->header('Cache-Control', 'private, no-store')->header('Referrer-Policy', 'no-referrer');
    }

    public function restore(Request $request, string $type, int $id)
    {
        abort_unless(isset(self::TYPES[$type]), 404);
        DB::transaction(function () use ($type, $id) {
            $record = self::TYPES[$type]::onlyTrashed()->lockForUpdate()->findOrFail($id);
            // Account verification, bans, passwords and paid entitlements remain
            // unchanged. Revoked credentials are never restored.
            $record->restore();
        });
        return redirect()->route('admin.deleted-records', ['type' => $type])->with('success', 'Record restored. Existing verification and safety rules still apply.');
    }
}
