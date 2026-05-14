<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of staff users.
     */
    public function index()
    {
$staffMembers = User::where('role', 'staff')->latest()->get();

        return view('admin.users.index', compact('staffMembers'));
    }

    /**
     * Show the form for creating a new staff account.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created staff account.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $password = $request->password ? $request->password : Str::random(12);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($password),
            'role' => 'staff',
            'status' => 'active',
        ]);

        session()->flash('success', 'Staff created successfully! Temp password: ' . $password);
        session()->flash('toast', ['type' => 'success', 'message' => "Staff created! Temp password: $password"]);

        return redirect()->route('admin.users.index');
    }

    /**
     * Show the form for editing the staff account.
     */
    public function edit(User $user)
    {
        if ($user->role !== 'staff') {
            abort(403);
        }

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the staff account.
     */
    public function update(Request $request, User $user)
    {
        if ($user->role !== 'staff') {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->update($request->only('name', 'email'));

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.users.index')
                        ->with('success', 'Staff account updated successfully.');
    }

    /**
     * Deactivate the staff account (soft delete or flag).
     */
    public function toggleStatus(User $user)
    {
        if ($user->isAdmin()) {
            abort(403);
        }

        $user->status = $user->status === 'active' ? 'inactive' : 'active';
        $user->save();

        return redirect()->route('admin.users.index')
                        ->with('success', 'Staff status updated.');
    }

    public function destroy(User $user)
    {
        if ($user->isAdmin()) {
            abort(403);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
                        ->with('success', 'Staff account permanently deleted.');
    }
}

