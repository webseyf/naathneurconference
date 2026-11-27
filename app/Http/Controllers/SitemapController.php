<?php

namespace App\Http\Controllers;

use App\Models\NewsArticle;
use App\Models\Programme;
use App\Models\WebsiteSetting;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function robots(): Response
    {
        // Default to enabled for live search engines
        $indexingEnabled = env('SEO_INDEXING_ENABLED', true);
        try {
            $setting = WebsiteSetting::get('indexing_enabled', '1');
            if ($setting === '0' || $setting === false || $setting === 'false') {
                $indexingEnabled = false;
            } else {
                $indexingEnabled = true;
            }
        } catch (\Throwable $e) {
            $indexingEnabled = true;
        }

        if (!$indexingEnabled) {
            $content = "User-agent: *\nDisallow: /\n# Staging and review deployment: Search indexing is intentionally disabled.\n";
            return response($content, 200)->header('Content-Type', 'text/plain');
        }

        $domain = rtrim(WebsiteSetting::get('official_domain', 'https://www.naathnuerassembly.com'), '/');
        $content = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /admin/\nDisallow: /storage/framework/\n\n# Sitemaps\nSitemap: {$domain}/sitemap.xml\n";
        return response($content, 200)->header('Content-Type', 'text/plain');
    }

    public function sitemap(): Response
    {
        $indexingEnabled = env('SEO_INDEXING_ENABLED', true);
        try {
            $setting = WebsiteSetting::get('indexing_enabled', '1');
            if ($setting === '0' || $setting === false || $setting === 'false') {
                $indexingEnabled = false;
            } else {
                $indexingEnabled = true;
            }
        } catch (\Throwable $e) {
            $indexingEnabled = true;
        }

        $domain = rtrim(WebsiteSetting::get('official_domain', 'https://www.naathnuerassembly.com'), '/');

        $staticRoutes = [
            '/' => ['priority' => '1.0', 'changefreq' => 'daily'],
            '/conference' => ['priority' => '0.95', 'changefreq' => 'daily'],
            '/conference/register' => ['priority' => '0.90', 'changefreq' => 'weekly'],
            '/books' => ['priority' => '0.90', 'changefreq' => 'weekly'],
            '/books/queen-of-kings-edition-2' => ['priority' => '0.85', 'changefreq' => 'monthly'],
            '/books/queen-of-kings-canaan-wakanda' => ['priority' => '0.85', 'changefreq' => 'monthly'],
            '/gallery' => ['priority' => '0.90', 'changefreq' => 'weekly'],
            '/leadership' => ['priority' => '0.85', 'changefreq' => 'weekly'],
            '/about' => ['priority' => '0.85', 'changefreq' => 'monthly'],
            '/history-heritage' => ['priority' => '0.85', 'changefreq' => 'monthly'],
            '/governance' => ['priority' => '0.80', 'changefreq' => 'monthly'],
            '/membership' => ['priority' => '0.80', 'changefreq' => 'weekly'],
            '/membership/apply' => ['priority' => '0.80', 'changefreq' => 'weekly'],
            '/programmes' => ['priority' => '0.80', 'changefreq' => 'weekly'],
            '/women-youth' => ['priority' => '0.75', 'changefreq' => 'monthly'],
            '/partnerships' => ['priority' => '0.75', 'changefreq' => 'monthly'],
            '/news' => ['priority' => '0.80', 'changefreq' => 'daily'],
            '/documents' => ['priority' => '0.75', 'changefreq' => 'weekly'],
            '/contact' => ['priority' => '0.70', 'changefreq' => 'monthly'],
            '/privacy' => ['priority' => '0.50', 'changefreq' => 'yearly'],
        ];

        $news = NewsArticle::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->get();

        $programmes = Programme::where('status', 'published')->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($staticRoutes as $route => $meta) {
            $xml .= '<url>';
            $xml .= "<loc>{$domain}{$route}</loc>";
            $xml .= '<lastmod>' . now()->startOfDay()->toAtomString() . '</lastmod>';
            $xml .= "<changefreq>{$meta['changefreq']}</changefreq>";
            $xml .= "<priority>{$meta['priority']}</priority>";
            $xml .= '</url>';
        }

        foreach ($news as $article) {
            $xml .= '<url>';
            $xml .= "<loc>{$domain}/news/{$article->slug}</loc>";
            $xml .= '<lastmod>' . ($article->updated_at ? $article->updated_at->toAtomString() : now()->toAtomString()) . '</lastmod>';
            $xml .= '<changefreq>monthly</changefreq>';
            $xml .= '<priority>0.7</priority>';
            $xml .= '</url>';
        }

        foreach ($programmes as $prog) {
            $xml .= '<url>';
            $xml .= "<loc>{$domain}/programmes/{$prog->slug}</loc>";
            $xml .= '<changefreq>monthly</changefreq>';
            $xml .= '<priority>0.7</priority>';
            $xml .= '</url>';
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
