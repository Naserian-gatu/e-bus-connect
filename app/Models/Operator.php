<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Operator extends Model
{
    protected $table = 'operators';
    protected $primaryKey = 'OperatorID';
    public $timestamps = false;

    protected $fillable = ['OperatorName', 'ContactEmail', 'ContactPhone'];

    public function buses(): HasMany
    {
        return $this->hasMany(Bus::class, 'OperatorID', 'OperatorID');
    }

    public function routes(): HasMany
    {
        return $this->hasMany(BusRoute::class, 'OperatorID', 'OperatorID');
    }
}
