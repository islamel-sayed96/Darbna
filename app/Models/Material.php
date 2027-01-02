<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable([
    'instructor_id', 'category_id', 'course_id', 'title', 'slug', 'description',
    'html_path', 'thumbnail_path', 'price', 'currency', 'is_published', 'published_at',
])]
class Material extends Model
{
    /**
     * A logged-in student who doesn't have access yet gets one free,
     * one-time preview window of this length before the material locks
     * back up — see previewFor()/startPreviewFor().
     */
    public const PREVIEW_MINUTES = 10;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function pages(): HasMany
    {
        return $this->hasMany(MaterialPage::class)->orderBy('position');
    }

    public function cycleLinks(): HasMany
    {
        return $this->hasMany(CycleMaterial::class);
    }

    public function accesses(): MorphMany
    {
        return $this->morphMany(ContentAccess::class, 'accessible');
    }

    public function previews(): HasMany
    {
        return $this->hasMany(MaterialPreview::class);
    }

    /**
     * Starts this user's one-time preview window if they haven't already
     * used it, otherwise returns their existing (possibly expired) one.
     */
    public function startPreviewFor(User $user): MaterialPreview
    {
        return $this->previews()->firstOrCreate(
            ['user_id' => $user->id],
            ['started_at' => now()],
        );
    }

    /**
     * Whether $user is still inside their preview window. Doesn't create
     * a preview — use startPreviewFor() for that, from the page that's
     * meant to kick the window off.
     */
    public function previewActiveFor(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        $preview = $this->previews()->where('user_id', $user->id)->first();

        return $preview && $preview->started_at->addMinutes(self::PREVIEW_MINUTES)->isFuture();
    }

    /**
     * Published materials are visible to anyone; unpublished ones are
     * previewable by the admin or the instructor who owns them, so they
     * can check how it looks before flipping it live.
     */
    public function isVisibleTo(?User $user): bool
    {
        if ($this->is_published) {
            return true;
        }

        return $user && ($user->hasRole('admin') || $user->id === $this->instructor_id);
    }
}
