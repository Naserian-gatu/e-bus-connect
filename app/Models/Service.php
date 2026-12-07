<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    /** Icon names available in resources/views/partials/icon.blade.php */
    public const ICONS = ['bus', 'clock', 'accessible', 'route', 'wallet', 'leaf', 'luggage', 'shield', 'smart', 'globe'];

    protected $table = 'services';
    protected $primaryKey = 'ServiceID';
    public $timestamps = false;

    protected $fillable = ['Title', 'Icon', 'Description', 'SortOrder'];

    public static function ordered()
    {
        return static::orderBy('SortOrder')->orderBy('ServiceID')->get();
    }
}
