{{-- Спільна форма створення / редагування курсу --}}
@csrf
<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="label">Назва курсу *</label>
        <input id="title" name="title" maxlength="150" value="{{ old('title', $item->title) }}" data-counter="#title-counter"
               class="input @error('title') input-error @enderror">
        <div class="flex justify-between">
            @error('title') <p class="field-error">{{ $message }}</p> @else <span></span> @enderror
            <span id="title-counter" class="mt-1 text-xs text-slate-400"></span>
        </div>
    </div>

    <div>
        <label for="category_id" class="label">Категорія *</label>
        <select id="category_id" name="category_id" class="input @error('category_id') input-error @enderror">
            <option value="">— оберіть —</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $item->category_id) === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="status" class="label">Статус публікації *</label>
        <select id="status" name="status" class="input @error('status') input-error @enderror">
            @foreach (\App\Models\Item::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $item->status) === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="starts_at" class="label">Дата і час початку *</label>
        <input type="datetime-local" id="starts_at" name="starts_at"
               value="{{ old('starts_at', $item->starts_at?->format('Y-m-d\TH:i')) }}"
               class="input @error('starts_at') input-error @enderror">
        @error('starts_at') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="ends_at" class="label">Дата і час завершення *</label>
        <input type="datetime-local" id="ends_at" name="ends_at"
               value="{{ old('ends_at', $item->ends_at?->format('Y-m-d\TH:i')) }}"
               class="input @error('ends_at') input-error @enderror">
        @error('ends_at') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="capacity" class="label">Кількість місць *</label>
        <input type="number" id="capacity" name="capacity" min="{{ max(1, $activeCount ?? 0) }}" max="10000"
               value="{{ old('capacity', $item->capacity) }}" class="input @error('capacity') input-error @enderror">
        @isset($activeCount)
            <p class="mt-1 text-xs text-slate-500">Активних заявок: {{ $activeCount }} — менше значення встановити неможливо.</p>
        @endisset
        @error('capacity') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="image" class="label">Зображення (JPEG, PNG, WebP, до 2 МБ)</label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-image-input
               class="input file:mr-3 file:rounded-md file:border-0 file:bg-navy-50 file:px-3 file:py-1 file:text-navy-700 @error('image') input-error @enderror">
        <p data-image-hint class="mt-1 text-xs text-slate-500">{{ $item->image_path ? 'Нове зображення замінить поточне.' : '' }}</p>
        @error('image') <p class="field-error">{{ $message }}</p> @enderror
        <img data-image-preview @if ($item->image_path) src="{{ $item->imageUrl() }}" @endif alt="Попередній перегляд"
             class="mt-2 aspect-video w-full max-w-xs rounded-lg object-cover {{ $item->image_path ? '' : 'hidden' }}">
    </div>

    <div class="md:col-span-2">
        <label for="description" class="label">Опис *</label>
        <textarea id="description" name="description" rows="8" maxlength="5000" data-counter="#desc-counter"
                  class="input @error('description') input-error @enderror">{{ old('description', $item->description) }}</textarea>
        <div class="flex justify-between">
            @error('description') <p class="field-error">{{ $message }}</p> @else <span></span> @enderror
            <span id="desc-counter" class="mt-1 text-xs text-slate-400"></span>
        </div>
    </div>
</div>
