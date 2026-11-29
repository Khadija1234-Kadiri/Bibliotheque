<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'author',
        'publisher',
        'isbn',
        'description',
        'category',
        'cover_path',
        'file_path',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
        ];
    }

    // Un livre appartient à un utilisateur
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // URL publique de la couverture
    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_path
            ? Storage::disk('public')->url($this->cover_path)
            : null;
    }

    // Recherche des livres
    public function scopeSearch(
        Builder $query,
        ?string $term
    ): Builder {
        $term = trim((string) $term);

        return $query->when($term !== '', function (Builder $q) use ($term) {
            $q->where(function (Builder $q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('author', 'like', "%{$term}%")
                  ->orWhere('isbn', 'like', "%{$term}%")
                  ->orWhere('category', 'like', "%{$term}%");
            });
        });
    }
}
