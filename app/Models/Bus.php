<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bus extends Model
{
    public const STATUSES = ['Active', 'Maintenance', 'Charging', 'Out of Service'];

    protected $table = 'buses';
    protected $primaryKey = 'BusID';
    public $incrementing = false;   // BusID is not AUTO_INCREMENT in the existing schema
    public $timestamps = false;

    protected $fillable = ['BusID', 'OperatorID', 'PlateNumber', 'Capacity', 'Status'];

    public function operator(): BelongsTo
    {
        return $this->belongsTo(Operator::class, 'OperatorID', 'OperatorID');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'BusID', 'BusID');
    }
}
