<?php

namespace App\Models;

use App\Enums\Enums\Status;
use App\Models\Concerns\FiltersPeriode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    use FiltersPeriode;

    protected $table = 'table_activities';

    protected $fillable = [
        'trip_id',
        'tanggal',
        'waktu',
        'nama_aktivitas',
        'prioritas',
        'status',
        'catatan',
    ];

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function activityCosts(): HasMany
    {
        return $this->hasMany(ActivityCost::class, 'activity_id');
    }

    public static function biayaSum(): array
    {
        return [
            'activityCosts as biaya' => fn ($q) => $q
                ->whereHas('activity', fn ($a) => $a->whereIn('status', Finansial::statusBisaDiinput()))
                ->whereHas('finansial', fn ($f) => $f->where('status', Status::Done->value)),
        ];
    }

    public static function detailView(string $tripId, int $userId): Trip
    {
        return Trip::where('user_id', $userId)->findOrFail($tripId);
    }

    public static function add(array $data): void
    {
        foreach ($data['nama_aktivitas'] as $i => $nama) {
            if ($nama === null || trim($nama) === '') {
                continue;
            }

            $attributes = [
                'trip_id' => $data['trip_id'],
                'tanggal' => $data['tanggal'][$i],
                'waktu' => $data['waktu'][$i],
                'nama_aktivitas' => $nama,
                'prioritas' => $data['prioritas'][$i],
                'status' => $data['status'][$i],
                'catatan' => $data['catatan'][$i] ?? null,
            ];

            $id = $data['id'][$i] ?? null;

            if ($id) {
                self::where('id', $id)
                    ->where('trip_id', $data['trip_id'])
                    ->update($attributes + ['updated_at' => now()]);
            } else {
                self::create($attributes);
            }
        }

        Trip::find($data['trip_id'])?->syncStatus();
        Finansial::syncAfterActivityStatusChange((int) $data['trip_id']);
    }

    public function scopeLaporan(Builder $query, array $filter, int $userId): Builder
    {
        return $query
            ->whereHas('trip', fn ($q) => $q->where('user_id', $userId))
            ->when(! empty($filter['trip_id']), fn ($q) => $q->where($q->qualifyColumn('trip_id'), $filter['trip_id']))
            ->filterPeriode($filter, 'tanggal');
    }

    public static function laporan(array $filter, int $userId)
    {
        return static::laporanQuery($filter, $userId)
            ->paginate(15)
            ->withQueryString();
    }

    public static function rekapLaporan(array $filter, int $userId): array
    {
        $base = static::query()->laporan($filter, $userId);

        $biaya = (float) (clone $base)
            ->whereIn('table_activities.status', Finansial::statusBisaDiinput())
            ->join('activity_costs', 'activity_costs.activity_id', '=', 'table_activities.id')
            ->join('finansials', 'finansials.id', '=', 'activity_costs.finansial_id')
            ->where('finansials.status', Status::Done->value)
            ->sum('activity_costs.nominal');

        return [
            'jumlah' => (clone $base)->count(),
            'biaya' => $biaya,
        ];
    }

    public static function exportRows(array $filter, int $userId)
    {
        return static::laporanQuery($filter, $userId)->get();
    }

    private static function laporanQuery(array $filter, int $userId): Builder
    {
        return static::query()
            ->laporan($filter, $userId)
            ->with('trip:id,lokasi')
            ->withSum(static::biayaSum(), 'nominal')
            ->orderBy('tanggal')
            ->orderBy('waktu');
    }
}
