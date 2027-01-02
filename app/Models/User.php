<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'avatar'];

    protected $hidden = ['password', 'remember_token'];

    protected ?array $favouriteIdsCache = null;

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Many-to-many through the "favourites" table
    public function favouriteRecipes(): BelongsToMany
    {
        return $this->belongsToMany(Recipe::class, 'favourites')->withPivot('created_at');
    }

    // IDs of favourited recipes (cached for the request so recipe cards don't run extra queries)
    public function favouriteIds(): array
    {
        return $this->favouriteIdsCache ??= $this->favouriteRecipes()->pluck('recipes.id')->all();
    }

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar ? asset('storage/' . $this->avatar) : asset('images/avatar.svg');
    }
}
