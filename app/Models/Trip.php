<?php

namespace App\Models;

use App\Enums\Enums\Status;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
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

    // fungsi casts disini untuk mengkonversi string => ke hasil yang sudah di sesuaikan
    public $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_akhir' => 'date',
        'estimasi_anggaran' => 'decimal:2',
        'orang' => 'array',
        'status' => Status::class,
    ];

    protected $table = 'table_trip';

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
        return $this->hasMany(activities::class, 'trip_id')->orderBy('id');
    }

    public function finansials(): HasMany
    {
        return $this->hasMany(Finansial::class, 'trip_id');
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

    public static function view(int $userId)
    {
        return self::where('user_id', $userId)
            ->with('category')
            ->oldest()
            ->paginate(10);
    }
}
