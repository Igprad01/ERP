<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityCost extends Model
{
    protected $table = 'activity_costs';

    protected $fillable = [
        'finansial_id',
        'activity_id',
        'nominal',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
    ];

    public function finansial(): BelongsTo
    {
        return $this->belongsTo(Finansial::class);
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(activities::class, 'activity_id');
    }
}
