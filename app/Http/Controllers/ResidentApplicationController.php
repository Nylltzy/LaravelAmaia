<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\OwnerController;
use App\Http\Controllers\Api\TenantController;
use App\Http\Requests\ResidentApplicationRequest;
use App\Models\AppNotification;
use App\Models\Owner;
use App\Models\ResidentApplication;
use App\Models\Tenant;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ResidentApplicationController extends Controller
{
    public function create(string $type): View
    {
        abort_unless(in_array($type, ['tenant', 'owner'], true), 404);

        return view('applications.create', [
            'type' => $type,
            'applicationType' => $type,
            'tenantFormAction' => route('applications.store'),
            'ownerFormAction' => route('applications.store'),
        ]);
    }

    public function store(ResidentApplicationRequest $request): JsonResponse
    {
        $data = $request->validated();
        $type = $data['type'];
        unset($data['type']);

        $application = ResidentApplication::query()->create([
            'type' => $type,
            'status' => 'pending',
            'applicant_name' => $this->applicantName($data),
            'tower' => $data['tower'] ?? null,
            'unit' => $data['unit'] ?? null,
            'payload' => $data,
        ]);

        $this->notifyAdmins($application);

        return response()->json([
            'message' => 'Your application was sent for admin review.',
            'applicationId' => $application->id,
        ], 201);
    }

    public function show(ResidentApplication $application): View
    {
        return view('applications.show', [
            'application' => $application,
            'fields' => $this->reviewFields($application->payload ?? []),
        ]);
    }

    public function accept(Request $request, ResidentApplication $application): RedirectResponse
    {
        if (! $application->isPending()) {
            return back()->with('status', 'This application was already reviewed.');
        }

        DB::transaction(function () use ($request, $application): void {
            $userId = (int) $request->user()->id;
            $payload = $application->payload ?? [];

            if ($application->type === 'tenant') {
                $tenant = new Tenant;
                app(TenantController::class)->persistTenant($tenant, $payload, $userId);
                $recordType = Tenant::class;
                $recordId = $tenant->id;
            } else {
                $owner = new Owner;
                app(OwnerController::class)->persistOwner($owner, $payload, $userId);
                $recordType = Owner::class;
                $recordId = $owner->id;
            }

            $application->forceFill([
                'status' => 'accepted',
                'reviewed_by' => $userId,
                'reviewed_at' => now(),
                'record_type' => $recordType,
                'record_id' => $recordId,
            ])->save();

            ActivityLogger::log(
                'resident_application_accepted',
                'Application accepted',
                sprintf('%s application for %s was accepted.', ucfirst($application->type), $application->applicant_name ?: 'an applicant'),
                $request->user(),
                $application
            );
        });

        return redirect()
            ->route('applications.show', $application)
            ->with('status', 'Application accepted and saved.');
    }

    public function reject(Request $request, ResidentApplication $application): RedirectResponse
    {
        if (! $application->isPending()) {
            return back()->with('status', 'This application was already reviewed.');
        }

        $data = $request->validate([
            'review_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $application->forceFill([
            'status' => 'rejected',
            'reviewed_by' => (int) $request->user()->id,
            'reviewed_at' => now(),
            'review_note' => $data['review_note'] ?? null,
        ])->save();

        ActivityLogger::log(
            'resident_application_rejected',
            'Application rejected',
            sprintf('%s application for %s was rejected.', ucfirst($application->type), $application->applicant_name ?: 'an applicant'),
            $request->user(),
            $application
        );

        return redirect()
            ->route('applications.show', $application)
            ->with('status', 'Application rejected.');
    }

    private function notifyAdmins(ResidentApplication $application): void
    {
        $admins = User::query()
            ->whereIn('role', ['admin', 'super_admin'])
            ->get();

        foreach ($admins as $admin) {
            AppNotification::query()->create([
                'user_id' => $admin->id,
                'title' => ucfirst($application->type).' application needs review',
                'body' => sprintf('%s applied for %s %s.', $application->applicant_name ?: 'An applicant', $application->tower ?: 'a unit', $application->unit ?: ''),
                'type' => 'resident_application_review',
                'event_key' => 'resident-application-'.$application->id.'-'.$admin->id,
                'payload' => [
                    'application_id' => $application->id,
                    'application_type' => $application->type,
                    'review_url' => route('applications.show', $application, false),
                ],
            ]);
        }
    }

    private function applicantName(array $data): string
    {
        return trim(implode(' ', array_filter([
            $data['title'] ?? null,
            $data['first'] ?? null,
            $data['middle'] ?? null,
            $data['last'] ?? null,
        ])));
    }

    private function reviewFields(array $payload): array
    {
        return [
            'Name' => $this->applicantName($payload),
            'Tower' => $payload['tower'] ?? null,
            'Unit' => $payload['unit'] ?? null,
            'Parking' => $payload['parking'] ?? null,
            'Mobile' => $payload['mobile'] ?? null,
            'Personal Email' => $payload['emailPersonal'] ?? null,
            'Permanent Address' => $payload['permanent'] ?? null,
        ];
    }
}
