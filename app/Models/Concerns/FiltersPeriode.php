<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait FiltersPeriode
{
    public function scopeFilterPeriode(Builder $query, array $filter, string $column): Builder
    {
        if (! empty($filter['bulan'])) {
            return $query->whereMonth($column, $filter['bulan'])
                ->whereYear($column, ! empty($filter['tahun']) ? $filter['tahun'] : now()->year);
        }

        if (! empty($filter['tahun'])) {
            return $query->whereYear($column, $filter['tahun']);
        }

        return $query;
    }
}
