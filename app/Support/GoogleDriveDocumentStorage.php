<?php

namespace App\Support;

use Illuminate\Http\Client\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GoogleDriveDocumentStorage
{
    private const Scope = 'https://www.googleapis.com/auth/drive.file';

    /**
     * @return array{id: string, name?: string, mimeType?: string, size?: string}
     */
    public function store(UploadedFile $file, string $filename, ?string $parentFolderId = null): array
    {
        $contents = file_get_contents($file->getRealPath());
        if ($contents === false) {
            throw new RuntimeException('Unable to read the uploaded document.');
        }

        return $this->uploadFromContents(
            $contents,
            $filename,
            $file->getMimeType() ?: 'application/octet-stream',
            $parentFolderId
        );
    }

    /**
     * @return array{id: string, name?: string, mimeType?: string, size?: string}
     */
    public function storeFromPath(string $path, string $filename, ?string $mimeType = null, ?string $parentFolderId = null): array
    {
        $contents = file_get_contents($path);
        if ($contents === false) {
            throw new RuntimeException(sprintf('Unable to read local file at path "%s".', $path));
        }

        return $this->uploadFromContents(
            $contents,
            $filename,
            $mimeType ?: 'application/octet-stream',
            $parentFolderId
        );
    }

    public function ensureResidentFolder(string $tower, string $residentName, string $unitNumber, string $residentType): string
    {
        $folderName = $this->sanitizeFolderName(sprintf(
            '%s-%s-%s-%s',
            trim($tower),
            trim($residentName),
            trim($unitNumber),
            trim($residentType)
        ));

        return $this->ensureFolder($folderName, $this->folderId());
    }

    public function ensureFolder(string $folderName, ?string $parentFolderId = null): string
    {
        $existingFolderId = $this->findFolderIdByName($folderName, $parentFolderId);
        if ($existingFolderId !== null) {
            return $existingFolderId;
        }

        $metadata = [
            'name' => $folderName,
            'mimeType' => 'application/vnd.google-apps.folder',
        ];

        if (is_string($parentFolderId) && $parentFolderId !== '') {
            $metadata['parents'] = [$parentFolderId];
        }

        $response = Http::withToken($this->accessToken())
            ->send('POST', 'https://www.googleapis.com/drive/v3/files?supportsAllDrives=true&fields=id,name', [
                'json' => $metadata,
            ]);

        $this->throwIfFailed($response, 'create folder in Google Drive');

        $folderId = $response->json('id');
        if (! is_string($folderId) || $folderId === '') {
            throw new RuntimeException('Google Drive did not return a folder id.');
        }

        return $folderId;
    }

    public function get(string $fileId): string
    {
        $response = Http::withToken($this->accessToken())
            ->get(sprintf('https://www.googleapis.com/drive/v3/files/%s', $fileId), [
                'alt' => 'media',
                'supportsAllDrives' => 'true',
            ]);

        $this->throwIfFailed($response, 'download file from Google Drive');

        return $response->body();
    }

    public function delete(string $fileId): void
    {
        $response = Http::withToken($this->accessToken())
            ->delete(sprintf('https://www.googleapis.com/drive/v3/files/%s?supportsAllDrives=true', $fileId));

        if ($response->failed() && $response->status() !== 404) {
            $this->throwIfFailed($response, 'delete file from Google Drive');
        }
    }

    /**
     * @return array{id: string, name?: string, mimeType?: string, size?: string}
     */
    private function uploadFromContents(string $contents, string $filename, string $mimeType, ?string $parentFolderId = null): array
    {
        $metadata = ['name' => $filename];
        if (is_string($parentFolderId) && $parentFolderId !== '') {
            $metadata['parents'] = [$parentFolderId];
        }

        $sessionResponse = Http::withToken($this->accessToken())
            ->withHeaders([
                'X-Upload-Content-Type' => $mimeType,
                'X-Upload-Content-Length' => (string) strlen($contents),
            ])
            ->send('POST', 'https://www.googleapis.com/upload/drive/v3/files?uploadType=resumable&supportsAllDrives=true&fields=id,name,mimeType,size', [
                'json' => $metadata,
            ]);

        $this->throwIfFailed($sessionResponse, 'start Google Drive upload session');

        $uploadUrl = $sessionResponse->header('Location');
        if (! is_string($uploadUrl) || $uploadUrl === '') {
            throw new RuntimeException('Google Drive did not return an upload session URL.');
        }

        $response = Http::withToken($this->accessToken())
            ->withBody($contents, $mimeType)
            ->send('PUT', $uploadUrl);

        $this->throwIfFailed($response, 'upload file to Google Drive');

        return $response->json();
    }

    private function findFolderIdByName(string $folderName, ?string $parentFolderId = null): ?string
    {
        $safeName = str_replace("'", "\\'", $folderName);
        $queryParts = [
            "mimeType = 'application/vnd.google-apps.folder'",
            "name = '{$safeName}'",
            'trashed = false',
        ];

        if (is_string($parentFolderId) && $parentFolderId !== '') {
            $safeParent = str_replace("'", "\\'", $parentFolderId);
            $queryParts[] = "'{$safeParent}' in parents";
        }

        $response = Http::withToken($this->accessToken())
            ->get('https://www.googleapis.com/drive/v3/files', [
                'q' => implode(' and ', $queryParts),
                'fields' => 'files(id,name)',
                'spaces' => 'drive',
                'pageSize' => 1,
                'supportsAllDrives' => 'true',
                'includeItemsFromAllDrives' => 'true',
            ]);

        $this->throwIfFailed($response, 'search folder in Google Drive');

        $folderId = data_get($response->json(), 'files.0.id');

        return is_string($folderId) && $folderId !== '' ? $folderId : null;
    }

    private function accessToken(): string
    {
        return Cache::remember('google_drive_document_access_token', now()->addMinutes(50), function (): string {
            if ($this->hasOAuthRefreshToken()) {
                return $this->accessTokenFromRefreshToken();
            }

            if ($this->hasServiceAccountCredentials()) {
                return $this->accessTokenFromServiceAccount();
            }

            throw new RuntimeException('Google Drive authentication is not configured. Please configure either an OAuth refresh token or service account credentials.');
        });
    }

    private function hasServiceAccountCredentials(): bool
    {
        $rawJson = config('services.google_drive.credentials_json');
        $path = config('services.google_drive.credentials');

        return (is_string($rawJson) && $rawJson !== '') || (is_string($path) && $path !== '' && file_exists($this->credentialsPath($path)));
    }

    private function accessTokenFromServiceAccount(): string
    {
        $credentials = $this->credentials();
        $issuedAt = time();

        $jwt = $this->base64UrlEncode(json_encode([
            'alg' => 'RS256',
            'typ' => 'JWT',
        ], JSON_THROW_ON_ERROR)).'.'.$this->base64UrlEncode(json_encode([
            'iss' => $credentials['client_email'],
            'scope' => self::Scope,
            'aud' => $credentials['token_uri'],
            'iat' => $issuedAt,
            'exp' => $issuedAt + 3600,
        ], JSON_THROW_ON_ERROR));

        if (! openssl_sign($jwt, $signature, $credentials['private_key'], OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('Unable to sign the Google Drive authentication request.');
        }

        $assertion = $jwt.'.'.$this->base64UrlEncode($signature);

        $response = Http::asForm()->post($credentials['token_uri'], [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $assertion,
        ]);

        $this->throwIfFailed($response, 'authenticate with Google Drive');

        $token = $response->json('access_token');
        if (! is_string($token) || $token === '') {
            throw new RuntimeException('Google Drive did not return an access token.');
        }

        return $token;
    }

    public function authorizationUrl(string $redirectUri, string $state): string
    {
        $clientId = config('services.google_drive.client_id');
        if (! is_string($clientId) || $clientId === '') {
            throw new RuntimeException('Google Drive OAuth client id is not configured.');
        }

        return 'https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => self::Scope,
            'access_type' => 'offline',
            'prompt' => 'consent',
            'state' => $state,
        ], '', '&', PHP_QUERY_RFC3986);
    }

    /**
     * @return array{refresh_token?: string, access_token?: string, expires_in?: int, token_type?: string, scope?: string}
     */
    public function exchangeAuthorizationCode(string $code, string $redirectUri): array
    {
        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => $this->oauthClientId(),
            'client_secret' => $this->oauthClientSecret(),
            'redirect_uri' => $redirectUri,
            'grant_type' => 'authorization_code',
        ]);

        $this->throwIfFailed($response, 'exchange Google Drive authorization code');

        return $response->json();
    }

    private function accessTokenFromRefreshToken(): string
    {
        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => $this->oauthClientId(),
            'client_secret' => $this->oauthClientSecret(),
            'refresh_token' => $this->oauthRefreshToken(),
            'grant_type' => 'refresh_token',
        ]);

        $this->throwIfFailed($response, 'refresh Google Drive access token');

        $token = $response->json('access_token');
        if (! is_string($token) || $token === '') {
            throw new RuntimeException('Google Drive did not return an access token.');
        }

        return $token;
    }

    private function hasOAuthRefreshToken(): bool
    {
        return $this->configuredString('refresh_token') !== null;
    }

    private function oauthClientId(): string
    {
        return $this->requiredConfiguredString('client_id', 'Google Drive OAuth client id is not configured.');
    }

    private function oauthClientSecret(): string
    {
        return $this->requiredConfiguredString('client_secret', 'Google Drive OAuth client secret is not configured.');
    }

    private function oauthRefreshToken(): string
    {
        return $this->requiredConfiguredString('refresh_token', 'Google Drive OAuth refresh token is not configured.');
    }

    /**
     * @return array{client_email: string, private_key: string, token_uri: string}
     */
    private function credentials(): array
    {
        $rawJson = config('services.google_drive.credentials_json');
        $path = config('services.google_drive.credentials');

        if (is_string($rawJson) && $rawJson !== '') {
            $credentials = json_decode($rawJson, true, flags: JSON_THROW_ON_ERROR);
        } elseif (is_string($path) && $path !== '' && file_exists($this->credentialsPath($path))) {
            $contents = file_get_contents($this->credentialsPath($path));
            if ($contents === false) {
                throw new RuntimeException('Unable to read Google Drive service account credentials.');
            }

            $credentials = json_decode($contents, true, flags: JSON_THROW_ON_ERROR);
        } else {
            throw new RuntimeException('Google Drive service account credentials are not configured.');
        }

        foreach (['client_email', 'private_key', 'token_uri'] as $key) {
            if (! isset($credentials[$key]) || ! is_string($credentials[$key]) || $credentials[$key] === '') {
                throw new RuntimeException(sprintf('Google Drive credentials are missing "%s".', $key));
            }
        }

        return $credentials;
    }

    private function folderId(): ?string
    {
        return $this->configuredString('folder_id');
    }

    private function configuredString(string $key): ?string
    {
        $value = config("services.google_drive.{$key}");

        return is_string($value) && $value !== '' ? $value : null;
    }

    private function requiredConfiguredString(string $key, string $message): string
    {
        $value = $this->configuredString($key);
        if ($value === null) {
            throw new RuntimeException($message);
        }

        return $value;
    }

    private function sanitizeFolderName(string $value): string
    {
        $sanitized = preg_replace('/[\\x00-\\x1F\\\\\\/:"*?<>|]+/u', ' ', $value);
        $sanitized = trim((string) preg_replace('/\s+/', ' ', (string) $sanitized), " -\t\n\r\0\x0B");

        return $sanitized !== '' ? $sanitized : 'Unknown Resident Folder';
    }

    private function credentialsPath(string $path): string
    {
        if (str_contains($path, ':') || str_starts_with($path, DIRECTORY_SEPARATOR)) {
            return $path;
        }

        return base_path($path);
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function throwIfFailed(Response $response, string $action): void
    {
        if ($response->successful()) {
            return;
        }

        $errorMessage = $response->json('error.message');
        if (! is_string($errorMessage) || $errorMessage === '') {
            $errorMessage = trim($response->body());
        }

        throw new RuntimeException(sprintf(
            'Unable to %s. Google Drive responded with HTTP %d. %s',
            $action,
            $response->status(),
            $errorMessage
        ));
    }
}
