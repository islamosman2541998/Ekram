<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Articles;
use App\Models\CategoryProjects;
use App\Models\CharityProject;
use App\Models\News;
use App\Models\Pages;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class SitemapController extends Controller
{
    public function index()
    {
        $sections = [
            'categories' => CategoryProjects::class,
            'projects'   => CharityProject::class,
            'news'       => News::class,
            'blogs'      => Articles::class,
            'pages'      => Pages::class,
        ];
        $static = ['', 'categories', 'news', 'blogs', 'contact-us', 'volunteering/join-community', 'beneficiaries/join-community'];
        $locales = array_keys(LaravelLocalization::getSupportedLocales());
        $urls = [];

        foreach ($locales as $locale) {
            foreach ($static as $path) {
                $urls[] = ['loc' => rtrim(url($locale . '/' . $path), '/'), 'lastmod' => null];
            }
        }

        foreach ($sections as $prefix => $model) {
            foreach ($model::active()->with('trans')->get() as $item) {
                foreach ($item->trans->whereIn('locale', $locales) as $trans) {
                    if ($trans->slug) {
                        $urls[] = [
                            'loc'     => url($trans->locale . '/' . $prefix . '/' . rawurlencode($trans->slug)),
                            'lastmod' => $item->updated_at?->toAtomString(),
                        ];
                    }
                }
            }
        }

        return response()->view('site.sitemap', compact('urls'))->header('Content-Type', 'application/xml');
    }
}
