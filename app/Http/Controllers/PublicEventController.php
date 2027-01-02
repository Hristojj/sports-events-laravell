<?php

namespace App\Http\Controllers;


use App\Models\Organizer;
use App\Models\Sport;
use App\Models\Event;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;


class PublicEventController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'date' => ['nullable', 'date'],
            'sport_id' => ['nullable', 'integer', 'exists:sports,id'],
            'organizer_id' => ['nullable', 'integer', 'exists:organizers,id'],
        ]);

        $query = Event::with(['sport', 'organizer']);

        if ($request->filled('date')) {
            $query->whereDate('starts_at', $request->input('date'));
        }

        if ($request->filled('sport_id')) {
            $query->where('sport_id', $request->input('sport_id'));
        }

        if ($request->filled('organizer_id')) {
            $query->where('organizer_id', $request->input('organizer_id'));
        }

        $isFiltered = $request->filled('date')
            || $request->filled('sport_id')
            || $request->filled('organizer_id');

        $query->latest();

        if (!$isFiltered) {
            $query->take(6);
        }

        return view('welcome', [
            'events' => $query->get(),
            'sports' => Sport::orderBy('name')->get(),
            'organizers' => Organizer::orderBy('name')->get(),
            'isFiltered' => $isFiltered,
        ]);
    }
}