<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\View\View;

/**
 * Головна сторінка: опис системи та блок актуальних курсів.
 */
class HomeController extends Controller
{
    public function __invoke(): View
    {
        $upcoming = Item::upcoming()
            ->with('category')
            ->withActiveCount()
            ->orderBy('starts_at')
            ->take(6)
            ->get();

        $stats = [
            'courses' => Item::upcoming()->count(),
            'categories' => Category::count(),
        ];

        return view('home', compact('upcoming', 'stats'));
    }
}
