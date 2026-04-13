<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdminAccountRequest;
use App\Http\Requests\UpdateAdminEmailRequest;
use App\Http\Requests\UpdateAdminPasswordRequest;
use App\Http\Requests\VerifyEmailChangeRequest;
use App\Mail\EmailChangeCodeMail;
use App\Models\EmailChangeToken;
use App\Models\User;
use App\Support\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        $admin = $request->user();
        $pendingEmailChange = null;
        $adminAccounts = User::orderBy('name')->get();

        if ($admin) {
            $pendingEmailChange = EmailChangeToken::query()
                ->where('user_id', $admin->id)
                ->latest('created_at')
                ->first();
        }

        return view('settings', [
            'admin' => $admin,
            'adminAccounts' => $adminAccounts,
            'pendingEmailChange' => $pendingEmailChange,
        ]);
    }

    public function updateEmail(UpdateAdminEmailRequest $request): RedirectResponse
    {
        $admin = $request->user();

        if (! $admin) {
            return redirect()
                ->route('settings.index')
                ->withErrors(['email' => 'Admin account not found.']);
        }

        $newEmail = $request->validated('email');

        if ($newEmail === $admin->email) {
            return redirect()
                ->route('settings.index')
                ->with('email_success', 'That email address is already on file.');
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expires = config('auth.passwords.users.expire', 60);

        EmailChangeToken::updateOrCreate(
            ['user_id' => $admin->id],
            [
                'new_email' => $newEmail,
                'token' => Hash::make($code),
                'created_at' => now(),
            ]
        );

        Mail::to($newEmail)->send(new EmailChangeCodeMail($code, $expires));

        return redirect()
            ->route('settings.index')
            ->with('email_verification_sent', 'A verification code has been sent to '.$newEmail.'.');
    }

    public function verifyEmailChange(VerifyEmailChangeRequest $request): RedirectResponse
    {
        $admin = $request->user();

        if (! $admin) {
            return redirect()
                ->route('settings.index')
                ->withErrors(['code' => 'Admin account not found.']);
        }

        $pendingEmailChange = EmailChangeToken::query()
            ->where('user_id', $admin->id)
            ->first();

        if (! $pendingEmailChange) {
            return redirect()
                ->route('settings.index')
                ->withErrors(['code' => 'No pending email change was found.']);
        }

        if (! Hash::check($request->validated('code'), $pendingEmailChange->token)) {
            return redirect()
                ->route('settings.index')
                ->withErrors(['code' => 'The verification code is invalid.']);
        }

        $expires = config('auth.passwords.users.expire', 60);
        if (Carbon::parse($pendingEmailChange->created_at)->addMinutes($expires)->isPast()) {
            $pendingEmailChange->delete();

            return redirect()
                ->route('settings.index')
                ->withErrors(['code' => 'The verification code has expired. Please request a new one.']);
        }

        $previousEmail = $admin->email;
        $admin->email = $pendingEmailChange->new_email;
        $admin->email_verified_at = now();
        $admin->save();

        $pendingEmailChange->delete();

        ActivityLogger::log(
            'settings_email_updated',
            'Admin email updated',
            sprintf('Email changed from %s to %s.', $previousEmail, $admin->email),
            $admin,
            $admin
        );

        return redirect()
            ->route('settings.index')
            ->with('email_success', 'Admin email updated successfully.');
    }

    public function storeAdmin(StoreAdminAccountRequest $request): RedirectResponse
    {
        $admin = $request->user();

        if (! $admin || ! $admin->isSuperAdmin()) {
            return redirect()
                ->route('settings.index')
                ->withErrors(['admin' => 'Only super admins can create admin accounts.']);
        }

        $data = $request->validated();
        $newAdmin = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'],
            'email_verified_at' => now(),
        ]);

        ActivityLogger::log(
            'settings_admin_created',
            'Admin account created',
            sprintf('%s created admin account %s (%s).', $admin->name, $newAdmin->name, $newAdmin->email),
            $admin,
            $newAdmin
        );

        return redirect()
            ->route('settings.index')
            ->with('admin_success', 'Admin account created successfully.');
    }

    public function destroyAdmin(Request $request, User $admin): RedirectResponse
    {
        $currentUser = $request->user();

        if (! $currentUser || ! $currentUser->isSuperAdmin()) {
            return redirect()
                ->route('settings.index')
                ->withErrors(['admin' => 'Only super admins can delete admin accounts.']);
        }

        if ($currentUser->id === $admin->id) {
            return redirect()
                ->route('settings.index')
                ->withErrors(['admin' => 'You cannot delete your own account.']);
        }

        if (User::where('role', 'super_admin')->count() <= 1 && $admin->isSuperAdmin()) {
            return redirect()
                ->route('settings.index')
                ->withErrors(['admin' => 'At least one super admin account must remain.']);
        }

        $admin->delete();

        ActivityLogger::log(
            'settings_admin_deleted',
            'Admin account deleted',
            sprintf('%s deleted admin account %s (%s).', $currentUser->name, $admin->name, $admin->email),
            $currentUser,
            $admin
        );

        return redirect()
            ->route('settings.index')
            ->with('admin_success', 'Admin account deleted successfully.');
    }

    public function updatePassword(UpdateAdminPasswordRequest $request): RedirectResponse
    {
        $admin = $request->user();

        if (! $admin) {
            return redirect()
                ->route('settings.index')
                ->withErrors(['password' => 'Admin account not found.']);
        }

        $admin->password = Hash::make($request->validated('password'));
        $admin->save();

        ActivityLogger::log(
            'settings_password_updated',
            'Admin password updated',
            sprintf('%s updated the account password.', $admin->name),
            $admin,
            $admin
        );

        return redirect()
            ->route('settings.index')
            ->with('password_success', 'Admin password updated successfully.');
    }
}
