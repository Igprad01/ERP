<?php

namespace App\Models;

use App\Enums\Enums\Status;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class Trip extends Model
{
    protected $fillable = [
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
        'status' => Status::class
    ];

    protected $table = 'table_trip';

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(activities::class, 'trip_id')->orderBy('id');
    }

    public static function add(array $array)
    {

        $tanggal_mulai = $array['tanggal_mulai'] ?? now()->toDateString();
        $tanggal_akhir = $array['tanggal_akhir'];
        if ($tanggal_mulai > $tanggal_akhir) {
            return throw new \Exception('Tanggal mulai harus lebih kecil dari tanggal akhir');
        }


        return self::create($array);
    }

    public static function view()
    {

        return self::with('category')->oldest()->paginate(10);
    }

    public static function remove(string $id)
    {
        return self::find($id)->delete();
    }

    public static function edit(array $data, string $id)
    {
        return self::where('id', $id)->update($data);
    }
}
