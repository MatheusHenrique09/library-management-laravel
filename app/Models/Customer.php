<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone', 'cpf'];

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if ($term === null || $term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%");
        });
    }

    /** CPF mascarado (***.456.789-**) para não expor o documento inteiro na tela. */
    public function maskedCpf(): ?string
    {
        if (! $this->cpf || strlen($this->cpf) !== 11) {
            return null;
        }

        return '***.'.substr($this->cpf, 3, 3).'.'.substr($this->cpf, 6, 3).'-**';
    }
}
