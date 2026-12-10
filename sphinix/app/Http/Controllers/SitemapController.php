<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\Insight;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public const CACHE_KEY = 'sphinix.sitemap.xml';

    public static function forgetCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function xml(): Response
    {
        $xml = Cache::remember(self::CACHE_KEY, now()->addHours(12), function (): string {
            $urls = [
                ['loc' => route('home'), 'changefreq' => 'weekly', 'priority' => '1.0'],
                ['loc' => route('about'), 'changefreq' => 'monthly', 'priority' => '0.8'],
                ['loc' => route('services.index'), 'changefreq' => 'monthly', 'priority' => '0.9'],
                ['loc' => route('services.social'), 'changefreq' => 'monthly', 'priority' => '0.85'],
                ['loc' => route('services.seo'), 'changefreq' => 'monthly', 'priority' => '0.85'],
                ['loc' => route('services.google-ads'), 'changefreq' => 'monthly', 'priority' => '0.85'],
                ['loc' => route('services.branding'), 'changefreq' => 'monthly', 'priority' => '0.85'],
                ['loc' => route('services.video'), 'changefreq' => 'monthly', 'priority' => '0.85'],
                ['loc' => route('services.ecommerce'), 'changefreq' => 'monthly', 'priority' => '0.85'],
                ['loc' => route('services.email'), 'changefreq' => 'monthly', 'priority' => '0.85'],
                ['loc' => route('services.dev'), 'changefreq' => 'monthly', 'priority' => '0.85'],
                ['loc' => route('products.index'), 'changefreq' => 'monthly', 'priority' => '0.85'],
                ['loc' => route('work.index'), 'changefreq' => 'weekly', 'priority' => '0.9'],
                ['loc' => route('insights.index'), 'changefreq' => 'weekly', 'priority' => '0.85'],
                ['loc' => route('contact.show'), 'changefreq' => 'monthly', 'priority' => '0.8'],
                ['loc' => route('privacy-policy'), 'changefreq' => 'yearly', 'priority' => '0.5'],
            ];

            foreach (CaseStudy::published()->get(['slug', 'updated_at']) as $study) {
                $urls[] = [
                    'loc' => route('work.show', $study->slug),
                    'lastmod' => $study->updated_at?->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.8',
                ];
            }

            foreach (Insight::published()->get(['slug', 'external_url', 'published_at', 'updated_at']) as $insight) {
                if ($insight->external_url) {
                    continue;
                }

                $lastmod = $insight->updated_at ?? $insight->published_at;
                $urls[] = [
                    'loc' => route('insights.show', $insight->slug),
                    'lastmod' => $lastmod?->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.75',
                ];
            }

            $lines = [
                '<?xml version="1.0" encoding="UTF-8"?>',
                '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
            ];

            foreach ($urls as $item) {
                $loc = htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $lines[] = '    <url>';
                $lines[] = "        <loc>{$loc}</loc>";
                if (! empty($item['lastmod'])) {
                    $lastmod = htmlspecialchars((string) $item['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
                    $lines[] = "        <lastmod>{$lastmod}</lastmod>";
                }
                $lines[] = "        <changefreq>{$item['changefreq']}</changefreq>";
                $lines[] = "        <priority>{$item['priority']}</priority>";
                $lines[] = '    </url>';
            }

            $lines[] = '</urlset>';

            return implode("\n", $lines)."\n";
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function robots(): Response
    {
        $content = implode("\n", [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /admin/',
            '',
            'Sitemap: '.url('/sitemap.xml'),
            '',
        ]);

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
