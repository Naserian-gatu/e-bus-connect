<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * A bus route (`routes` table). Named BusRoute to avoid clashing with the Route facade.
 */
class BusRoute extends Model
{
    public const STATUSES = ['Operating', 'Delayed', 'Maintenance', 'Not Operating'];

    protected $table = 'routes';
    protected $primaryKey = 'RouteID';
    public $incrementing = false;   // RouteID is not AUTO_INCREMENT in the existing schema
    public $timestamps = false;

    protected $fillable = ['RouteID', 'OperatorID', 'RouteName', 'StartStopID', 'EndStopID', 'Status'];

    /** Relations needed to render a route card, details page or map. */
    public const DISPLAY_WITH = ['startStop', 'endStop', 'stops', 'operator', 'fares', 'schedules'];

    public function operator(): BelongsTo
    {
        return $this->belongsTo(Operator::class, 'OperatorID', 'OperatorID');
    }

    public function startStop(): BelongsTo
    {
        return $this->belongsTo(Stop::class, 'StartStopID', 'StopID');
    }

    public function endStop(): BelongsTo
    {
        return $this->belongsTo(Stop::class, 'EndStopID', 'StopID');
    }

    /** Every stop on the route in travel order (from route_stops). */
    public function stops(): BelongsToMany
    {
        return $this->belongsToMany(Stop::class, 'route_stops', 'RouteID', 'StopID', 'RouteID', 'StopID')
            ->withPivot('StopOrder')
            ->orderBy('route_stops.StopOrder');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'RouteID', 'RouteID')->orderBy('DepartureTime');
    }

    public function fares(): HasMany
    {
        return $this->hasMany(Fare::class, 'RouteID', 'RouteID');
    }

    /** Routes that pass through stops matching $from and/or $to. */
    public function scopeServing(Builder $query, ?string $from, ?string $to): Builder
    {
        foreach (array_filter([$from, $to]) as $term) {
            $query->where(function (Builder $q) use ($term) {
                $like = '%'.$term.'%';
                $q->whereHas('stops', fn ($s) => $s->where('StopName', 'like', $like))
                    ->orWhereHas('startStop', fn ($s) => $s->where('StopName', 'like', $like))
                    ->orWhereHas('endStop', fn ($s) => $s->where('StopName', 'like', $like));
            });
        }

        return $query;
    }

    // ----- Display helpers -----

    public function getCodeAttribute(): string
    {
        return 'R'.str_pad((string) $this->RouteID, 2, '0', STR_PAD_LEFT);
    }

    public function getOriginAttribute(): string
    {
        return $this->startStop->StopName ?? 'Unknown';
    }

    public function getDestinationAttribute(): string
    {
        return $this->endStop->StopName ?? 'Unknown';
    }

    /** Ordered stops; falls back to origin and destination when route_stops is empty. */
    public function getOrderedStopsAttribute(): Collection
    {
        return $this->stops->isNotEmpty()
            ? $this->stops
            : collect([$this->startStop, $this->endStop])->filter();
    }

    public function getStopNamesAttribute(): array
    {
        return $this->ordered_stops->pluck('StopName')->all();
    }

    public function getIntermediateStopNamesAttribute(): array
    {
        return array_slice($this->stop_names, 1, -1);
    }

    /** Estimated journey time in minutes, taken from the first timetabled trip. */
    public function getDurationAttribute(): ?int
    {
        $s = $this->schedules->first(fn ($s) => $s->DepartureTime && $s->ArrivalTime);

        return $s?->duration;
    }

    /** Lowest published fare for the route (off-peak if set). */
    public function getFareFromAttribute(): ?float
    {
        $amounts = $this->fares->flatMap(fn ($f) => [$f->OffPeakFareAmount, $f->PeakFareAmount])->filter();

        return $amounts->isEmpty() ? null : (float) $amounts->min();
    }

    public function getLabelAttribute(): string
    {
        return $this->origin.' → '.$this->destination;
    }
}
