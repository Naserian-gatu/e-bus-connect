<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stop extends Model
{
    protected $table = 'stops';
    protected $primaryKey = 'StopID';
    public $incrementing = false;   // StopID is not AUTO_INCREMENT in the existing schema
    public $timestamps = false;

    protected $fillable = ['StopID', 'StopName', 'Street'];
}
