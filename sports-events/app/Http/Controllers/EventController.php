<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Organizer;
use App\Models\Sport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::with(['sport', 'organizer'])
            ->latest()
            ->get();

        return view('admin.events.index', compact('events'));
    }

    public function create(): View
    {
        $sports = Sport::orderBy('name')->get();
        $organizers = Organizer::orderBy('name')->get();

        return view('admin.events.form', [
            'event' => new Event(),
            'sports' => $sports,
            'organizers' => $organizers,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'description' => ['nullable', 'string', 'max:5000'],
            'sport_id' => ['required', 'exists:sports,id'],
            'organizer_id' => ['required', 'exists:organizers,id'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'title.required' => 'Въведете име на събитието.',
            'starts_at.required' => 'Изберете дата и час.',
            'duration_minutes.required' => 'Въведете продължителност.',
            'sport_id.required' => 'Изберете спорт.',
            'organizer_id.required' => 'Изберете организатор.',
            'image.required' => 'Качете изображение за събитието.',
            'image.image' => 'Каченият файл трябва да бъде изображение.',
            'image.mimes' => 'Изображението трябва да е JPG, PNG или WebP.',
            'image.max' => 'Изображението не може да е по-голямо от 2 MB.',
        ]);

        $validated['image_path'] = $request->file('image')->store('events', 'public');
        unset($validated['image']);

        Event::create($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Събитието е добавено.');
    }

    public function edit(Event $event): View
    {
        $sports = Sport::orderBy('name')->get();
        $organizers = Organizer::orderBy('name')->get();

        return view('admin.events.form', compact('event', 'sports', 'organizers'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'description' => ['nullable', 'string', 'max:5000'],
            'sport_id' => ['required', 'exists:sports,id'],
            'organizer_id' => ['required', 'exists:organizers,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'image.image' => 'Каченият файл трябва да бъде изображение.',
            'image.mimes' => 'Изображението трябва да е JPG, PNG или WebP.',
            'image.max' => 'Изображението не може да е по-голямо от 2 MB.',
        ]);

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('events', 'public');

            if ($event->image_path) {
                Storage::disk('public')->delete($event->image_path);
            }

            $validated['image_path'] = $newImagePath;
        }

        unset($validated['image']);
        $event->update($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Промените са запазени.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if ($event->image_path) {
            Storage::disk('public')->delete($event->image_path);
        }

        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Събитието е изтрито.');
    }
}