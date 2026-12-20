<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AdminUsersController extends Controller
{
    public function index()
    {
        $users = User::withCount('peticiones', 'firmas')->orderBy('id')->paginate(8);

        return view('admin.users.index', compact('users'));
    }

    public function show($id)
    {
        $user = User::with('peticiones', 'firmas')->findOrFail($id);

        return view('admin.users.show', compact('user'));
    }

    public function create()
    {
        $user = null;

        return view('admin.users.edit-add', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.users.edit-add', compact('user'));
    }

    public function store(Request $request)
    {
        $this->save($request, new User());

        return redirect()->route('adminusers.index')->with('success', 'Usuario creado');
    }

    public function update(Request $request, $id)
    {
        $this->save($request, User::findOrFail($id));

        return redirect()->route('adminusers.index')->with('success', 'Usuario actualizado');
    }

    public function delete($id)
    {
        $user = User::findOrFail($id);

        if ($user->id == Auth::id()) {
            return back()->with('error', 'No puedes borrar tu propio usuario');
        }

        if ($user->firmas()->exists()) {
            return back()->with('error', 'No se puede borrar un usuario que ha firmado peticiones');
        }

        if ($user->peticiones()->exists()) {
            return back()->with('error', 'No se puede borrar un usuario que ha creado peticiones');
        }

        $user->delete();

        return redirect()->route('adminusers.index')->with('success', 'Usuario borrado');
    }

    private function save(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => ($user->exists ? 'nullable' : 'required') . '|min:8',
            'role_id' => 'required|in:1,2',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role_id = $user->id == Auth::id() ? 2 : $data['role_id'];

        if (!empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();
    }
}
