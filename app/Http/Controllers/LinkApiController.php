<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Services\LinkManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\PersonalAccessToken;

class LinkApiController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeKey($request, 'links:read');
        $links = $request->user()->links()->paginate(50);

        return response()->json(['data' => $links->getCollection()->map(function ($link) { return $this->serialize($link); }), 'meta' => ['current_page' => $links->currentPage(), 'last_page' => $links->lastPage(), 'total' => $links->total()]]);
    }

    public function show(Request $request, $id)
    {
        $this->authorizeKey($request, 'links:read');

        return response()->json(['data' => $this->serialize($request->user()->links()->findOrFail($id))]);
    }

    public function store(Request $request, LinkManagementService $manager)
    {
        $this->authorizeKey($request, 'links:write');
        // Lock the owner row to serialize monthly counts across all of their keys.
        $link = DB::transaction(function () use ($request, $manager) {
            $request->user()->newQuery()->whereKey($request->user()->id)->lockForUpdate()->first();
            $key = ['user_id' => $request->user()->id, 'month' => now()->format('Y-m')];
            $used = (int) DB::table('api_link_usage')->where($key)->value('created_count');
            $limit = (int) config('plans.tiers.pro.api_monthly_limit', 1000);
            abort_if($used >= $limit, 429, 'Your monthly API creation allowance is used. It resets on the first day of next month (UTC).');
            $link = $manager->create($request->all(), $request->user(), true);
            DB::table('api_link_usage')->updateOrInsert($key, ['created_count' => $used + 1, 'updated_at' => now()]);

            return $link;
        }, 3);

        return response()->json(['data' => $this->serialize($link)], 201);
    }

    public function update(Request $request, $id, LinkManagementService $manager)
    {
        $this->authorizeKey($request, 'links:write');
        $link = $request->user()->links()->findOrFail($id);
        $manager->update($link, $request->all(), $request->user());

        return response()->json(['data' => $this->serialize($link)]);
    }

    private function authorizeKey(Request $request, string $ability): void
    {
        abort_unless($request->user()->hasFeature('api_access') && !$request->user()->isBanned(), 403, 'An active Pro plan is required.');
        $token = $request->user()->currentAccessToken();
        abort_unless($token instanceof PersonalAccessToken && $token->can($ability), 403, 'This API key does not have the required permission.');
    }

    private function serialize(Link $link): array
    {
        return [
            'id' => $link->id,
            'url' => $link->url,
            'alias' => $link->shortened_url,
            'short_url' => url($link->shortened_url),
            'campaign' => $link->campaign,
            'expires_at' => $link->expires_at ? $link->expires_at->toIso8601String() : null,
            'password_protected' => (bool) $link->password_hash,
            'direct' => (bool) $link->direct,
            'click_count' => (int) $link->click_count,
            'created_at' => $link->created_at->toIso8601String(),
        ];
    }
}
