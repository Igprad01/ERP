<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    protected $fillable = [
        'nama',
        'tipe',
        'deskripsi',
    ];

    protected $table = 'table_category';

    public function scopeTipe($query, string $tipe)
    {
        return $query->where(fn ($q) => $q->where('tipe', $tipe)->orWhereNull('tipe'));
    }

    public function scopeView()
    {
        return self::oldest()->paginate(10);
    }

    public static function add(array $data)
    {
        return self::create($data);
    }

    public static function edit(array $data, string $id)
    {
        return self::where('id', $id)->update($data);
    }

    public static function remove(string $id)
    {
        return self::where('id', $id)->delete();
    }
}
