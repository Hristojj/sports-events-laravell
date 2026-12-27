<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Contracts\View\View;

class PublicEventController extends Controller
{
    public function index(): View
    {
        $events = Event::with(['sport', 'organizer'])
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('events'));
    }
}