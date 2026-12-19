<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    use HasFactory;

    public const DEFAULT_DAYS = 14;

    protected $fillable = ['book_id', 'customer_id', 'loaned_at', 'due_at', 'returned_at'];

    protected function casts(): array
    {
        return ['loaned_at' => 'date', 'due_at' => 'date', 'returned_at' => 'date'];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function isReturned(): bool
    {
        return $this->returned_at !== null;
    }

    public function isOverdue(): bool
    {
        return ! $this->isReturned() && $this->due_at->lt(today());
    }

    /** 'returned' | 'overdue' | 'open' */
    public function status(): string
    {
        return $this->isReturned() ? 'returned' : ($this->isOverdue() ? 'overdue' : 'open');
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->whereNull('returned_at');
    }

    public function scopeOverdue(Builder $q): Builder
    {
        return $q->whereNull('returned_at')->where('due_at', '<', today());
    }

    public function scopeStatus(Builder $q, ?string $status): Builder
    {
        return match ($status) {
            'open' => $q->active()->where('due_at', '>=', today()),
            'overdue' => $q->overdue(),
            'returned' => $q->whereNotNull('returned_at'),
            default => $q,
        };
    }
}
