<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAdminEmailRequest;
use App\Http\Requests\UpdateAdminPasswordRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        $admin = User::query()->first();

        return view('settings', ['admin' => $admin]);
    }

    public function updateEmail(UpdateAdminEmailRequest $request): RedirectResponse
    {
        $admin = User::query()->first();

        if (! $admin) {
            return redirect()
                ->route('settings.index')
                ->withErrors(['email' => 'Admin account not found.']);
        }

        $admin->email = $request->validated('email');
        $admin->save();

        return redirect()
            ->route('settings.index')
            ->with('email_success', 'Admin email updated successfully.');
    }

    public function updatePassword(UpdateAdminPasswordRequest $request): RedirectResponse
    {
        $admin = User::query()->first();

        if (! $admin) {
            return redirect()
                ->route('settings.index')
                ->withErrors(['password' => 'Admin account not found.']);
        }

        $admin->password = $request->validated('password');
        $admin->save();

        return redirect()
            ->route('settings.index')
            ->with('password_success', 'Admin password updated successfully.');
    }
}
