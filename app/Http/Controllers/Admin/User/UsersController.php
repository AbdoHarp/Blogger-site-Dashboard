<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsersController extends Controller
{
    public function index()
    {
        $users = User::query()
            ->when(request('search'), fn ($q, $search) => $q->where(fn ($q) => $q
                ->where('name', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')))
            ->latest()
            ->paginate(15)
            ->withQueryString();
        return view('admin/users/index', compact('users'));
    }

    public function create()
    {
        return view('admin/users/create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'role_as' => ['required', 'integer', Rule::in([0, 1])],
        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_as' => $request->role_as
        ]);

        return redirect('admin/users')->with('message', 'User Added Successfully');
    }

    public function edit($user_id)
    {
        $editusers = User::findOrFail($user_id);
        return view('admin/users/edit', compact('editusers'));
    }

    public function update(Request $request, $user_id)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8'],
            'role_as' => ['required', 'integer', Rule::in([0, 1])],
        ]);
        $user = User::findOrFail($user_id);

        // An admin must not remove their own admin role and lock themselves out.
        if ($user->id === Auth::id() && (int) $request->role_as !== 1) {
            return redirect('admin/users')->with('message', 'You cannot remove your own admin role');
        }

        $attributes = [
            'name' => $request->name,
            'role_as' => $request->role_as,
        ];
        if ($request->filled('password')) {
            $attributes['password'] = Hash::make($request->password);
        }
        $user->update($attributes);

        return redirect('admin/users')->with('message', 'User Updated Successfully');
    }

    public function destroy($user_id)
    {
        $user = User::findOrFail($user_id);
        if ($user->id === Auth::id()) {
            return redirect('admin/users')->with('message', 'You cannot delete your own account');
        }
        $user->delete();
        return redirect('admin/users')->with('message', 'User Deleted Successfully');
    }
}
