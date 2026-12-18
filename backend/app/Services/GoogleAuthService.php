<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GoogleAuthService
{
    /**
     * Verify a Google ID token or access token and return normalized user claims.
     *
     * @return array{google_id: string, email: string, name: string, avatar: ?string, email_verified: bool}
     */
    public function verifyToken(?string $idToken, ?string $accessToken = null): array
    {
        if (! empty($idToken)) {
            return $this->verifyIdToken($idToken);
        }

        if (! empty($accessToken)) {
            return $this->verifyAccessToken($accessToken);
        }

        throw new RuntimeException('Token Google tidak ditemukan.');
    }

    /**
     * Verify a Google ID token via Google's tokeninfo endpoint.
     */
    public function verifyIdToken(string $idToken): array
    {
        $response = Http::timeout(10)->get('https://oauth2.googleapis.com/tokeninfo', [
            'id_token' => $idToken,
        ]);

        if (! $response->successful()) {
            throw new RuntimeException('ID Token Google tidak valid atau sudah kedaluwarsa.');
        }

        $payload = $response->json();
        $this->assertAllowedAudience($payload['aud'] ?? null);

        $emailVerified = filter_var($payload['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);
        if (! $emailVerified || empty($payload['email']) || empty($payload['sub'])) {
            throw new RuntimeException('Akun Google harus memiliki email yang terverifikasi.');
        }

        return [
            'google_id' => (string) $payload['sub'],
            'email' => (string) $payload['email'],
            'name' => (string) ($payload['name'] ?? explode('@', $payload['email'])[0]),
            'avatar' => $payload['picture'] ?? null,
            'email_verified' => true,
        ];
    }

    /**
     * Verify a Google OAuth access token via tokeninfo and userinfo endpoints.
     */
    public function verifyAccessToken(string $accessToken): array
    {
        $tokenInfo = Http::timeout(10)->get('https://oauth2.googleapis.com/tokeninfo', [
            'access_token' => $accessToken,
        ]);

        if (! $tokenInfo->successful()) {
            throw new RuntimeException('Access Token Google tidak valid atau sudah kedaluwarsa.');
        }

        $tokenPayload = $tokenInfo->json();
        $this->assertAllowedAudience($tokenPayload['aud'] ?? ($tokenPayload['azp'] ?? null));

        $userInfo = Http::timeout(10)
            ->withToken($accessToken)
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        if (! $userInfo->successful()) {
            throw new RuntimeException('Gagal mengambil profil pengguna dari Google.');
        }

        $profile = $userInfo->json();
        $emailVerified = filter_var($profile['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);
        if (! $emailVerified || empty($profile['email']) || empty($profile['sub'])) {
            throw new RuntimeException('Akun Google harus memiliki email yang terverifikasi.');
        }

        return [
            'google_id' => (string) $profile['sub'],
            'email' => (string) $profile['email'],
            'name' => (string) ($profile['name'] ?? explode('@', $profile['email'])[0]),
            'avatar' => $profile['picture'] ?? null,
            'email_verified' => true,
        ];
    }

    /**
     * Find an existing user by Google ID or verified email, or create a new participant.
     */
    public function findOrCreateUser(
        string $googleId,
        string $email,
        string $name,
        ?string $avatar = null,
        bool $emailVerified = true
    ): User {
        $user = User::where('google_id', $googleId)->first();

        if ($user) {
            $user->update([
                'name' => $user->name ?: $name,
                'avatar' => $avatar ?? $user->avatar,
                'email_verified_at' => $user->email_verified_at ?? ($emailVerified ? now() : null),
            ]);

            return $user;
        }

        if (! $emailVerified) {
            throw new RuntimeException('Email Google belum terverifikasi sehingga tidak dapat ditautkan.');
        }

        $existingByEmail = User::where('email', $email)->first();
        if ($existingByEmail) {
            $existingByEmail->update([
                'google_id' => $googleId,
                'avatar' => $avatar ?? $existingByEmail->avatar,
                'email_verified_at' => $existingByEmail->email_verified_at ?? now(),
            ]);

            return $existingByEmail;
        }

        return User::create([
            'name' => $name,
            'email' => $email,
            'google_id' => $googleId,
            'avatar' => $avatar,
            'role' => 'participant',
            'email_verified_at' => now(),
            'password' => null,
        ]);
    }

    /**
     * Ensure the token audience matches at least one configured Google Client ID when set.
     */
    protected function assertAllowedAudience(?string $audience): void
    {
        $configuredIds = array_filter(array_map(
            'trim',
            explode(',', (string) config('services.google.allowed_client_ids', ''))
        ));

        $primaryId = trim((string) config('services.google.client_id', ''));
        if ($primaryId !== '') {
            $configuredIds[] = $primaryId;
        }

        $configuredIds = array_unique($configuredIds);
        if (empty($configuredIds)) {
            return;
        }

        if (empty($audience) || ! in_array($audience, $configuredIds, true)) {
            throw new RuntimeException('Client ID Google tidak sesuai dengan konfigurasi server.');
        }
    }
}
