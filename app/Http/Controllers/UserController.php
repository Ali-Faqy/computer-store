<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\UserDetailsResource;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class UserController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|unique:pending_users,email',
            'password' => 'required|string|min:6',
        ]);

        $token = Str::random(64);

        DB::table('pending_users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'verification_token' => $token,
            'token_expires_at' => Carbon::now()->addDay(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $verificationLink = url("/api/email/verify-pending/{$token}");

        Mail::to($request->email)->send(
            new WelcomeMail($request->name, $verificationLink)
        );

        return response()->json([
            'message' => 'User registered successfully. Please check your email to verify your account.'
        ], 201);
    }


    public function verifyEmail($token)
    {
        $pendingUser = DB::table('pending_users')
            ->where('verification_token', $token)
            ->first();

        if (!$pendingUser) {
            return response()->json(['message' => 'Invalid verification link'], 403);
        }

        if (Carbon::now()->greaterThan(Carbon::parse($pendingUser->token_expires_at))) {
            return response()->json(['message' => 'Verification link expired'], 403);
        }

        $user = User::create([
            'name' => $pendingUser->name,
            'email' => $pendingUser->email,
            'password' => $pendingUser->password,
            'role_id' => 2
        ]);


        DB::table('pending_users')->where('id', $pendingUser->id)->delete();

        return response()->json([
            'message' => 'Email verified and account created successfully',
            'user' => $user
        ]);
    }


    public function resendVerification(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $pendingUser = DB::table('pending_users')->where('email', $request->email)->first();

        if (!$pendingUser) {
            return response()->json(['message' => 'No pending verification for this email'], 404);
        }


        $token = Str::random(64);
        DB::table('pending_users')->where('id', $pendingUser->id)->update([
            'verification_token' => $token,
            'token_expires_at' => Carbon::now()->addDay(),
            'updated_at' => now(),
        ]);

        $verificationLink = url("/api/email/verify-pending/{$token}");
        Mail::to($pendingUser->email)->send(
            new WelcomeMail($pendingUser->name, $verificationLink)
        );

        return response()->json(['message' => 'Verification email resent']);
    }


    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid login details'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ]);
    }


    public function cleanExpiredPendingUsers()
    {
        DB::table('pending_users')
            ->where('token_expires_at', '<', Carbon::now())
            ->delete();

        return response()->json(['message' => 'Expired pending users cleaned']);
    }


    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ], 200);
    }

    public function getUserDetails(Request $request)
    {
        $user_id = Auth::id();
        $user = User::findOrFail($user_id);

        return new UserDetailsResource($user);
    }

    public function getAllUsers(Request $request)
    {
        $users = User::all();
        $fromattedUsers = UserDetailsResource::collection($users);
        return response()->json($fromattedUsers, 200);
    }
}
