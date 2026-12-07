<?php

namespace App\Http\Controllers;

use App\Models\BusRoute;
use App\Models\Service;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'services' => Service::ordered()->take(3),
            'routes' => BusRoute::with(BusRoute::DISPLAY_WITH)
                ->orderByRaw("Status = 'Operating' DESC")
                ->orderBy('RouteID')
                ->take(3)
                ->get(),
        ]);
    }

    public function services(): View
    {
        return view('public.services', ['services' => Service::ordered()]);
    }
}
