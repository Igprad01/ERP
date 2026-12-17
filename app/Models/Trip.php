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
        $array['status'] = Status::BelumDijalankan;

        $tanggal_mulai = $array['tanggal_mulai'] ?? now()->toDateString();
        $tanggal_akhir = $array['tanggal_akhir'];
        if ($tanggal_mulai > $tanggal_akhir) {
            return throw new \Exception('Tanggal mulai harus lebih kecil dari tanggal akhir');
        }

        return self::create($array);
    }

    public function syncStatus(): void
    {
        $statuses = $this->activities()->pluck('status');

        $new = match (true) {
            $statuses->isEmpty() => Status::BelumDijalankan,
            $statuses->every(fn($s) => $s === Status::Done->value) => Status::Done,
            $statuses->every(fn($s) => $s === Status::Batal->value) => Status::Batal,
            $statuses->every(fn($s) => in_array($s, [Status::Pending->value, Status::BelumDijalankan->value])) => Status::BelumDijalankan,
            default => Status::masihDijalankan,
        };

        if ($this->status !== $new) {
            $this->forceFill(['status' => $new])->save();
        }
    }

    public static function options(int $userId)
    {
        return self::where('user_id', $userId)
            ->latest('tanggal_mulai')
            ->get(['id', 'lokasi', 'tanggal_mulai', 'estimasi_anggaran', 'category_id', 'status']);
    }

    public static function availableForFinansial(int $userId, ?int $exceptFinansialId = null)
    {
        return self::where('user_id', $userId)
            ->whereDoesntHave('finansials', fn($q) => $q
                ->when($exceptFinansialId, fn($q) => $q->where('id', '!=', $exceptFinansialId)))
            ->latest('tanggal_mulai')
            ->get(['id', 'lokasi', 'tanggal_mulai', 'estimasi_anggaran', 'category_id', 'status']);
    }

    public static function view(int $userId)
    {
        return self::withRealisasi($userId)
            ->with('category')
            ->oldest()
            ->paginate(10);
    }

    public static function terdekat(int $userId, int $limit = 3)
    {
        return self::withRealisasi($userId)
            ->whereDate('tanggal_akhir', '>=', now()->toDateString())
            ->orderBy('tanggal_mulai')
            ->limit($limit)
            ->get();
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
        return self::withRealisasi($userId)
            ->filterPeriode($filter, 'tanggal_mulai')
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
            ->whereHas('trip', fn($q) => $q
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
        return self::withRealisasi($userId)
            ->filterPeriode($filter, 'tanggal_mulai')
            ->with(['activities' => fn($q) => $q
                ->orderBy('tanggal')
                ->orderBy('waktu')
                ->withSum(Activity::biayaSum(), 'nominal')])
            ->orderBy('tanggal_mulai')
            ->get();
    }

    private static function withRealisasi(int $userId): Builder
    {
        return self::where('user_id', $userId)
            ->withSum(['finansials as realisasi' => fn($q) => $q
                ->where('user_id', $userId)
                ->where('transaksi_type', TransaksiType::EXPENSE->value)
                ->where('status', Status::Done->value)], 'total_cost');
    }
}
