<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Recipe extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'title', 'description', 'ingredients', 'steps',
        'prep_time_minutes', 'servings', 'image_path', 'video_url', 'halal_declared', 'status',
    ];

    protected $casts = [
        'halal_declared' => 'boolean',
    ];

    // ---------- relationships ----------
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function favouritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favourites');
    }

    // ---------- scopes ----------
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    // ---------- accessors / helpers ----------
    public function getImageUrlAttribute(): string
    {
        if (! $this->image_path) {
            return asset('images/placeholder.svg');
        }

        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }

        return asset('storage/' . $this->image_path);
    }

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        if (! $this->video_url) {
            return null;
        }

        $pattern = '~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~';

        if (preg_match($pattern, $this->video_url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }

        return null;
    }

    public function ingredientList(): array
    {
        return preg_split('/\r\n|\r|\n/', (string) $this->ingredients, -1, PREG_SPLIT_NO_EMPTY);
    }

    public function stepList(): array
    {
        return preg_split('/\r\n|\r|\n/', (string) $this->steps, -1, PREG_SPLIT_NO_EMPTY);
    }

    public function deleteImageFile(): void
    {
        if ($this->image_path && ! str_starts_with($this->image_path, 'http')) {
            Storage::disk('public')->delete($this->image_path);
        }
    }
}
