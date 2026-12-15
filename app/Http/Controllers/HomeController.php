<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use App\Models\YogaClass;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        // данные для поисковиков (schema.org); замени адрес и телефон на настоящие
        $structured = [
            '@context' => 'https://schema.org',
            '@type' => 'SportsActivityLocation',
            'name' => 'Zen Co.',
            'description' => __('Zen Co. — joogastuudio ja teadliku liikumise kodu.'),
            'url' => url('/'),
            'image' => asset('images/hero-960.webp'),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Tallinn',
                'addressCountry' => 'EE',
            ],
        ];

        return view('home', [
            'classes' => YogaClass::with('instructor')->latest('id')->limit(8)->get(),
            'instructors' => Instructor::orderBy('name')->limit(4)->get(),
            'structured' => $structured,
        ]);
    }
}
