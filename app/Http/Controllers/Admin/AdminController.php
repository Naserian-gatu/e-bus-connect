<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\BusRoute;
use App\Models\Operator;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\Stop;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Read side of the admin area. Create/update/delete handlers are still to be added.
 */
class AdminController extends Controller
{
    public function dashboard(): View
    {
        $today = now();
        $schedules = Schedule::with(['route.startStop', 'route.endStop', 'bus'])->orderBy('DepartureTime')->get();
        $todays = $schedules->filter->runsOn($today);

        return view('admin.dashboard', [
            'stats' => [
                'buses' => Bus::count(),
                'routes' => BusRoute::count(),
                'departures' => $todays->count(),
                'users' => User::count(),
            ],
            'departures' => $todays
                ->filter(fn ($s) => $s->DepartureTime >= $today->format('H:i:s'))
                ->take(6),
        ]);
    }

    public function buses(): View
    {
        return view('admin.buses', [
            'buses' => Bus::with('operator')->orderBy('BusID')->get(),
            'operators' => Operator::orderBy('OperatorName')->get(),
        ]);
    }

    public function routes(): View
    {
        return view('admin.routes', [
            'routes' => BusRoute::with(BusRoute::DISPLAY_WITH)->orderBy('RouteID')->get(),
            'operators' => Operator::orderBy('OperatorName')->get(),
            'stops' => Stop::orderBy('StopName')->get(),
        ]);
    }

    public function departures(): View
    {
        return view('admin.departures', [
            'departures' => Schedule::with(['route.startStop', 'route.endStop', 'bus'])
                ->orderBy('RouteID')->orderBy('DepartureTime')->get(),
            'routes' => BusRoute::with(['startStop', 'endStop'])->orderBy('RouteID')->get(),
            'buses' => Bus::orderBy('PlateNumber')->get(),
        ]);
    }

    public function users(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        return view('admin.users', [
            'users' => User::when($q, fn ($query) => $query->where(fn ($w) => $w
                    ->where('FullName', 'like', "%{$q}%")
                    ->orWhere('Email', 'like', "%{$q}%")))
                ->orderByDesc('CreatedAt')
                ->get(),
        ]);
    }

    public function services(): View
    {
        return view('admin.services', ['services' => Service::ordered()]);
    }
}
