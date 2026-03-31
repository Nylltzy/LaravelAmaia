<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAdminEmailRequest;
use App\Http\Requests\UpdateAdminPasswordRequest;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        $admin = $request->user();

        return view('settings', ['admin' => $admin]);
    }

    public function updateEmail(UpdateAdminEmailRequest $request): RedirectResponse
    {
        $admin = $request->user();
        $previousEmail = $admin?->email;

        if (! $admin) {
            return redirect()
                ->route('settings.index')
                ->withErrors(['email' => 'Admin account not found.']);
        }

        $admin->email = $request->validated('email');
        $admin->save();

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
