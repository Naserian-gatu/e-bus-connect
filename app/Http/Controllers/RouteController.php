<?php

namespace App\Http\Controllers;

use App\Models\BusRoute;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RouteController extends Controller
{
    public function index(Request $request): View
    {
        $from = trim((string) $request->query('from'));
        $to = trim((string) $request->query('to'));

        $routes = BusRoute::with(BusRoute::DISPLAY_WITH)
            ->serving($from, $to)
            ->orderBy('RouteID')
            ->get();

        return view('public.routes', compact('routes', 'from', 'to'));
    }

    public function show(int $id): View
    {
        $route = BusRoute::with(BusRoute::DISPLAY_WITH)->findOrFail($id);

        $today = now();
        $departures = $route->schedules
            ->load('bus')
            ->each->setRelation('route', $route)
            ->filter->runsOn($today)
            ->values();

        return view('public.route-details', compact('route', 'departures', 'today'));
    }
}
