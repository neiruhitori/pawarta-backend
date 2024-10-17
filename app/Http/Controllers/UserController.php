<?php

namespace App\Http\Controllers;

use App\Mail\VerificationMail;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Redirect;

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

    public function sendVerificationEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        if ($user->email_verified_at) {
            return response()->json(['success' => false, 'message' => 'Email already verified'], 422);
        }

        $verificationCode = Str::random(60);
        $user->verification_code = $verificationCode;
        $user->save();

        try {
            \Log::info('Sending email to: ' . $user->email);
            Mail::to($user->email)->send(new \App\Mail\VerificationMail($user, $verificationCode));
            \Log::info('Email sent successfully to: ' . $user->email);
            return response()->json(['success' => true, 'message' => 'Verification email sent']);
        } catch (\Exception $e) {
            \Log::error('Failed to send email: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to send verification email'], 500);
        }
    }

    public function verifyEmail(Request $request, $verificationCode)
    {
        $user = User::where('verification_code', $verificationCode)->first();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Invalid verification code'], 404);
        }

        if ($user->email_verified_at) {
            return response()->json(['success' => false, 'message' => 'Email already verified'], 422);
        }

        $user->email_verified_at = Carbon::now();
        $user->verification_code = null;
        $user->save();

        return Redirect::to('https://pawarta.awandigital.id/login')->with('success', 'Email berhasil diverifikasi. Silakan login.');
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

        if (!Hash::check($password, $user->password)) {
            Log::warning('Login failed: password mismatch', ['email' => $email]);
            return response()->json(['success' => false, 'message' => 'Password salah'], 401);
        }

        if (is_null($user->email_verified_at)) {
            Log::warning('Login failed: email not verified', ['email' => $email]);
            return response()->json(['success' => false, 'message' => 'Akun belum diverifikasi. Silakan verifikasi email Anda.'], 403);
        }

        Auth::login($user);

        $tokenData = DB::table('user_tokens')->where('user_id', $user->id)->orderBy('created_at', 'desc')->first();
        if ($tokenData) {
            $token = $tokenData->token;
        } else {
            $token = Str::random(60);
            DB::table('user_tokens')->insert([
                'user_id' => $user->id,
                'token' => $token,
                'created_at' => now(),
                'updated_at' => now(),
                'session' => $user->id,
            ]);
        }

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
            'token' => $token,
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

    public function getUserStats()
    {
        $totalUsers = User::count();
        $trialUsers = User::where('license', 'trial')->count();
        $premiumUsers = User::where('license', 'premium')->count();
        $unverifiedUsers = User::whereNull('email_verified_at')->count();

        return response()->json([
            'totalUsers' => $totalUsers,
            'trialUsers' => $trialUsers,
            'premiumUsers' => $premiumUsers,
            'unverifiedUsers' => $unverifiedUsers,
        ]);
    }

    public function getDailyVerificationData()
    {
        $startDate = Carbon::now()->startOfDay(); // Awal hari ini (00:00:00)
        $endDate = Carbon::now()->endOfDay();     // Akhir hari ini (23:59:59)

        $verificationData = User::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('count(*) as total'),
            DB::raw('count(case when email_verified_at is null then 1 end) as unverified'),
            DB::raw('count(case when email_verified_at is not null then 1 end) as verified')
        )
        ->whereBetween('created_at', [$startDate, $endDate])
        ->groupBy(DB::raw('DATE(created_at)'))
        ->orderBy('date')
        ->get();

        $labels = $verificationData->pluck('date');
        $unverified = $verificationData->pluck('unverified');
        $verified = $verificationData->pluck('verified');

        return response()->json([
            'labels' => $labels,
            'unverified' => $unverified,
            'verified' => $verified,
        ]);
    }

    public function getDailyLicenseData()
    {
        $startDate = Carbon::now()->startOfDay(); // Awal hari ini (00:00:00)
        $endDate = Carbon::now()->endOfDay();     // Akhir hari ini (23:59:59)

        $licenseData = User::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('count(*) as total'),
            DB::raw('count(case when license = \'trial\' then 1 end) as trial'),
            DB::raw('count(case when license = \'premium\' then 1 end) as premium')
        )
        ->whereBetween('created_at', [$startDate, $endDate])
        ->groupBy(DB::raw('DATE(created_at)'))
        ->orderBy('date')
        ->get();

        $labels = $licenseData->pluck('date');
        $trial = $licenseData->pluck('trial');
        $premium = $licenseData->pluck('premium');

        return response()->json([
            'labels' => $labels,
            'trial' => $trial,
            'premium' => $premium,
        ]);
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

    public function getApiKey(Request $request)
    {
        $userId = $request->input('user_id');

        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'User ID tidak ditemukan'], 400);
        }

        $user = User::find($userId);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User tidak valid'], 401);
        }

        $tokenData = DB::table('user_tokens')
                        ->where('user_id', $userId)
                        ->orderBy('created_at', 'desc')
                        ->first();

        if (!$tokenData) {
            $newToken = Str::random(60);

            DB::table('user_tokens')->insert([
                'user_id' => $userId,
                'token' => $newToken,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['success' => true, 'api_key' => $newToken], 200);
        }

        return response()->json(['success' => true, 'api_key' => $tokenData->token], 200);
    }

    public function getToken(Request $request)
    {
        $userId = $request->input('user_id');

        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'User ID tidak ditemukan'], 400);
        }

        $user = User::find($userId);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User tidak valid'], 401);
        }

        $tokenData = DB::table('user_tokens')
                        ->where('user_id', $userId)
                        ->orderBy('created_at', 'desc')
                        ->first();

        if (!$tokenData) {
            return response()->json(['success' => false, 'message' => 'Token tidak ditemukan'], 404);
        }

        return response()->json(['success' => true, 'token' => $tokenData->token], 200);
    }

}
