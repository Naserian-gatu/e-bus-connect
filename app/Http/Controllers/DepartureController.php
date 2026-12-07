<?php

namespace App\Http\Controllers;

use App\Models\BusRoute;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartureController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'date' => ['nullable', 'date'],
            'time' => ['nullable', 'date_format:H:i'],
            'route' => ['nullable', 'integer'],
            'destination' => ['nullable', 'string', 'max:100'],
        ]);

        $date = isset($filters['date']) ? Carbon::parse($filters['date']) : now();

        $departures = Schedule::with(['route.startStop', 'route.endStop', 'bus'])
            ->when($filters['route'] ?? null, fn ($q, $id) => $q->where('RouteID', $id))
            ->when($filters['time'] ?? null, fn ($q, $t) => $q->where('DepartureTime', '>=', $t.':00'))
            ->when($filters['destination'] ?? null, fn ($q, $d) => $q->whereHas(
                'route.endStop', fn ($s) => $s->where('StopName', 'like', '%'.$d.'%')
            ))
            ->orderBy('DepartureTime')
            ->get()
            ->filter->runsOn($date)
            ->values();

        return view('public.departures', [
            'departures' => $departures,
            'routes' => BusRoute::with(['startStop', 'endStop'])->orderBy('RouteID')->get(),
            'date' => $date,
        ]);
    }
}
