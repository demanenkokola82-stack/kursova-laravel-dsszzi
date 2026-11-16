<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\View\View;

/**
 * Перегляд заявок на конкретний курс.
 */
class ItemApplicationController extends Controller
{
    public function __invoke(Item $item): View
    {
        $applications = $item->applications()
            ->with('user')
            ->orderByRaw("case when status = 'active' then 0 else 1 end")
            ->latest()
            ->get();

        $item->loadCount([
            'applications as active_applications_count' => fn ($q) => $q->where('status', 'active'),
        ]);

        return view('admin.items.applications', compact('item', 'applications'));
    }
}
