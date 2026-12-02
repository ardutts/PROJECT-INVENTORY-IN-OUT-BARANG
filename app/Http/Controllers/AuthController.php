<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() {
        return view('login');
    }

    public function login(Request $request) {
        $credentials = $request->only('email','password');
        if(Auth::attempt($credentials)){
            return redirect()->route('inventaris');
        }
        return back()->with('error','Email atau password salah');
    }

    public function logout() {
        Auth::logout();
        return redirect()->route('login');
    }

    public function registerSeller(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $role = Role::where('name', 'Seller')->first();

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $role->id,
        ]);

        if ($request->wantsJson()) {
            $token = $user->createToken('api-token')->plainTextToken;
            return response()->json([
                'message' => 'Registrasi Seller berhasil',
                'access_token' => $token,
                'user' => $user
            ], 201);
        }

        return redirect()->route('login')->with('success', 'Akun Seller berhasil dibuat! Silakan masuk.');
    }

    public function registerCustomer(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $role = Role::where('name', 'Pelanggan')->first();

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $role->id,
        ]);

        if ($request->wantsJson()) {
            $token = $user->createToken('api-token')->plainTextToken;
            return response()->json([
                'message' => 'Registrasi Customer berhasil',
                'access_token' => $token,
                'user' => $user
            ], 201);
        }

        return redirect()->route('login')->with('success', 'Akun Customer berhasil dibuat! Silakan masuk.');
    }

    public function apiLogin(Request $request) {
        $request->validate(['email'=>'required|email','password'=>'required']);
        $user = User::where('email',$request->email)->with('role')->first();
        if(!$user || !Hash::check($request->password,$user->password)){
            return response()->json(['error'=>'Email atau password salah'],401);
        }
        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json(['access_token'=>$token,'token_type'=>'Bearer','user'=>$user]);
    }

    public function apiLogout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message'=>'Logout berhasil']);
    }

    public function me(Request $request) {
        return response()->json($request->user()->load('role'));
    }
}