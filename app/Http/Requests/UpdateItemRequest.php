<?php

namespace App\Http\Requests;

use App\Models\Item;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

/**
 * Валідація редагування курсу.
 *  - незмінену дату початку минулого курсу дозволено зберегти;
 *  - змінену дату початку — лише на майбутню;
 *  - місткість не може бути меншою за кількість активних заявок.
 */
class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        /** @var Item $item */
        $item = $this->route('item');
        $activeCount = $item->activeApplications()->count();

        return [
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'starts_at' => [
                'required', 'date',
                function (string $attribute, mixed $value, Closure $fail) use ($item) {
                    try {
                        $new = Carbon::parse($value);
                    } catch (\Throwable) {
                        return; // формат перевіряє правило date
                    }
                    $unchanged = $new->format('Y-m-d H:i') === $item->starts_at->format('Y-m-d H:i');
                    if (! $unchanged && $new->isPast()) {
                        $fail('Нова дата початку повинна бути в майбутньому.');
                    }
                },
            ],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'capacity' => ['required', 'integer', 'min:'.max(1, $activeCount), 'max:10000'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:2048'],
            'status' => ['required', Rule::in(array_keys(Item::STATUSES))],
        ];
    }

    public function attributes(): array
    {
        return StoreItemRequest::fieldNames();
    }

    public function messages(): array
    {
        $active = $this->route('item')->activeApplications()->count();

        return StoreItemRequest::customMessages() + [
            'capacity.min' => $active > 0
                ? "Кількість місць не може бути меншою за кількість активних заявок ({$active})."
                : 'Кількість місць повинна бути не менше 1.',
        ];
    }
}
