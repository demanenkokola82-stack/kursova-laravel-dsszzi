<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Валідація створення нового курсу.
 */
class StoreItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'capacity' => ['required', 'integer', 'min:1', 'max:10000'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:2048'],
            'status' => ['required', Rule::in(array_keys(Item::STATUSES))],
        ];
    }

    public function attributes(): array
    {
        return self::fieldNames();
    }

    public function messages(): array
    {
        return self::customMessages();
    }

    public static function fieldNames(): array
    {
        return [
            'title' => 'назва курсу',
            'description' => 'опис',
            'category_id' => 'категорія',
            'starts_at' => 'дата початку',
            'ends_at' => 'дата завершення',
            'capacity' => 'кількість місць',
            'image' => 'зображення',
            'status' => 'статус',
        ];
    }

    public static function customMessages(): array
    {
        return [
            'starts_at.after' => 'Дата початку нового курсу повинна бути в майбутньому.',
            'ends_at.after' => 'Дата завершення повинна бути пізніше дати початку.',
            'image.mimes' => 'Зображення повинно бути у форматі JPEG, PNG або WebP.',
            'image.mimetypes' => 'Зображення повинно бути у форматі JPEG, PNG або WebP.',
            'image.max' => 'Розмір зображення не повинен перевищувати 2 МБ.',
        ];
    }
}
