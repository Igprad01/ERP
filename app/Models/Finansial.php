<?php

namespace App\Models;

use App\Enums\Enums\Status;
use App\Enums\Enums\TransaksiType;
use App\Enums\SharedEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

use function PHPUnit\Framework\throwException;

// selebihnya besok di fix kan untuk proses bisnis nya bagaimana ya biar cepet selesai dalam minggu ini dan go live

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

    public function activityCosts(): HasMany
    {
        return $this->hasMany(ActivityCost::class, 'finansial_id');
    }

    public static function view(array $filter, int $userId)
    {
        return static::filtered($filter, $userId)
            ->with('category:id,nama', 'trip:id,lokasi,tanggal_mulai')
            ->latest('transaksi_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();
    }

    public static function expenseByCategory(int $bulan, int $tahun, int $userId, int $limit = 5)
    {
        return static::query()
            ->where('user_id', $userId)
            ->where('transaksi_type', TransaksiType::EXPENSE->value)
            ->where('status', Status::Done->value)
            ->whereMonth('transaksi_date', $bulan)
            ->whereYear('transaksi_date', $tahun)
            ->selectRaw('category_id, SUM(total_cost) as total')
            ->groupBy('category_id')
            ->orderByDesc('total')
            ->limit($limit)
            ->with('category:id,nama')
            ->get();
    }

    public static function terakhir(int $userId)
    {
        return static::query()
            ->where('user_id', $userId)
            ->with('category:id,nama', 'trip:id,lokasi')
            ->latest('transaksi_date')
            ->latest('id')
            ->paginate(5)
            ->withQueryString();
    }
    // besok mengerjakan ini.
    public static function saldo(float $awalsaldo, int $userId)
    {

        return DB::transaction(function () use ($awalsaldo, $userId) {
            $user = User::whereKey($userId)->lockForUpdate()->first();
            $isedit = $user->saldo_awal !== null;
            $balance = (float) static::summary([], $userId)['balance'];
            $saldo = $awalsaldo + $balance;

            if ($saldo < 0) {
                throw ValidationException::withMessages(
                    ['saldo_awal' => 'Saldo tidak mencukupi'],
                );
            }

            $user->update([
                'saldo_awal' => $awalsaldo,
                'saldo' => $saldo,
            ]);

            return $isedit;
        });
    }
    public static function summary(array $filter, int $userId): array
    {

        $base = static::filtered($filter, $userId)->where('status', Status::Done->value);
        $income = (string) (clone $base)->where('transaksi_type', TransaksiType::INCOME->value)->sum('total_cost');
        $expense = (string) (clone $base)->where('transaksi_type', TransaksiType::EXPENSE->value)->sum('total_cost');

        return [
            'income' => $income,
            'expense' => $expense,
            'balance' => $income - $expense,
        ];
    }

    public static function add(array $array, int $userId)
    {
        return DB::transaction(function () use ($array, $userId): self {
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
            $finansial->activityCosts()->delete();
            $finansial->delete();
        });
    }

    public static function saveBreakdown(self $finansial, array $nominal): void
    {
        DB::transaction(function () use ($finansial, $nominal) {
            $finansial->applySaldo(-1);
            $finansial->activityCosts()->delete();

            $total = 0;

            foreach ($nominal as $activityId => $value) {
                $value = (float) $value;

                if ($value <= 0) {
                    continue;
                }

                $finansial->activityCosts()->create([
                    'activity_id' => $activityId,
                    'nominal' => $value,
                ]);

                $total += $value;
            }

            $finansial->update(['total_cost' => $total]);
            $finansial->applySaldo(1);
        });
    }

    public static function formData(int $userId): array
    {
        return [
            'categories' => Category::select('id', 'nama')->tipe('finansial')->orderBy('nama')->get(),
            'trips' => self::tripOptions($userId),
            'transaksiTypes' => [TransaksiType::INCOME, TransaksiType::EXPENSE],
            'statuss' => Status::status(),

        ];
    }

    public static function tripOptions(int $userId)
    {
        return Trip::where('user_id', $userId)
            ->latest('tanggal_mulai')
            ->get(['id', 'lokasi', 'tanggal_mulai', 'estimasi_anggaran']);
    }

    private static function filtered(array $filter, int $userId)
    {
        $query = static::query()->where('user_id', $userId);

        if (! empty($filter['transaksi_type'])) {
            $query->where('transaksi_type', $filter['transaksi_type']);
        }
        if (! empty($filter['trip_id'])) {
            $query->where('trip_id', $filter['trip_id']);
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

        $user = User::whereKey($this->user_id)->lockForUpdate()->first();

        if (! $user) {
            return;
        }

        $tipe = $this->transaksi_type?->value;

        $amount = (float) $this->total_cost * $sign;
        $saldo = (float) $user->saldo;

        if ($tipe === TransaksiType::EXPENSE->value && $sign > 0 && $saldo < $amount) {
            throw ValidationException::withMessages(['total_cost' => 'Saldo tidak mencukupi']);
        }

        switch ($tipe) {
            case 'income':
                $user->increment('saldo', $amount);
                break;
            case 'expense':
                $user->decrement('saldo', $amount);
                break;
        }
    }
}
