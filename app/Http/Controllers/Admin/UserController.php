<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $users = User::query()
            ->when($search, fn ($q, $term) => $q->where(function ($q2) use ($term) {
                $q2->where('name', 'like', "%{$term}%")
                   ->orWhere('email', 'like', "%{$term}%");
            }))
            ->latest()
            ->paginate(20);

        return view('admin.users.index', compact('users', 'search'));
    }

    public function show(User $user)
    {
        $user->load('orders', 'addresses');
        return view('admin.users.show', compact('user'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'is_admin' => ['boolean'],
            'is_suspended' => ['boolean'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_admin' => $request->boolean('is_admin'),
            'is_suspended' => $request->boolean('is_suspended'),
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Utente creato con successo!');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'is_admin' => ['boolean'],
            'is_suspended' => ['boolean'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if ($validated['password'] ?? false) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }

        if (array_key_exists('is_admin', array_filter($validated, fn($v) => $v !== null) + ['is_admin' => $request->has('is_admin')])) {
            $user->update(['is_admin' => $request->boolean('is_admin')]);
        }
        if ($request->has('is_suspended')) {
            $user->update(['is_suspended' => $request->boolean('is_suspended')]);
        }

        return back()->with('success', 'Utente aggiornato con successo!');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Non puoi eliminare il tuo stesso account.');
        }
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Utente eliminato con successo!');
    }
}
