<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class StudentProxyController extends Controller
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(env('SMARTSCHOOL_API_URL', 'https://smartschoolv3-rev1-4grcx8.siswamusaba.my.id'), '/') . '/api';
    }


    /**
     * Proxy Login Request
     */
    public function login(Request $request)
    {
        $role = $request->input('role', 'siswa');
        $id = $request->input('id') ?? $request->input('username');
        $password = $request->input('password', '');

        // 1. Coba endpoint /mobile/login (API utama mobile/siswa)
        $mobilePayload = [
            'role' => $role,
            'id' => $id,
            'password' => $password,
        ];

        try {
            $response = Http::acceptJson()
                ->withoutVerifying()
                ->post($this->baseUrl . '/mobile/login', $mobilePayload);

            if ($response->successful() && isset($response->json()['token'])) {
                return response()->json($response->json(), 200);
            }

            // Jika mobile login melempar respon JSON khusus
            if ($response->json() !== null && isset($response->json()['message'])) {
                $mobileData = $response->json();
                // Jika errornya bukan karena format payload (misal password salah)
                if (!isset($mobileData['errors'])) {
                    return response()->json($mobileData, $response->status());
                }
            }

            // 2. Fallback ke /auth/login (Web/Unified login)
            $authPayload = [
                'username' => $id,
                'password' => $password,
            ];
            $responseAuth = Http::acceptJson()
                ->withoutVerifying()
                ->post($this->baseUrl . '/auth/login', $authPayload);

            if ($responseAuth->json() !== null) {
                return response()->json($responseAuth->json(), $responseAuth->status());
            }

            // 3. Fallback ke /login
            $responseUnified = Http::acceptJson()
                ->withoutVerifying()
                ->post($this->baseUrl . '/login', $mobilePayload);

            if ($responseUnified->json() !== null) {
                return response()->json($responseUnified->json(), $responseUnified->status());
            }

            return response()->json([
                'success' => false,
                'message' => 'Server API mengembalikan respon non-JSON (Status: ' . $response->status() . ').'
            ], 500);

        } catch (\Exception $e) {
            Log::error('Proxy Login Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal terhubung ke Server API SmartSchool: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get Student Profile
     */
    public function getProfile(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return response()->json(['success' => false, 'message' => 'Token otentikasi tidak ditemukan.'], 401);
        }

        try {
            $response = Http::acceptJson()
                ->withToken($token)
                ->withoutVerifying()
                ->get($this->baseUrl . '/mobile/siswa/profil');

            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            Log::error('Proxy Get Profile Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data profil: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update Student Profile
     */
    public function updateProfile(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return response()->json(['success' => false, 'message' => 'Token otentikasi tidak ditemukan.'], 401);
        }

        try {
            $response = Http::acceptJson()
                ->withToken($token)
                ->withoutVerifying()
                ->post($this->baseUrl . '/mobile/siswa/profil', $request->all());

            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            Log::error('Proxy Update Profile Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data profil: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload Photo
     */
    public function uploadPhoto(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return response()->json(['success' => false, 'message' => 'Token otentikasi tidak ditemukan.'], 401);
        }

        if (!$request->hasFile('foto')) {
            return response()->json(['success' => false, 'message' => 'File foto wajib diunggah.'], 422);
        }

        try {
            $file = $request->file('foto');
            $response = Http::acceptJson()
                ->withToken($token)
                ->withoutVerifying()
                ->attach('foto', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
                ->post($this->baseUrl . '/mobile/siswa/foto');

            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            Log::error('Proxy Upload Photo Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengunggah foto profil: ' . $e->getMessage()
            ], 500);
        }
    }
}
