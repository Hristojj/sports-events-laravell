<?php

namespace App\Http\Controllers;

use App\Models\Sport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SportController extends Controller
{
    public function index(): View
    {
        $sports = Sport::withCount('events')
            ->orderBy('name')
            ->get();

        return view('admin.sports.index', compact('sports'));
    }

    public function create(): View
    {
        return view('admin.sports.form', ['sport' => new Sport()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:sports,name'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        Sport::create($validated);

        return redirect()
            ->route('admin.sports.index')
            ->with('success', 'Спортът е добавен.');
    }

    public function edit(Sport $sport): View
    {
        return view('admin.sports.form', compact('sport'));
    }

    public function update(Request $request, Sport $sport): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sports', 'name')->ignore($sport->id),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $sport->update($validated);

        return redirect()
            ->route('admin.sports.index')
            ->with('success', 'Промените са запазени.');
    }

    public function destroy(Sport $sport): RedirectResponse
    {
        if ($sport->events()->exists()) {
            return redirect()
                ->route('admin.sports.index')
                ->with('error', 'Не можете да изтриете спорт, към който има събития.');
        }

        $sport->delete();

        return redirect()
            ->route('admin.sports.index')
            ->with('success', 'Спортът е изтрит.');
    }
}