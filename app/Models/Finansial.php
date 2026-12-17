<?php

namespace App\Models;

use App\Enums\Enums\Status;
use App\Enums\Enums\TransaksiType;
use App\Enums\SharedEnum;
use App\Models\Concerns\FiltersPeriode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Finansial extends Model
{
    use FiltersPeriode, SoftDeletes;

    protected $table = 'finansials';

    protected $fillable = [
        'reference_number',
        'trip_id',
        'transaksi_date',
        'transaksi_type',
        'user_id',
        'category_id',
        'periode',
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
            ->simplePaginate(5);
    }

    public static function exportRows(array $filter, int $userId)
    {
        return static::filtered($filter, $userId)
            ->with('category:id,nama', 'trip:id,lokasi')
            ->orderBy('transaksi_date')
            ->orderBy('id')
            ->get();
    }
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
            $data = static::normalizeTripStatus($array);
            $finansial = self::create(array_merge($data, ['user_id' => $userId]));
            $finansial->applySaldo(1);

            return $finansial;
        });
    }

    public static function edit(array $array, string $id, int $userId)
    {
        return DB::transaction(function () use ($array, $id, $userId) {
            $finansial = self::where('user_id', $userId)->findOrFail($id);
            $finansial->applySaldo(-1);
            $finansial->update(static::normalizeTripStatus($array));
            $finansial->applySaldo(1);

            return $finansial;
        });
    }

    private static function normalizeTripStatus(array $array): array
    {
        if (($array['transaksi_type'] ?? null) === TransaksiType::INCOME->value) {
            $array['trip_id'] = null;
        }

        if (($array['transaksi_type'] ?? null) === TransaksiType::EXPENSE->value && ! empty($array['trip_id'])) {
            $array['status'] = Status::Done->value;
        }

        return $array;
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

    public static function statusBisaDiinput(): array
    {
        return [Status::Done->value, Status::masihDijalankan->value];
    }

    public static function saveBreakdown(self $finansial, array $nominal): void
    {
        DB::transaction(function () use ($finansial, $nominal) {
            $allowedActivityIds = $finansial->trip_id
                ? Activity::where('trip_id', $finansial->trip_id)
                ->whereIn('status', static::statusBisaDiinput())
                ->pluck('id')
                ->all()
                : [];

            $validNominals = [];
            $total = 0.0;

            foreach ($nominal as $activityId => $value) {
                $activityId = (int) $activityId;
                $amount = (float) $value;

                if ($amount <= 0 || ! in_array($activityId, $allowedActivityIds, true)) {
                    continue;
                }

                $validNominals[$activityId] = $amount;
                $total += $amount;
            }

            $selisih = $total - (float) $finansial->total_cost;

            $finansial->activityCosts()->delete();

            foreach ($validNominals as $activityId => $amount) {
                $finansial->activityCosts()->create([
                    'activity_id' => $activityId,
                    'nominal' => $amount,
                ]);
            }

            $finansial->update(['total_cost' => $total]);
            $finansial->applySaldoDelta($selisih);
        });
    }

    public static function syncAfterActivityStatusChange(int $tripId): void
    {
        DB::transaction(function () use ($tripId) {
            $nonAllowedIds = Activity::where('trip_id', $tripId)
                ->whereNotIn('status', static::statusBisaDiinput())
                ->pluck('id');

            if ($nonAllowedIds->isEmpty()) {
                return;
            }

            $affectedFinansialIds = ActivityCost::whereIn('activity_id', $nonAllowedIds)
                ->pluck('finansial_id')
                ->unique();

            if ($affectedFinansialIds->isEmpty()) {
                return;
            }

            ActivityCost::whereIn('activity_id', $nonAllowedIds)->delete();

            $finansials = self::whereIn('id', $affectedFinansialIds)->lockForUpdate()->get();

            foreach ($finansials as $finansial) {
                $total = (float) $finansial->activityCosts()->sum('nominal');
                $selisih = $total - (float) $finansial->total_cost;

                $finansial->update(['total_cost' => $total]);
                $finansial->applySaldoDelta($selisih);
            }
        });
    }

    public static function formData(int $userId, ?int $exceptFinansialId = null): array
    {
        $tripCategoryIds = Trip::where('user_id', $userId)->pluck('category_id');

        return [
            'categories' => Category::select('id', 'nama')->tipe('finansial')->orderBy('nama')->get(),
            'tripCategories' => Category::select('id', 'nama')
                ->whereIn('id', $tripCategoryIds)
                ->orderBy('nama')
                ->get(),
            'trips' => Trip::availableForFinansial($userId, $exceptFinansialId),
            'transaksiTypes' => [TransaksiType::INCOME, TransaksiType::EXPENSE],
            'statuss' => Status::transaksi(),
        ];
    }

    public static function filtered(array $filter, int $userId)
    {
        return static::query()
            ->where('user_id', $userId)
            ->when(! empty($filter['transaksi_type']), fn($q) => $q->where('transaksi_type', $filter['transaksi_type']))
            ->when(! empty($filter['trip_id']), fn($q) => $q->where('trip_id', $filter['trip_id']))
            ->filterPeriode($filter, 'transaksi_date');
    }

    private function applySaldoDelta(float $delta): void
    {
        if ($delta == 0.0 || $this->status !== Status::Done || ! $this->user_id) {
            return;
        }

        $user = User::whereKey($this->user_id)->lockForUpdate()->first();

        if (! $user) {
            return;
        }

        $tipe = $this->transaksi_type?->value;

        if ($tipe === TransaksiType::EXPENSE->value && $delta > 0 && (float) $user->saldo < $delta) {
            throw ValidationException::withMessages(['total_cost' => 'Saldo tidak mencukupi']);
        }

        switch ($tipe) {
            case 'income':
                $user->increment('saldo', $delta);
                break;
            case 'expense':
                $user->decrement('saldo', $delta);
                break;
        }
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
