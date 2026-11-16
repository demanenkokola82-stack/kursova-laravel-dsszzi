<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Публічний каталог курсів та детальна сторінка курсу.
 */
class ItemController extends Controller
{
    /** Каталог: пошук, фільтри за категорією і датою, пагінація по 9. */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:120'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
        ]);

        $items = Item::published()
            ->with('category')
            ->withActiveCount()
            ->when($filters['q'] ?? null, fn ($q, $search) => $q->where('title', 'like', '%'.$search.'%'))
            ->when($filters['category'] ?? null, fn ($q, $slug) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->when($filters['date_from'] ?? null, fn ($q, $from) => $q->where('starts_at', '>=', \Illuminate\Support\Carbon::parse($from)->startOfDay()))
            ->when($filters['date_to'] ?? null, fn ($q, $to) => $q->where('starts_at', '<=', \Illuminate\Support\Carbon::parse($to)->endOfDay()))
            ->orderBy('starts_at')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('items.index', compact('items', 'categories', 'filters'));
    }

    /** Детальна сторінка. Чернетки доступні лише адміністратору (інакше 404). */
    public function show(Request $request, Item $item): View
    {
        if ($item->status === Item::STATUS_DRAFT && ! $request->user()?->isAdmin()) {
            abort(404);
        }

        $item->load('category')->loadCount([
            'applications as active_applications_count' => fn ($q) => $q->where('status', 'active'),
        ]);

        $myApplication = $request->user()
            ? $item->applications()->where('user_id', $request->user()->id)->first()
            : null;

        return view('items.show', compact('item', 'myApplication'));
    }
}
