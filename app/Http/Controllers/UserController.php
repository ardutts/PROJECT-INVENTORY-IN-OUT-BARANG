<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;

class UserController extends Controller
{
    public function index(Request $request) {
        $query = User::with('role');

        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('role_filter') && $request->role_filter != '') {
            $query->where('role_id', $request->role_filter);
        }

        $users = $query->get();
        $roles = Role::all();

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $users
            ], 200);
        }

        return view('users', compact('users', 'roles'));
    }

    public function changeRole(Request $req, $id){
        $req->validate([
            'role_id' => 'required|exists:roles,id'
        ]);
        
        $user = User::findOrFail($id);
        $user->role_id = $req->role_id;
        $user->save();

        return redirect()->back()->with('success', 'Role berhasil diperbarui');
    }

    public function bulkChangeRole(Request $req) {
        $req->validate([
            'user_ids' => 'required|array',
            'new_role_id' => 'required|exists:roles,id'
        ]);

        User::whereIn('id', $req->user_ids)->update([
            'role_id' => $req->new_role_id
        ]);

        return redirect()->back()->with('success', 'Role masal berhasil diperbarui');
    }
}