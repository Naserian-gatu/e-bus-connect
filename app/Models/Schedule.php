<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    private const DAYS = ['mon' => 1, 'tue' => 2, 'wed' => 3, 'thu' => 4, 'fri' => 5, 'sat' => 6, 'sun' => 7];

    protected $table = 'schedules';
    protected $primaryKey = 'ScheduleID';
    public $incrementing = false;   // ScheduleID is not AUTO_INCREMENT in the existing schema
    public $timestamps = false;

    protected $fillable = ['ScheduleID', 'RouteID', 'BusID', 'DepartureTime', 'ArrivalTime', 'DaysOfOperation'];

    public function route(): BelongsTo
    {
        return $this->belongsTo(BusRoute::class, 'RouteID', 'RouteID');
    }

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class, 'BusID', 'BusID');
    }

    /**
     * Whether this timetable entry runs on the given date.
     * Understands "Daily", "Weekdays", "Weekends", ranges ("Mon-Fri") and lists ("Sat,Sun").
     * Unrecognised text is treated as running every day rather than hiding the departure.
     */
    public function runsOn(CarbonInterface $date): bool
    {
        $text = strtolower(trim((string) $this->DaysOfOperation));
        $day = $date->dayOfWeekIso;

        if ($text === '' || in_array($text, ['daily', 'everyday', 'every day', 'all'], true)) {
            return true;
        }
        if ($text === 'weekdays') {
            return $day <= 5;
        }
        if ($text === 'weekends') {
            return $day >= 6;
        }

        $matched = false;
        foreach (preg_split('/[,\s\/]+/', $text) as $part) {
            if (preg_match('/^([a-z]{3})[a-z]*-([a-z]{3})[a-z]*$/', $part, $m)
                && isset(self::DAYS[$m[1]], self::DAYS[$m[2]])) {
                $matched = true;
                [$a, $b] = [self::DAYS[$m[1]], self::DAYS[$m[2]]];
                if ($a <= $b ? ($day >= $a && $day <= $b) : ($day >= $a || $day <= $b)) {
                    return true;
                }
            } elseif (isset(self::DAYS[substr($part, 0, 3)])) {
                $matched = true;
                if (self::DAYS[substr($part, 0, 3)] === $day) {
                    return true;
                }
            }
        }

        return ! $matched;
    }

    public function getDepartsAtAttribute(): ?Carbon
    {
        return $this->DepartureTime ? Carbon::parse($this->DepartureTime) : null;
    }

    public function getArrivesAtAttribute(): ?Carbon
    {
        return $this->ArrivalTime ? Carbon::parse($this->ArrivalTime) : null;
    }

    public function getDurationAttribute(): ?int
    {
        if (! $this->departs_at || ! $this->arrives_at) {
            return null;
        }
        $mins = (int) $this->departs_at->diffInMinutes($this->arrives_at, false);

        return $mins < 0 ? $mins + 1440 : $mins;   // crosses midnight
    }

    /**
     * Service status shown to passengers, derived from the route's status.
     * There is no live tracking, so a normal trip is "Scheduled", not "On Time".
     */
    public function getServiceStatusAttribute(): string
    {
        return match ($this->route?->Status) {
            'Delayed' => 'Delayed',
            'Maintenance' => 'Suspended',
            'Not Operating' => 'Not Operating',
            default => 'Scheduled',
        };
    }
}
