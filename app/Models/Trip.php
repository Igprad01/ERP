<?php

namespace App\Models;

use App\Enums\Enums\Status;
use App\Enums\Enums\TransaksiType;
use App\Models\Concerns\FiltersPeriode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    use FiltersPeriode;

    protected $table = 'table_trip';

    protected $fillable = [
        'user_id',
        'tanggal_mulai',
        'tanggal_akhir',
        'aktivitas',
        'lokasi',
        'category_id',
        'orang',
        'catatan',
        'status',
        'estimasi_anggaran',
    ];

    public $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_akhir' => 'date',
        'estimasi_anggaran' => 'decimal:2',
        'status' => Status::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class, 'trip_id')->orderBy('id');
    }

    public function finansials(): HasMany
    {
        return $this->hasMany(Finansial::class, 'trip_id');
    }

    public function label(): string
    {
        return '#' . $this->id . ' - ' . ($this->lokasi ?? '-');
    }

    public static function add(array $array, int $userId)
    {
        $array['user_id'] = $userId;

        $tanggal_mulai = $array['tanggal_mulai'] ?? now()->toDateString();
        $tanggal_akhir = $array['tanggal_akhir'];
        if ($tanggal_mulai > $tanggal_akhir) {
            return throw new \Exception('Tanggal mulai harus lebih kecil dari tanggal akhir');
        }

        return self::create($array);
    }

    public static function options(int $userId)
    {
        return self::where('user_id', $userId)
            ->latest('tanggal_mulai')
            ->get(['id', 'lokasi', 'tanggal_mulai', 'estimasi_anggaran']);
    }

    public static function view(int $userId)
    {
        return self::where('user_id', $userId)
            ->with('category')
            ->withSum(self::realisasiSum($userId), 'total_cost')
            ->oldest()
            ->paginate(10);
    }

    public static function terdekat(int $userId, int $limit = 3)
    {
        $upcoming = self::withRealisasi($userId)
            ->whereDate('tanggal_mulai', '>=', now()->toDateString())
            ->orderBy('tanggal_mulai')
            ->limit($limit)
            ->get();

        return $upcoming->isNotEmpty()
            ? $upcoming
            : self::withRealisasi($userId)->latest('tanggal_mulai')->limit($limit)->get();
    }

    public function EstimasiTrip(): ?float
    {
        return $this->estimasi_anggaran !== null ? (float) $this->estimasi_anggaran : null;
    }

    public function RealisasiTrip(): ?float
    {
        return (float) ($this->attributes['realisasi'] ?? 0);
    }

    public function SisaEstimasi(): ?float
    {
        $estimasi = $this->EstimasiTrip();

        return $estimasi !== null ? $estimasi - ($this->RealisasiTrip() ?? 0) : null;
    }

    public static function laporan(array $filter, int $userId)
    {
        return static::laporanQuery($filter, $userId)
            ->withCount('activities')
            ->orderBy('tanggal_mulai')
            ->paginate(10)
            ->withQueryString();
    }

    public static function rekapLaporan(array $filter, int $userId): array
    {
        $base = static::query()
            ->where('user_id', $userId)
            ->filterPeriode($filter, 'tanggal_mulai');

        $estimasi = (float) (clone $base)->sum('estimasi_anggaran');
        $realisasi = (float) Finansial::query()
            ->where('transaksi_type', TransaksiType::EXPENSE->value)
            ->where('status', Status::Done->value)
            ->whereHas('trip', fn ($q) => $q
                ->where('user_id', $userId)
                ->filterPeriode($filter, 'tanggal_mulai'))
            ->sum('total_cost');

        return [
            'trip' => (clone $base)->count(),
            'estimasi' => $estimasi,
            'realisasi' => $realisasi,
            'sisa' => $estimasi - $realisasi,
        ];
    }

    public static function exportRows(array $filter, int $userId)
    {
        return static::laporanQuery($filter, $userId)
            ->with(['activities' => fn ($q) => $q
                ->orderBy('tanggal')
                ->orderBy('waktu')
                ->withSum(Activity::biayaSum(), 'nominal')])
            ->orderBy('tanggal_mulai')
            ->get();
    }

    private static function laporanQuery(array $filter, int $userId): Builder
    {
        return self::withRealisasi($userId)->filterPeriode($filter, 'tanggal_mulai');
    }

    private static function withRealisasi(int $userId): Builder
    {
        return self::where('user_id', $userId)
            ->withSum(self::realisasiSum($userId), 'total_cost');
    }

    private static function realisasiSum(int $userId): array
    {
        return [
            'finansials as realisasi' => fn ($q) => $q
                ->where('user_id', $userId)
                ->where('transaksi_type', TransaksiType::EXPENSE->value)
                ->where('status', Status::Done->value),
        ];
    }
}
