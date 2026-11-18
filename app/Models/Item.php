<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * Курс (навчальний потік) підвищення кваліфікації.
 *
 * @property int $active_applications_count  обчислюється через withCount()
 */
class Item extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_ARCHIVED = 'archived';

    public const STATUSES = [
        self::STATUS_DRAFT => 'Чернетка',
        self::STATUS_PUBLISHED => 'Опубліковано',
        self::STATUS_ARCHIVED => 'Архів',
    ];

    protected $fillable = [
        'category_id', 'title', 'description', 'starts_at',
        'ends_at', 'capacity', 'image_path', 'status',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'capacity' => 'integer',
        ];
    }

    /* ---------------- Зв'язки ---------------- */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function activeApplications(): HasMany
    {
        return $this->applications()->where('status', Application::STATUS_ACTIVE);
    }

    /* ---------------- Області запитів (scopes) ---------------- */

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    /** Актуальні курси: опубліковані з майбутньою датою початку. */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->published()->where('starts_at', '>', now());
    }

    public function scopeWithActiveCount(Builder $query): Builder
    {
        return $query->withCount(['applications as active_applications_count' => function (Builder $q) {
            $q->where('status', Application::STATUS_ACTIVE);
        }]);
    }

    /* ---------------- Обчислювані значення ---------------- */

    public function activeCount(): int
    {
        return $this->active_applications_count
            ?? $this->activeApplications()->count();
    }

    public function availableSeats(): int
    {
        return max(0, $this->capacity - $this->activeCount());
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function hasStarted(): bool
    {
        return $this->starts_at->isPast();
    }

    /** Чи відкрито запис на курс (без урахування конкретного користувача). */
    public function isOpenForApplications(): bool
    {
        return $this->isPublished() && ! $this->hasStarted() && $this->availableSeats() > 0;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /**
     * URL зображення відносно поточної адреси сайту (працює і через Herd,
     * і через php artisan serve на будь-якому порту).
     */
    public function imageUrl(): ?string
    {
        return $this->image_path ? asset('storage/'.$this->image_path) : null;
    }
}
