<?php

namespace App\Http\Controllers;

use App\Models\Organizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizerController extends Controller
{
    public function index(): View
    {
        $organizers = Organizer::withCount('events')
            ->orderBy('name')
            ->get();

        return view('admin.organizers.index', compact('organizers'));
    }

    public function create(): View
    {
        return view('admin.organizers.form', ['organizer' => new Organizer()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        Organizer::create($validated);

        return redirect()
            ->route('admin.organizers.index')
            ->with('success', 'Организаторът е добавен.');
    }

    public function edit(Organizer $organizer): View
    {
        return view('admin.organizers.form', compact('organizer'));
    }

    public function update(Request $request, Organizer $organizer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $organizer->update($validated);

        return redirect()
            ->route('admin.organizers.index')
            ->with('success', 'Промените са запазени.');
    }

    public function destroy(Organizer $organizer): RedirectResponse
    {
        if ($organizer->events()->exists()) {
            return redirect()
                ->route('admin.organizers.index')
                ->with('error', 'Не можете да изтриете организатор, към който има събития.');
        }

        $organizer->delete();

        return redirect()
            ->route('admin.organizers.index')
            ->with('success', 'Организаторът е изтрит.');
    }
}