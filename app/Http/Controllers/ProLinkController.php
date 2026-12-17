<?php

namespace App\Http\Controllers;

use App\Services\LinkManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ProLinkController extends Controller
{
    public function edit(Request $request, $id)
    {
        $link = $request->user()->links()->findOrFail($id);
        parse_str((string) parse_url($link->url, PHP_URL_QUERY), $query);
        $utm = array_intersect_key($query, array_flip(LinkManagementService::UTM_FIELDS));
        $utm = array_map(function ($value) { return is_scalar($value) ? $value : ''; }, $utm);

        return view('dashboard.edit-link', compact('link', 'utm'));
    }

    public function update(Request $request, $id, LinkManagementService $manager)
    {
        $link = $request->user()->links()->findOrFail($id);
        $manager->update($link, $request->all(), $request->user());

        return redirect()->route('dashboard')->with('success', 'Link updated. Your short URL and existing QR codes still work.');
    }

    public function bulk(Request $request)
    {
        abort_unless($request->user()->hasFeature('bulk_links'), 403);

        return view('dashboard.bulk-links');
    }

    public function storeBulk(Request $request, LinkManagementService $manager)
    {
        abort_unless($request->user()->hasFeature('bulk_links'), 403);
        $request->validate(['urls' => ['required', 'string', 'max:210000'], 'campaign' => ['nullable', 'string', 'max:80']]);
        $urls = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $request->input('urls'))), function ($url) { return $url !== ''; }));
        if (count($urls) < 1 || count($urls) > 100) {
            throw ValidationException::withMessages(['urls' => 'Enter between 1 and 100 destination URLs, one per line.']);
        }

        $results = [];
        $started = microtime(true);
        foreach ($urls as $index => $url) {
            if (microtime(true) - $started > 20) {
                $results[] = ['row' => $index + 1, 'url' => $url, 'error' => 'Not processed: the time limit was reached. Retry this URL in a new batch.'];
                continue;
            }
            try {
                $link = $manager->create(['url' => $url, 'campaign' => $request->input('campaign')], $request->user(), true);
                $results[] = ['row' => $index + 1, 'url' => $url, 'short_url' => url($link->shortened_url)];
            } catch (ValidationException $exception) {
                $results[] = ['row' => $index + 1, 'url' => $url, 'error' => collect($exception->errors())->flatten()->first()];
            } catch (\Throwable $exception) {
                Log::error('Bulk link creation failed', ['user_id' => $request->user()->id, 'exception' => get_class($exception)]);
                $results[] = ['row' => $index + 1, 'url' => $url, 'error' => 'Unable to create this link. Please try this URL again.'];
            }
        }

        return redirect()->route('dashboard.bulk')->with('bulk_results', $results);
    }
}
