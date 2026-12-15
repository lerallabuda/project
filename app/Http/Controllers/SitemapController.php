<?php

namespace App\Http\Controllers;

use App\Models\YogaClass;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $classes = YogaClass::select(['id', 'updated_at'])->get()->map(fn ($class) => [
            'loc' => route('classes.show', $class),
            'lastmod' => $class->updated_at->toDateString(),
        ]);

        $urls = collect([route('home'), route('classes.index'), route('contact.create')])
            ->map(fn ($loc) => ['loc' => $loc])
            ->merge($classes);

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }
}
