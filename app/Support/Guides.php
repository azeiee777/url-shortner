<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Guides are Markdown files in resources/content/guides. Adding a file publishes it:
 * the index, sitemap, navigation and structured data pick it up by themselves.
 *
 * Each file starts with "key: value" lines between --- markers. Lines starting with
 * "faq:" hold "Question | Answer".
 */
final class Guides
{
    public static function all(): Collection
    {
        $files = glob(resource_path('content/guides/*.md')) ?: [];
        $version = md5(implode('|', array_map(fn ($file) => $file . filemtime($file), $files)));

        return collect(Cache::remember("guides:$version", 86400, fn () => array_map([self::class, 'parse'], $files)))
            ->sortBy('order')->values();
    }

    public static function find(string $slug): ?array
    {
        return self::all()->firstWhere('slug', $slug);
    }

    /** @return Collection<int, array> */
    public static function related(array $guide, int $limit = 3): Collection
    {
        return self::all()->where('slug', '!=', $guide['slug'])
            ->sortByDesc(fn ($other) => $other['topic'] === $guide['topic'])->take($limit)->values();
    }

    private static function parse(string $file): array
    {
        [, $header, $body] = explode('---', str_replace("\r\n", "\n", (string) file_get_contents($file)), 3);
        $guide = ['slug' => basename($file, '.md'), 'faq' => [], 'order' => 100];
        foreach (array_filter(explode("\n", trim($header))) as $line) {
            [$key, $value] = array_map('trim', explode(':', $line, 2));
            if ($key === 'faq') {
                [$question, $answer] = array_map('trim', explode('|', $value, 2));
                $guide['faq'][] = compact('question', 'answer');
            } else {
                $guide[$key] = $value;
            }
        }
        $html = Str::markdown(trim($body), ['html_input' => 'escape', 'allow_unsafe_links' => false]);
        $guide['sections'] = [];
        $guide['html'] = preg_replace_callback('~<h2>(.*?)</h2>~', function ($match) use (&$guide) {
            $id = Str::slug(html_entity_decode(strip_tags($match[1])));
            $guide['sections'][$id] = html_entity_decode(strip_tags($match[1]), ENT_QUOTES);

            return "<h2 id=\"$id\">{$match[1]}</h2>";
        }, $html);
        $guide['order'] = (int) $guide['order'];
        $guide['minutes'] = max(1, (int) round(str_word_count(strip_tags($html)) / 220));
        $guide['updated_label'] = Carbon::parse($guide['updated'])->format('j F Y');

        return $guide;
    }
}
