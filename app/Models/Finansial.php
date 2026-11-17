<?php

namespace App\Models;

use App\Enums\Enums\Status;
use App\Enums\Enums\TransaksiType;
use App\Enums\SharedEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Finansial extends Model
{
    use SoftDeletes;

    protected $table = 'finansials';

    protected $fillable = [
        'reference_number',
        'trip_id',
        'transaksi_date',
        'transaksi_type',
        'user_id',
        'category_id',
        'goal_id',
        'periode',
        'debt_id',
        'status',
        'type',
        'mekanisme_pembayaran',
        'total_cost',
        'catatan',
    ];

    protected $casts = [
        'transaksi_type' => TransaksiType::class,
        'periode' => SharedEnum::class,
        'status' => Status::class,
        'total_cost' => 'decimal:2',
        'transaksi_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $finansial) {
            $finansial->reference_number ??= static::generateReferenceNumber();
            $finansial->transaksi_date ??= now();
            $finansial->periode ??= 'daily';
            $finansial->status ??= 'Done';
            $finansial->type ??= $finansial->transaksi_type?->value ?? 'expense';
            $finansial->mekanisme_pembayaran ??= 'Tunai';
        });
    }

    public static function generateReferenceNumber(): string
    {
        do {
            $reference = 'TRX-' . now()->format('Ymd') . '-' . Str::upper(Str::random(5));
        } while (static::withTrashed()->where('reference_number', $reference)->exists());

        return $reference;
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function goal(): BelongsTo
    {
        return $this->belongsTo(Goal::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function debt(): BelongsTo
    {
        return $this->belongsTo(Debt::class);
    }

    public static function view(array $filter, int $userId)
    {
        return static::filtered($filter, $userId)
            ->with('category')
            ->latest('transaksi_date')
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    public static function summary(array $filter, int $userId): array
    {
        $row = static::filtered($filter, $userId)
            ->where('status', 'Done')
            ->selectRaw("COALESCE(SUM(CASE WHEN transaksi_type = 'income' THEN total_cost END), 0) as income")
            ->selectRaw("COALESCE(SUM(CASE WHEN transaksi_type = 'expense' THEN total_cost END), 0) as expense")
            ->first();

        $income = (float) $row->income;
        $expense = (float) $row->expense;

        return [
            'income' => $income,
            'expense' => $expense,
            'balance' => $income - $expense,
        ];
    }

    public static function add(array $array, int $userId)
    {
        return DB::transaction(function () use ($array, $userId) {
            $finansial = self::create(array_merge($array, ['user_id' => $userId]));
            $finansial->applySaldo(1);

            return $finansial;
        });
    }

    public static function edit(array $array, string $id, int $userId)
    {
        return DB::transaction(function () use ($array, $id, $userId) {
            $finansial = self::where('user_id', $userId)->findOrFail($id);
            $finansial->applySaldo(-1);
            $finansial->update($array);
            $finansial->applySaldo(1);

            return $finansial;
        });
    }

    public static function remove(string $id, int $userId)
    {
        DB::transaction(function () use ($id, $userId) {
            $finansial = self::where('user_id', $userId)->findOrFail($id);
            $finansial->applySaldo(-1);
            $finansial->delete();
        });
    }

    public static function formData(): array
    {
        return [
            'categories' => Category::orderBy('nama')->get(),
        ];
    }

    private static function filtered(array $filter, int $userId)
    {
        $query = static::query()->where('user_id', $userId);

        if (! empty($filter['transaksi_type'])) {
            $query->where('transaksi_type', $filter['transaksi_type']);
        }

        if (! empty($filter['bulan'])) {
            $query->whereMonth('transaksi_date', $filter['bulan'])
                ->whereYear('transaksi_date', ! empty($filter['tahun']) ? $filter['tahun'] : now()->year);
        } elseif (! empty($filter['tahun'])) {
            $query->whereYear('transaksi_date', $filter['tahun']);
        }

        return $query;
    }

    private function applySaldo(int $sign): void
    {
        if ($this->status !== Status::Done || ! $this->user_id) {
            return;
        }

        $user = User::find($this->user_id);

        if (! $user) {
            return;
        }

        $amount = $this->total_cost * $sign;

        switch ($this->transaksi_type?->value) {
            case 'income':
                $user->increment('saldo', $amount);
                break;
            case 'expense':
                $user->decrement('saldo', $amount);
                break;
        }
    }
}
