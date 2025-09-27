<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->can('manage users') && Auth::user()->can('manage groups')) {
            $users = User::with(['departement'])->get();
            $departments = Departement::all();

            return view('user.index', compact('users', 'departments'));
        }

        abort(403, 'Unauthorized action.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Auth::user()->can('manage users')) {
            $departments = Departement::all();
            $roles = Role::all();

            return view('user.create', compact('departments', 'roles'));
        }

        abort(403, 'Unauthorized action.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            if (Auth::user()->can('manage users')) {
                $request->validate([
                    'name' => 'required|string|max:255',
                    'email' => 'required|email',
                    'password' => 'required',
                    'departement_id' => 'required',
                    'role' => 'required',
                ]);

                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'departement_id' => $request->departement_id,
                ]);

                $role = Role::findById($request->role);

                $user->assignRole($role);

                return redirect()->route('user.index')->with('success', 'Berhasil menyimpan data user');
            }

            abort(403, 'Unauthorized action.');
        } catch (\Throwable $th) {
            Log::error("{$th->getMessage()}");
            return redirect()->route('user.index')->with('error', $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (Auth::user()->can('manage users')) {
            $departments = Departement::all();
            $roles = Role::all();
            $user = User::find($id);

            return view('user.edit', compact('departments', 'roles', 'user'));
        }

        abort(403, 'Unauthorized action.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {

            if (Auth::user()->can('manage users')) {
                $request->validate([
                    'name' => 'required|string|max:255',
                    'email' => 'required|email',
                    'departement_id' => 'required',
                    'role' => 'required',
                ]);

                $user = User::find($id);

                $user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'departement_id' => $request->departement_id,
                ]);

                if (isset($request->password)) {
                    $user->update([
                        'password' => Hash::make($request->password),
                    ]);
                }

                $user->roles()->detach();
                $role = Role::findById($request->role);
                $user->assignRole($role);

                return redirect()->route('user.index')->with('success', 'Berhasil mengupdate data user');
            }

            abort(403, 'Unauthorized action.');
        } catch (\Throwable $th) {
            Log::error("{$th->getMessage()}");
            return redirect()->route('user.index')->with('error', $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
