<?php

namespace App\Http\Controllers;

use App\Support\Guides;
use App\Support\Seo;

class SeoController extends Controller
{
    public function guides()
    {
        return view('guides.index', ['guides' => Guides::all()]);
    }

    public function guide(string $slug)
    {
        abort_unless($guide = Guides::find($slug), 404);

        return view('guides.show', ['guide' => $guide, 'related' => Guides::related($guide)]);
    }

    public function sitemap()
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach (Seo::sitemap() as $path => $updated) {
            $xml .= '    <url><loc>' . e(Seo::baseUrl() . $path) . '</loc>' . ($updated ? "<lastmod>$updated</lastmod>" : '') . "</url>\n";
        }

        return response($xml . "</urlset>\n", 200, ['Content-Type' => 'application/xml; charset=UTF-8', 'Cache-Control' => 'public, max-age=3600']);
    }
}
