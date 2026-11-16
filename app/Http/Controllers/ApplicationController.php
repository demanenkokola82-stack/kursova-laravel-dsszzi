<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Подання та скасування заявок на навчання.
 */
class ApplicationController extends Controller
{
    /**
     * Подання заявки. Усі перевірки та запис виконуються в одній транзакції
     * з блокуванням рядка курсу (SELECT ... FOR UPDATE), тому паралельні
     * запити обробляються послідовно і не можуть перевищити місткість.
     */
    public function store(Request $request, Item $item): RedirectResponse
    {
        $user = $request->user();

        $error = DB::transaction(function () use ($item, $user) {
            /** @var Item $locked */
            $locked = Item::whereKey($item->id)->lockForUpdate()->firstOrFail();

            if (! $locked->isPublished()) {
                return 'Запис на цей курс недоступний: курс не опубліковано або перенесено до архіву.';
            }
            if ($locked->hasStarted()) {
                return 'Запис закрито: навчання за курсом уже розпочалося.';
            }

            $existing = Application::where('user_id', $user->id)
                ->where('item_id', $locked->id)
                ->lockForUpdate()
                ->first();

            if ($existing?->isActive()) {
                return 'Ви вже маєте активну заявку на цей курс.';
            }

            $active = $locked->activeApplications()->count();
            if ($active >= $locked->capacity) {
                return 'На жаль, вільних місць на курсі немає.';
            }

            if ($existing) {
                // Повторне подання після скасування — активуємо наявну заявку.
                $existing->update(['status' => Application::STATUS_ACTIVE]);
            } else {
                Application::create([
                    'user_id' => $user->id,
                    'item_id' => $locked->id,
                    'status' => Application::STATUS_ACTIVE,
                ]);
            }

            return null;
        });

        return $error
            ? back()->with('error', $error)
            : back()->with('success', 'Заявку на навчання успішно подано.');
    }

    /** Скасування власної активної заявки. Чужу заявку скасувати неможливо (403). */
    public function destroy(Request $request, Application $application): RedirectResponse
    {
        abort_unless($application->user_id === $request->user()->id, 403);

        if (! $application->isActive()) {
            return back()->with('error', 'Заявку вже скасовано.');
        }

        $application->update(['status' => Application::STATUS_CANCELLED]);

        return back()->with('success', 'Заявку скасовано. Місце на курсі звільнено.');
    }
}
