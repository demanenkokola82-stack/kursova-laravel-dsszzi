<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Item;
use App\Models\User;
use Illuminate\View\View;

/**
 * Головна сторінка адміністративної панелі.
 */
class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $counts = [
            'items' => Item::count(),
            'drafts' => Item::where('status', Item::STATUS_DRAFT)->count(),
            'users' => User::where('role', User::ROLE_USER)->count(),
            'active' => Application::where('status', Application::STATUS_ACTIVE)->count(),
        ];

        $latestApplications = Application::with(['user', 'item'])->latest()->take(8)->get();

        return view('admin.dashboard', compact('counts', 'latestApplications'));
    }
}
