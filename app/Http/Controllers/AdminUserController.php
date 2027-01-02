<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class AdminUserController extends Controller
{
     public function index(): View
    {
        $users = User::where('is_admin', true)
            ->orderBy('name')
            ->get();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Въведете име.',
            'email.required' => 'Въведете имейл адрес.',
            'email.email' => 'Въведете валиден имейл адрес.',
            'email.unique' => 'Този имейл вече е регистриран.',
            'password.required' => 'Въведете парола.',
            'password.min' => 'Паролата трябва да съдържа поне 8 символа.',
            'password.confirmed' => 'Двете пароли не съвпадат.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->is_admin = true;
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Администраторът е добавен.');
    }
}
