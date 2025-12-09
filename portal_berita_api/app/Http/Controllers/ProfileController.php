<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // GET /api/profile
    public function me(Request $request)
    {
        $firebaseUid = $request->attributes->get('firebase_uid');

        if (!$firebaseUid) {
            return response()->json(['error' => 'Firebase UID not found'], 401);
        }

        $user = User::where('firebase_uid', $firebaseUid)->first();

        if (!$user) {
            return response()->json(['error' => 'User not found. Please register first.'], 404);
        }

        return response()->json($user);
    }

    // POST /api/profile - Create or Update
    public function createOrUpdate(Request $request)
    {
        $firebaseUid = $request->attributes->get('firebase_uid');
        $firebaseEmail = $request->attributes->get('firebase_email');
        $firebaseName = $request->attributes->get('firebase_name');

        \Log::info('Profile Create/Update Request:', [
            'firebase_uid' => $firebaseUid,
            'firebase_email' => $firebaseEmail,
            'firebase_name' => $firebaseName,
            'request_data' => $request->all()
        ]);

        if (!$firebaseUid) {
            return response()->json(['error' => 'Firebase UID not found'], 401);
        }

        // Ambil data dari request body (prioritas) atau dari token
        $name = $request->input('name') ?? $firebaseName ?? 'User Baru';
        $email = $request->input('email') ?? $firebaseEmail ?? $firebaseUid . '@firebase.user';

        $user = User::updateOrCreate(
            ['firebase_uid' => $firebaseUid],
            [
                'name'  => $name,
                'email' => $email,
                'password' => bcrypt(uniqid()), // Random password karena pakai Firebase auth
            ]
        );

        \Log::info('User Created/Updated:', $user->toArray());

        return response()->json($user, 201);
    }

    // PUT /api/profile
    public function update(Request $request)
    {
        $firebaseUid = $request->attributes->get('firebase_uid');

        $user = User::where('firebase_uid', $firebaseUid)->firstOrFail();

        $user->update($request->only('name', 'bio', 'photo'));

        return response()->json($user);
    }

    // DELETE /api/profile
    public function destroy(Request $request)
    {
        $firebaseUid = $request->attributes->get('firebase_uid');

        if (!$firebaseUid) {
            return response()->json(['error' => 'Firebase UID not found'], 401);
        }

        $user = User::where('firebase_uid', $firebaseUid)->first();

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        // Hapus user dari database
        $user->delete();

        \Log::info('User Deleted:', [
            'firebase_uid' => $firebaseUid,
            'email' => $user->email,
            'name' => $user->name
        ]);

        return response()->json([
            'message' => 'Profile deleted successfully',
            'firebase_uid' => $firebaseUid
        ], 200);
    }
}
