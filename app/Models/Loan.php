<?php

namespace App\Models;

use Database\Factories\LoanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'loan_code',
    'item_id',
    'user_id',
    'borrower_name',
    'borrow_date',
<<<<<<< HEAD
    'borrow_time',
    'return_date',
    'return_time',
=======
    'return_date',
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    'returned_at',
    'purpose',
    'notes',
    'responsibility',
    'status',
    'approved_by',
])]
class Loan extends Model
{
    /** @use HasFactory<LoanFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'borrow_date' => 'date',
            'return_date' => 'date',
            'returned_at' => 'datetime',
            'responsibility' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Item, $this>
     */
    public function item(): BelongsTo
    {
<<<<<<< HEAD
        return $this->belongsTo(Item::class)->withTrashed();
=======
        return $this->belongsTo(Item::class);
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    #[Scope]
    protected function search(Builder $query, string $term): void
    {
        $query->where(function (Builder $query) use ($term) {
            $query->where('loan_code', 'like', "%{$term}%")
                ->orWhere('borrower_name', 'like', "%{$term}%")
                ->orWhere('purpose', 'like', "%{$term}%");
        });
    }

    #[Scope]
    protected function status(Builder $query, string $status): void
    {
        $query->where('status', $status);
    }

    #[Scope]
    protected function orderByNewest(Builder $query): void
    {
        $query->orderByDesc('created_at');
    }

    #[Scope]
    protected function orderByBorrowDate(Builder $query): void
    {
        $query->orderBy('borrow_date');
    }
}
