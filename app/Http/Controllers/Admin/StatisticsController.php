<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\View\View;

/**
 * Статистичні показники роботи системи.
 */
class StatisticsController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'items_total' => Item::count(),
            'items_published' => Item::published()->count(),
            'users_total' => User::where('role', User::ROLE_USER)->count(),
            'applications_active' => Application::where('status', Application::STATUS_ACTIVE)->count(),
            'applications_cancelled' => Application::where('status', Application::STATUS_CANCELLED)->count(),
        ];

        // П'ять курсів із найбільшою кількістю активних заявок.
        $topItems = Item::with('category')
            ->withActiveCount()
            ->orderByDesc('active_applications_count')
            ->orderBy('title')
            ->take(5)
            ->get();

        // Розподіл курсів і активних заявок за категоріями.
        $byCategory = Category::withCount('items')
            ->get()
            ->map(function (Category $c) {
                $c->active_count = Application::where('status', Application::STATUS_ACTIVE)
                    ->whereHas('item', fn ($q) => $q->where('category_id', $c->id))
                    ->count();

                return $c;
            });

        return view('admin.statistics', compact('stats', 'topItems', 'byCategory'));
    }
}
