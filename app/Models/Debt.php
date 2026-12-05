<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Enums\DebtType;
use App\Enums\goalStatus_finansial;

class Debt extends Model
{
    use SoftDeletes;

    protected $table = 'table_debt';

    protected $fillable = [
        'user_id',
        'nama',
        'type',
        'total_amount',
        'sisa_amount',
        'tanggal',
        'jatuh_tempo',
        'status',
        'akun_id',
        'catatan',
    ];

    protected $casts = [
        'type' => DebtType::class,
        'status' => goalStatus_finansial::class,
        'total_amount' => 'decimal:2',
        'sisa_amount' => 'decimal:2',
        'tanggal' => 'date',
        'jatuh_tempo' => 'date',
    ];

    public function akun(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'akun_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
