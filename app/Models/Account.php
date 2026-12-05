<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Enums\AccountType_financial;

class Account extends Model
{
    use SoftDeletes;

    protected $table = 'table_account';

    protected $fillable = [
        'user_id',
        'nama',
        'type',
        'saldo_awal',
        'saldo',
        'limit_kredit',
        'is_active',
        'catatan',
    ];

    protected $casts = [
        'type' => AccountType_financial::class,
        'saldo_awal' => 'decimal:2',
        'saldo' => 'decimal:2',
        'limit_kredit' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
