<?php

namespace App\Http\Controllers;

use App\Support\GoogleDriveDocumentStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use RuntimeException;

class GoogleDriveOAuthController extends Controller
{
    public function __construct(private GoogleDriveDocumentStorage $googleDriveDocumentStorage) {}

    public function redirect(Request $request): RedirectResponse
    {
        $state = Str::random(40);
        $request->session()->put('google_drive_oauth_state', $state);

        $redirectUri = rtrim(config('app.url'), '/').route('google-drive.oauth.callback', [], false);

        return redirect()->away($this->googleDriveDocumentStorage->authorizationUrl(
            $redirectUri,
            $state
        ));
    }

    public function callback(Request $request): Response
    {
        abort_unless(
            hash_equals((string) $request->session()->pull('google_drive_oauth_state'), (string) $request->query('state')),
            403
        );

        $code = $request->query('code');
        if (! is_string($code) || $code === '') {
            throw new RuntimeException('Google did not return an authorization code.');
        }

        $tokens = $this->googleDriveDocumentStorage->exchangeAuthorizationCode(
            $code,
            route('google-drive.oauth.callback')
        );

        $refreshToken = $tokens['refresh_token'] ?? null;
        if (! is_string($refreshToken) || $refreshToken === '') {
            return response(
                'Google did not return a refresh token. Remove this app from your Google Account permissions, then try again.',
                422
            );
        }

        return response($this->tokenResponse($refreshToken), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    private function tokenResponse(string $refreshToken): string
    {
        return <<<TEXT
Google Drive OAuth is connected.

Add this to your .env file:

GOOGLE_DRIVE_REFRESH_TOKEN={$refreshToken}

Then run:

php artisan config:clear

TEXT;
    }
}
