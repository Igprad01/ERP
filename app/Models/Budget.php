<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Enums\SharedEnum;

class Budget extends Model
{
    use SoftDeletes;

    protected $table = 'table_budget';

    protected $fillable = [
        'user_id',
        'category_id',
        'account_id',
        'periode',
        'amount',
        'tanggal_mulai',
        'tanggal_akhir',
        'is_active',
    ];

    protected $casts = [
        'periode' => SharedEnum::class,
        'amount' => 'decimal:2',
        'tanggal_mulai' => 'date',
        'tanggal_akhir' => 'date',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(category::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function terpakai(): float
    {
        if (! $this->category_id) {
            return 0;
        }

        return (float) Finansial::query()
            ->where('user_id', $this->user_id)
            ->where('category_id', $this->category_id)
            ->where('transaksi_type', 'expense')
            ->where('status', 'Done')
            ->whereDate('transaksi_date', '>=', $this->tanggal_mulai)
            ->when($this->tanggal_akhir, fn ($query, $tanggalAkhir) => $query->whereDate('transaksi_date', '<=', $tanggalAkhir))
            ->sum('total_cost');
    }
}
