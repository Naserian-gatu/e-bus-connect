<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fare extends Model
{
    protected $table = 'fares';
    protected $primaryKey = 'FareID';
    public $incrementing = false;   // FareID is not AUTO_INCREMENT in the existing schema
    public $timestamps = false;

    protected $fillable = ['FareID', 'RouteID', 'FareType', 'PeakHours', 'PeakFareAmount', 'OffPeakHours', 'OffPeakFareAmount'];

    protected function casts(): array
    {
        return [
            'PeakFareAmount' => 'decimal:2',
            'OffPeakFareAmount' => 'decimal:2',
        ];
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(BusRoute::class, 'RouteID', 'RouteID');
    }
}
