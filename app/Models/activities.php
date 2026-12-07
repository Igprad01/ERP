<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class activities extends Model
{
    protected $fillable = [
        'trip_id',
        'tanggal',
        'waktu',
        'nama_aktivitas',
        'prioritas',
        'status',
        'catatan',
    ];

    protected $table = 'table_activities';

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function activityCosts(): HasMany
    {
        return $this->hasMany(ActivityCost::class, 'activity_id');
    }

    public static function DetailView(string $trip_id, int $user_id)
    {
        return Trip::where('user_id', $user_id)->findOrFail($trip_id);
    }

    public static function Add(array $data)
    {
        foreach ($data['nama_aktivitas'] as $i => $nama) {
            if ($nama === null || trim($nama) === '') {
                continue;
            }

            $attributes = [
                'trip_id'        => $data['trip_id'],
                'tanggal'        => $data['tanggal'][$i],
                'waktu'          => $data['waktu'][$i],
                'nama_aktivitas' => $nama,
                'prioritas'      => $data['prioritas'][$i],
                'status'         => $data['status'][$i],
                'catatan'        => $data['catatan'][$i] ?? null,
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
    }
}
