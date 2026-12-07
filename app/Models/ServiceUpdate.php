<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceUpdate extends Model
{
    protected $table = 'serviceupdates';
    protected $primaryKey = 'UpdateID';
    public $timestamps = false;

    protected $fillable = ['RouteID', 'BusID', 'OperatorID', 'PostedBy', 'Message', 'DatePosted'];

    protected function casts(): array
    {
        return ['DatePosted' => 'datetime'];
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(BusRoute::class, 'RouteID', 'RouteID');
    }

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class, 'BusID', 'BusID');
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(Operator::class, 'OperatorID', 'OperatorID');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'PostedBy', 'UserID');
    }
}
