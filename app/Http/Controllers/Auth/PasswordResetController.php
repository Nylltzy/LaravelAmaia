<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetWithCodeRequest;
use App\Http\Requests\Auth\SendResetCodeRequest;
use App\Http\Requests\Auth\VerifyResetCodeRequest;
use App\Mail\PasswordResetCodeMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function sendCode(SendResetCodeRequest $request): JsonResponse
    {
        $email = $request->validated('email');
        $throttleSeconds = config('auth.passwords.users.throttle', 60);

        $recent = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->where('created_at', '>=', Carbon::now()->subSeconds($throttleSeconds))
            ->exists();

        if ($recent) {
            return response()->json([
                'message' => 'A reset code was recently sent. Please wait before requesting another.',
            ], 429);
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => Hash::make($code),
                'created_at' => Carbon::now(),
            ]
        );

        $expires = config('auth.passwords.users.expire', 60);

        Mail::to($email)->send(new PasswordResetCodeMail($code, $expires));

        return response()->json([
            'message' => 'Reset code sent to email.',
            'expires_in_minutes' => $expires,
        ]);
    }

    public function verifyCode(VerifyResetCodeRequest $request): JsonResponse
    {
        $email = $request->validated('email');
        $code = $request->validated('code');

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();
        if (! $record || ! Hash::check($code, $record->token)) {
            return response()->json(['message' => 'Invalid code or email.'], 422);
        }

        $expires = config('auth.passwords.users.expire', 60);
        if (Carbon::parse($record->created_at)->addMinutes($expires)->isPast()) {
            return response()->json(['message' => 'Reset code has expired. Please request a new one.'], 422);
        }

        return response()->json(['message' => 'Code verified.']);
    }

    public function resetWithCode(ResetWithCodeRequest $request): JsonResponse
    {
        $email = $request->validated('email');
        $code = $request->validated('code');

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();
        if (! $record || ! Hash::check($code, $record->token)) {
            return response()->json(['message' => 'Invalid code or email.'], 422);
        }

        $expires = config('auth.passwords.users.expire', 60);
        if (Carbon::parse($record->created_at)->addMinutes($expires)->isPast()) {
            return response()->json(['message' => 'Verification code has expired. Please request a new one.'], 422);
        }

        $user = User::query()->where('email', $email)->first();
        if (! $user) {
            return response()->json(['message' => 'Invalid code or email.'], 422);
        }

        $user->forceFill([
            'password' => Hash::make($request->validated('password')),
            'remember_token' => Str::random(60),
        ])->save();

        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return response()->json(['message' => 'Password has been reset successfully.']);
    }
}
