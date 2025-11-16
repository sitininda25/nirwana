<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminUserController extends Controller
{
    public function index()
    {
        // show only admin users in the management table
    $users = User::where('is_admin', 1)->orderBy('id')->get();
    return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($data['password']),
            // This endpoint creates admin users, always set is_admin = 1
            'is_admin' => 1,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'is_admin' => 'nullable|boolean',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->is_admin = $request->has('is_admin') ? 1 : 0;
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if (auth()->id() == $user->id) {
            if (request()->wantsJson() || request()->ajax()) {
                return response()->json(['message' => 'You cannot delete yourself.'], 422);
            }
            return redirect()->back()->with('error', 'You cannot delete yourself.');
        }

        $user->delete();
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json(['message' => 'User deleted.']);
        }

        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }
}
