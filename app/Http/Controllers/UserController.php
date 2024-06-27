<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::select('id', 'firstname', 'lastname', 'telephone', 'email', 'role', 'license', 'license_period', 'wa_message_limit', 'email_message_limit', 'access')
            ->get();
        return response()->json(['success' => true, 'data' => $users], 200);
    }

    public function signup(Request $request)
    {
    $validated = $request->validate([
        'firstname' => 'required|min:2|max:20',
        'lastname' => 'required|min:2|max:20',
        'telephone' => 'required|min:10|max:30',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
        'license' => 'required|in:trial,premium',
        'license_period' => 'required|date',
        'wa_message_limit' => 'required|integer|min:0',
        'email_message_limit' => 'required|integer|min:0',
        'role' => 'required|min:2|max:20'
    ]);

    if ($validated) {
        User::create([
            'firstname' => $request->input('firstname'),
            'lastname' => $request->input('lastname'),
            'telephone' => $request->input('telephone'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'license' => $request->input('license'),
            'license_period' => $request->input('license_period'),
            'wa_message_limit' => $request->input('wa_message_limit'),
            'email_message_limit' => $request->input('email_message_limit'),
            'role' => $request->input('role'),
            'access' => json_encode($request->input('access', []))
        ]);

        return response()->json(['success' => true, 'message' => 'User signed up successfully']);
    }

    return response()->json(['success' => false, 'message' => 'Validation failed'], 422);
    }

    public function login(Request $request)
    {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $email = $request->input('email');
    $password = $request->input('password');

    Log::info('Login attempt', ['email' => $email]);

    $user = User::where('email', $email)->first();

    if (!$user) {
        Log::warning('Login failed: email not found', ['email' => $email]);
        return response()->json(['success' => false, 'message' => 'Email tidak ditemukan'], 404);
    }

    Log::info('User found', ['email' => $user->email]);

    if (!Hash::check($password, $user->password)) {
        Log::warning('Login failed: password mismatch', ['email' => $email]);
        return response()->json(['success' => false, 'message' => 'Password salah'], 401);
    }

    Auth::login($user);

    $responseData = [
        'id' => $user->id,
        'firstname' => $user->firstname,
        'lastname' => $user->lastname,
        'telephone' => $user->telephone,
        'email' => $user->email,
        'role' => $user->role,
        'license' => $user->license,
        'access' => $user->access,
        'wa_message_limit' => $user->wa_message_limit,
        'email_message_limit' => $user->email_message_limit,
    ];

    Log::info('Login successful', ['email' => $email]);

    return response()->json(['success' => true, 'message' => 'Login berhasil', 'data' => $responseData], 200);
    }

    public function logout()
    {
        session()->flush();
        Auth::logout();
        return response()->json(['message' => 'Logout successful']);
    }

    public function updateProfile(Request $request, $user_id)
    {
        $user = User::find($user_id);
        
        $validated = $request->validate([
            'firstname' => 'required|min:2|max:20',
            'lastname' => 'required|min:2|max:20',
            'telephone' => 'required|min:10|max:30',
        ]);
        
        $user->update([
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'telephone' => $request->telephone,
        ]);

        return response()->json(['success' => true, 'message' => 'Profile updated successfully', 'data' => $user]);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validatedData = $request->validate([
            'firstname' => 'required',
            'lastname' => 'required',
            'telephone' => 'required',
            'email' => 'required|email',
            'role' => 'required|in:user,superadmin',
            'license' => 'required|in:trial,premium',
            'license_period' => 'required|date',
            'wa_message_limit' => 'required|integer|min:0',
            'email_message_limit' => 'required|integer|min:0',
            'access' => 'nullable|array',
        ]);

        $user->update([
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'role' => $request->role,
            'license' => $request->license,
            'license_period' => $request->license_period,
            'wa_message_limit' => $request->wa_message_limit,
            'email_message_limit' => $request->email_message_limit,
            'access' => json_encode($request->access),
        ]);

        return response()->json([
            'data' => $user,
            'message' => 'User updated successfully',
        ]);
    }

    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        $user->delete();

        return response()->json(['success' => true, 'message' => 'User deleted successfully']);
    }
}
