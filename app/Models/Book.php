<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'author', 'isbn', 'genre', 'publication_year', 'price', 'copies', 'cover_path'];

    protected function casts(): array
    {
        return [
            'publication_year' => 'integer',
            'copies' => 'integer',
            'price' => 'decimal:2',
        ];
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    /** Disponível = há ao menos um exemplar. */
    public function isAvailable(): bool
    {
        return $this->copies > 0;
    }

    /** Busca por título, autor, ISBN ou gênero (condições agrupadas). */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if ($term === null || $term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
                ->orWhere('author', 'like', "%{$term}%")
                ->orWhere('isbn', 'like', "%{$term}%")
                ->orWhere('genre', 'like', "%{$term}%");
        });
    }

    /** Cor Bootstrap por gênero; gênero novo cai em "secondary". */
    public const GENRE_COLORS = [
        'ficcao' => 'primary',
        'infantil' => 'success',
        'literatura' => 'purple',
        'fantasia' => 'warning',
        'tecnologia' => 'info',
        'romance' => 'danger',
        'conto' => 'teal',
        'ensaio' => 'dark',
    ];

    public function genreColor(): string
    {
        return self::GENRE_COLORS[Str::slug($this->genre, '')] ?? 'secondary';
    }

    public function coverUrl(): ?string
    {
        // asset() usa o host da requisição (funciona em localhost:8000 sem depender do APP_URL)
        return $this->cover_path ? asset('storage/'.$this->cover_path) : null;
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('copies', '>', 0);
    }

    public function scopeUnavailable(Builder $query): Builder
    {
        return $query->where('copies', '<=', 0);
    }

    public function scopeGenre(Builder $query, ?string $genre): Builder
    {
        return ($genre === null || $genre === '') ? $query : $query->where('genre', $genre);
    }
}