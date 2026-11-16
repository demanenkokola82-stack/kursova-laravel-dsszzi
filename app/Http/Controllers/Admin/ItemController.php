<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * CRUD-операції над курсами в адміністративній панелі.
 */
class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');

        $items = Item::with('category')
            ->withActiveCount()
            ->withCount('applications')
            ->when(array_key_exists($status, Item::STATUSES), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.items.index', compact('items', 'status'));
    }

    public function create(): View
    {
        return view('admin.items.create', [
            'item' => new Item(['status' => Item::STATUS_DRAFT, 'capacity' => 20]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StoreItemRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('items', 'public');
        }

        $item = new Item($data);
        $item->created_by = $request->user()->id;
        $item->save();

        return redirect()->route('admin.items.show', $item)->with('success', 'Курс успішно створено.');
    }

    public function show(Item $item): View
    {
        $item->load(['category', 'author'])->loadCount([
            'applications as active_applications_count' => fn ($q) => $q->where('status', 'active'),
            'applications',
        ]);

        return view('admin.items.show', compact('item'));
    }

    public function edit(Item $item): View
    {
        return view('admin.items.edit', [
            'item' => $item,
            'categories' => Category::orderBy('name')->get(),
            'activeCount' => $item->activeApplications()->count(),
        ]);
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $old = $item->image_path;
            $data['image_path'] = $request->file('image')->store('items', 'public');
            if ($old) {
                Storage::disk('public')->delete($old);
            }
        }

        $item->update($data);

        return redirect()->route('admin.items.show', $item)->with('success', 'Зміни збережено.');
    }

    /**
     * Видалення. Курс, на який уже подано заявки, фізично не видаляється,
     * а переводиться до архіву.
     */
    public function destroy(Item $item): RedirectResponse
    {
        if ($item->applications()->exists()) {
            $item->update(['status' => Item::STATUS_ARCHIVED]);

            return redirect()->route('admin.items.index')
                ->with('warning', "Курс «{$item->title}» має заявки, тому його не видалено, а переведено до архіву.");
        }

        if ($item->image_path) {
            Storage::disk('public')->delete($item->image_path);
        }
        $item->delete();

        return redirect()->route('admin.items.index')->with('success', 'Курс видалено.');
    }

    /** Швидка зміна статусу публікації (опублікувати / в архів / в чернетки). */
    public function updateStatus(Request $request, Item $item): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Item::STATUSES))],
        ]);

        $item->update($data);

        return back()->with('success', "Статус курсу змінено на «{$item->statusLabel()}».");
    }
}
