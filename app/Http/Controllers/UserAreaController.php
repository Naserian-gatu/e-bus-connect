<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\View\View;

/**
 * Registered-user pages. Saved routes need a saved_routes table (not built yet),
 * so they are an empty collection for now.
 */
class UserAreaController extends Controller
{
    public function dashboard(): View
    {
        $now = now();

        return view('user.dashboard', [
            'savedRoutes' => collect(),
            'departures' => Schedule::with(['route.startStop', 'route.endStop'])
                ->where('DepartureTime', '>=', $now->format('H:i:s'))
                ->orderBy('DepartureTime')
                ->get()
                ->filter->runsOn($now)
                ->take(4),
        ]);
    }

    public function savedRoutes(): View
    {
        return view('user.saved-routes', ['savedRoutes' => collect()]);
    }
}
