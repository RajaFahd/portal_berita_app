<?php

namespace App\Http\Middleware;

use Closure;
use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Http;

class FirebaseAuth
{
    public function handle($request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['error' => 'Missing token'], 401);
        }

        try {
            // Ambil public keys dari Firebase (URL yang benar)
            $response = Http::get('https://www.googleapis.com/robot/v1/metadata/x509/securetoken@system.gserviceaccount.com');
            
            if (!$response->successful()) {
                \Log::error('Failed to fetch Firebase public keys');
                return response()->json(['error' => 'Failed to validate token'], 401);
            }

            $publicKeys = $response->json();
            
            // Decode JWT header untuk mendapatkan kid
            $tks = explode('.', $token);
            if (count($tks) != 3) {
                return response()->json(['error' => 'Invalid token format'], 401);
            }
            
            $headb64 = $tks[0];
            $header = json_decode(JWT::urlsafeB64Decode($headb64), true);
            
            if (!isset($header['kid'])) {
                return response()->json(['error' => 'Invalid token header'], 401);
            }
            
            $kid = $header['kid'];
            
            if (!isset($publicKeys[$kid])) {
                return response()->json(['error' => 'Invalid token key ID'], 401);
            }
            
            // Decode token menggunakan public key yang sesuai
            $publicKey = $publicKeys[$kid];
            $decoded = JWT::decode($token, new Key($publicKey, 'RS256'));
            
            $uid = $decoded->sub ?? $decoded->user_id;
            $email = $decoded->email ?? null;
            $name = $decoded->name ?? null;
            
            // Log untuk debugging
            \Log::info('Firebase Token Decoded:', [
                'uid' => $uid,
                'email' => $email,
                'name' => $name,
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Firebase Token Error: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid token: ' . $e->getMessage()], 401);
        }

        $request->attributes->add([
            'firebase_uid' => $uid,
            'firebase_email' => $email,
            'firebase_name' => $name,
        ]);
        
        return $next($request);
    }
}
