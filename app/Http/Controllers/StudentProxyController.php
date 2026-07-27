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
     * Sesuai Postman Collection: POST /api/login dengan payload JSON {"role": "siswa", "id": "...", "password": "..."}
     */
    public function login(Request $request)
    {
        $role = $request->input('role', 'siswa');
        $id = (string) ($request->input('id') ?? $request->input('username'));
        $password = (string) $request->input('password', '');

        $payload = [
            'role' => $role,
            'id' => $id,
            'password' => $password,
        ];

        try {
            // Utama: POST /api/login (sesuai Postman collection)
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
            ->withoutVerifying()
            ->post($this->baseUrl . '/login', $payload);

            if ($response->json() !== null) {
                return response()->json($response->json(), $response->status());
            }

            // Fallback: POST /api/mobile/login jika /login merespon non-JSON
            $responseMobile = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
            ->withoutVerifying()
            ->post($this->baseUrl . '/mobile/login', $payload);

            if ($responseMobile->json() !== null) {
                return response()->json($responseMobile->json(), $responseMobile->status());
            }

            return response()->json([
                'success' => false,
                'message' => 'Server API mengembalikan respon non-JSON (Status: ' . $response->status() . ').'
            ], $response->status() >= 400 ? $response->status() : 500);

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
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' + $token,
            ])
            ->withoutVerifying()
            ->get($this->baseUrl . '/mobile/siswa/profil');

            if ($response->json() !== null) {
                return response()->json($response->json(), $response->status());
            }

            return response()->json(['success' => false, 'message' => 'Gagal membaca profil dari API.'], 500);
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
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $token,
            ])
            ->withoutVerifying()
            ->post($this->baseUrl . '/mobile/siswa/profil', $request->all());

            if ($response->json() !== null) {
                return response()->json($response->json(), $response->status());
            }

            return response()->json(['success' => false, 'message' => 'Gagal menyimpan profil ke API.'], 500);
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
            return response()->json(['success' => false, 'message' => 'File foto tidak ditemukan.'], 422);
        }

        try {
            $file = $request->file('foto');
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $token,
            ])
            ->withoutVerifying()
            ->attach('foto', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
            ->post($this->baseUrl . '/mobile/siswa/foto');

            if ($response->json() !== null) {
                return response()->json($response->json(), $response->status());
            }

            return response()->json(['success' => false, 'message' => 'Gagal mengunggah foto ke API.'], 500);
        } catch (\Exception $e) {
            Log::error('Proxy Upload Photo Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengunggah foto: ' . $e->getMessage()
            ], 500);
        }
    }
}
