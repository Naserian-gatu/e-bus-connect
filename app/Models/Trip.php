<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Trip extends Model
{
    protected $table = 'trips';
    protected $primaryKey = 'TripID';
    public $timestamps = false;

    protected $fillable = ['UserID', 'RouteID', 'BusID', 'FareID', 'TripDate', 'Status'];

    protected function casts(): array
    {
        return ['TripDate' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(BusRoute::class, 'RouteID', 'RouteID');
    }

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class, 'BusID', 'BusID');
    }

    public function fare(): BelongsTo
    {
        return $this->belongsTo(Fare::class, 'FareID', 'FareID');
    }
}
