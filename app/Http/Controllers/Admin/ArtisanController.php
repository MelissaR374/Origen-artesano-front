<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artisan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ArtisanController extends Controller
{
    public function create(): View
    {
        return view('admin.artisans.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'lastname' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],

            'workshop_name' => ['required', 'string', 'max:255'],
            'community' => ['nullable', 'string', 'max:255'],
            'municipality' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'craft_type' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'biography' => ['nullable', 'string'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'lastname' => $validated['lastname'] ?? null,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'artesano',
            'is_active' => true,
        ]);

        Artisan::create([
            'user_id' => $user->id,
            'workshop_name' => $validated['workshop_name'],
            'community' => $validated['community'] ?? null,
            'municipality' => $validated['municipality'] ?? null,
            'state' => $validated['state'] ?? null,
            'craft_type' => $validated['craft_type'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'biography' => $validated['biography'] ?? null,
            'verification_status' => 'aprobado',
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Artesano registrado correctamente');
    }
}