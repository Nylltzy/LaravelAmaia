<?php

use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\OwnerController;
use App\Http\Controllers\Api\ReportDocumentController;
use App\Http\Controllers\Api\TenantController;
use App\Http\Controllers\Api\UnitController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\GoogleDriveOAuthController;
use App\Http\Controllers\ReportDocumentDownloadController;
use App\Http\Controllers\ResidentApplicationController;
use App\Http\Controllers\SettingsController;
use App\Http\Middleware\EnsureSuperAdmin;
use App\Models\ActivityLog;
use App\Models\Lease;
use App\Models\Owner;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\UnitOwnerAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/apply/{type}', [ResidentApplicationController::class, 'create'])->name('applications.create');
Route::post('/applications', [ResidentApplicationController::class, 'store'])->middleware('throttle:10,1')->name('applications.store');
Route::get('/application-units', [UnitController::class, 'publicIndex'])->name('applications.units');

$stringifyRows = static function (array $rows, array $keys): string {
    return collect($rows)
        ->map(function ($row) use ($keys): string {
            return collect($keys)
                ->map(fn (string $key): string => (string) ($row[$key] ?? ''))
                ->implode('|');
        })
        ->implode("\n");
};

$mapOwnerForPrint = static function (Owner $owner) use ($stringifyRows): object {
    $owner->loadMissing(['unitAssignments' => fn ($query) => $query->latest('assigned_start')]);

    $assignment = $owner->unitAssignments->first();
    $spouse = collect($owner->spouse_data ?? []);
    $emergencyContacts = collect($owner->emergency_contacts ?? []);
    $primaryEmergency = $emergencyContacts->first() ?? [];

    return (object) [
        'id' => $owner->id,
        'tower' => $owner->tower,
        'unit' => $owner->unit_label,
        'parking' => $owner->parking,
        'contractStart' => optional($assignment?->assigned_start)->format('Y-m-d'),
        'contractEnd' => optional($assignment?->assigned_end)->format('Y-m-d'),
        'title' => $owner->title,
        'first' => $owner->first_name,
        'middle' => $owner->middle_name,
        'last' => $owner->last_name,
        'birth' => optional($owner->birthdate)->format('Y-m-d'),
        'gender' => $owner->gender,
        'civil' => $owner->civil_status,
        'nationality' => $owner->nationality,
        'acr' => $owner->acr_no,
        'company' => $owner->company_name,
        'profession' => $owner->profession,
        'tin' => $owner->tin,
        'permanent' => $owner->permanent_address,
        'mailing' => $owner->mailing_address,
        'mobile' => $owner->mobile_phone,
        'home' => $owner->home_phone,
        'work' => $owner->work_phone,
        'emailPersonal' => $owner->email_personal,
        'emailWork' => $owner->email_work,
        'hobbies' => $owner->hobbies,
        'sports' => $owner->sports,
        'spouseTitle' => $spouse->get('title'),
        'spouseLast' => $spouse->get('last_name'),
        'spouseFirst' => $spouse->get('first_name'),
        'spouseMiddle' => $spouse->get('middle_name'),
        'spouseBirth' => $spouse->get('birthdate'),
        'spouseGender' => $spouse->get('gender'),
        'spouseCivil' => $spouse->get('civil_status'),
        'spouseNationality' => $spouse->get('nationality'),
        'spouseCompany' => $spouse->get('company_name'),
        'spouseProfession' => $spouse->get('profession'),
        'spouseTIN' => $spouse->get('tin'),
        'spouseMobile' => $spouse->get('mobile_phone'),
        'spouseHome' => $spouse->get('home_phone'),
        'spouseWork' => $spouse->get('work_phone'),
        'spouseEmailPersonal' => $spouse->get('email_personal'),
        'spouseEmailWork' => $spouse->get('email_work'),
        'spouseHobbies' => $spouse->get('hobbies'),
        'spouseSports' => $spouse->get('sports'),
        'kids' => $stringifyRows($owner->kids ?? [], ['name', 'gender', 'age', 'birthdate', 'grade']),
        'relatives' => $stringifyRows($owner->relatives ?? [], ['name', 'age', 'relation']),
        'helpers' => $stringifyRows($owner->helpers ?? [], ['name', 'position', 'stayin', 'stayout', 'dayoff']),
        'needs' => $stringifyRows($owner->special_needs ?? [], ['name', 'pwd', 'others', 'description']),
        'vehicles' => $stringifyRows($owner->vehicles ?? [], ['type', 'brand', 'model', 'color', 'plate']),
        'emergencyList' => $stringifyRows($owner->emergency_contacts ?? [], ['name', 'relation', 'contact']),
        'emergencyName' => $primaryEmergency['name'] ?? null,
        'emergencyRelation' => $primaryEmergency['relation'] ?? null,
        'emergencyContact' => $primaryEmergency['contact'] ?? null,
    ];
};

$mapTenantForPrint = static function (Tenant $tenant) use ($stringifyRows): object {
    $tenant->loadMissing(['leases' => fn ($query) => $query->latest('contract_start')]);

    $lease = $tenant->leases->first();
    $spouse = collect($tenant->spouse_data ?? []);
    $emergencyContacts = collect($tenant->emergency_contacts ?? []);
    $primaryEmergency = $emergencyContacts->first() ?? [];

    return (object) [
        'id' => $tenant->id,
        'tower' => $tenant->tower,
        'unit' => $tenant->unit_label,
        'parking' => $tenant->parking,
        'contractStart' => optional($lease?->contract_start)->format('Y-m-d'),
        'contractEnd' => optional($lease?->contract_end)->format('Y-m-d'),
        'title' => $tenant->title,
        'first' => $tenant->first_name,
        'middle' => $tenant->middle_name,
        'last' => $tenant->last_name,
        'birth' => optional($tenant->birthdate)->format('Y-m-d'),
        'gender' => $tenant->gender,
        'civil' => $tenant->civil_status,
        'nationality' => $tenant->nationality,
        'acr' => $tenant->acr_no,
        'company' => $tenant->company_name,
        'profession' => $tenant->profession,
        'tin' => $tenant->tin,
        'permanent' => $tenant->permanent_address,
        'mailing' => $tenant->mailing_address,
        'mobile' => $tenant->mobile_phone,
        'home' => $tenant->home_phone,
        'work' => $tenant->work_phone,
        'emailPersonal' => $tenant->email_personal,
        'emailWork' => $tenant->email_work,
        'hobbies' => $tenant->hobbies,
        'sports' => $tenant->sports,
        'spouseTitle' => $spouse->get('title'),
        'spouseLast' => $spouse->get('last_name'),
        'spouseFirst' => $spouse->get('first_name'),
        'spouseMiddle' => $spouse->get('middle_name'),
        'spouseBirth' => $spouse->get('birthdate'),
        'spouseGender' => $spouse->get('gender'),
        'spouseCivil' => $spouse->get('civil_status'),
        'spouseNationality' => $spouse->get('nationality'),
        'spouseCompany' => $spouse->get('company_name'),
        'spouseProfession' => $spouse->get('profession'),
        'spouseTIN' => $spouse->get('tin'),
        'spouseMobile' => $spouse->get('mobile_phone'),
        'spouseHome' => $spouse->get('home_phone'),
        'spouseWork' => $spouse->get('work_phone'),
        'spouseEmailPersonal' => $spouse->get('email_personal'),
        'spouseEmailWork' => $spouse->get('email_work'),
        'spouseHobbies' => $spouse->get('hobbies'),
        'spouseSports' => $spouse->get('sports'),
        'kids' => $stringifyRows($tenant->kids ?? [], ['name', 'gender', 'age', 'birthdate', 'grade']),
        'relatives' => $stringifyRows($tenant->relatives ?? [], ['name', 'age', 'relation']),
        'helpers' => $stringifyRows($tenant->helpers ?? [], ['name', 'position', 'stayin', 'stayout', 'dayoff']),
        'needs' => $stringifyRows($tenant->special_needs ?? [], ['name', 'pwd', 'others', 'description']),
        'vehicles' => $stringifyRows($tenant->vehicles ?? [], ['type', 'brand', 'model', 'color', 'plate']),
        'emergencyList' => $stringifyRows($tenant->emergency_contacts ?? [], ['name', 'relation', 'contact']),
        'emergencyName' => $primaryEmergency['name'] ?? null,
        'emergencyRelation' => $primaryEmergency['relation'] ?? null,
        'emergencyContact' => $primaryEmergency['contact'] ?? null,
    ];
};

$normalizeReportTower = static function (?string $tower): ?string {
    if ($tower === null) {
        return null;
    }

    return match (strtolower(trim($tower))) {
        'tower 1', '1', 'a', 'tower a' => 'Tower 1',
        'tower 2', '2', 'b', 'tower b', 'c', 'tower c' => 'Tower 2',
        default => trim($tower),
    };
};

$transformResidentDocuments = static function ($documents): array {
    return collect($documents)
        ->sortByDesc('created_at')
        ->values()
        ->map(static function ($document): array {
            return [
                'id' => $document->id,
                'title' => $document->displayTitle(),
                'type' => $document->fileType(),
                'category' => $document->category ?: 'General',
                'uploaded' => optional($document->created_at)->format('M d, Y'),
                'description' => $document->description,
                'downloadUrl' => route('report-documents.show', ['document' => $document], false),
            ];
        })
        ->all();
};

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/forgot-password', function () {
        return view('forgotpassword');
    })->name('password.request');
});

Route::middleware('auth')->group(function () use ($mapOwnerForPrint, $mapTenantForPrint, $transformResidentDocuments): void {
    Route::get('/dashboard', function () {
        $totalUnitCount = Unit::query()->count();
        $occupiedUnitCount = Unit::query()
            ->whereHas('ownerAssignments', function ($query): void {
                $query->where('is_active', true)
                    ->where('unit_use', 'owner_occupied');
            })
            ->orWhereExists(function ($query): void {
                $query->selectRaw('1')
                    ->from('tenants')
                    ->whereColumn('tenants.tower', 'units.tower')
                    ->whereColumn('tenants.unit_label', 'units.unit_no')
                    ->whereNull('tenants.deleted_at');
            })
            ->count();
        $occupancyRate = $totalUnitCount > 0
            ? round(($occupiedUnitCount / $totalUnitCount) * 100, 1)
            : null;

        return view('dashboard', [
            'ownerCount' => Owner::query()->count(),
            'tenantCount' => Tenant::query()->count(),
            'occupancyRate' => $occupancyRate,
            'activityCount' => ActivityLog::query()->count(),
            'recentActivities' => ActivityLog::query()
                ->with('user')
                ->latest()
                ->take(20)
                ->get(),
        ]);
    })->name('dashboard.index');

    Route::get('/activity-logs', function () {
        return view('activity-logs', [
            'activities' => ActivityLog::query()
                ->with('user')
                ->latest()
                ->paginate(20),
        ]);
    })->name('activity.index');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/google-drive/oauth/redirect', [GoogleDriveOAuthController::class, 'redirect'])->name('google-drive.oauth.redirect');
    Route::get('/applications/{application}', [ResidentApplicationController::class, 'show'])->name('applications.show');
    Route::post('/applications/{application}/accept', [ResidentApplicationController::class, 'accept'])->name('applications.accept');
    Route::post('/applications/{application}/reject', [ResidentApplicationController::class, 'reject'])->name('applications.reject');
    Route::get('/report-documents/{document}', ReportDocumentDownloadController::class)->name('report-documents.show');

    Route::get('/owner', function () {
        return view('owner');
    })->name('owner.index');

    Route::get('/owner/print/{id}', function (Request $request, string $id) use ($mapOwnerForPrint) {
        $owner = Owner::query()
            ->with(['unitAssignments' => fn ($query) => $query->latest('assigned_start')])
            ->findOrFail($id);

        $subject = $mapOwnerForPrint($owner);

        return view('owner-print', [
            'owner' => (object) array_merge((array) $subject, $request->only(['contractStart', 'contractEnd'])),
        ]);
    })->name('owner.print');

    Route::get('/reports', function () {
        $user = auth()->user();

        $normalizeReportTower = static function (?string $tower): ?string {
            if ($tower === null) {
                return null;
            }

            return match (strtolower(trim($tower))) {
                'tower 1', '1', 'a', 'tower a' => 'Tower 1',
                'tower 2', '2', 'b', 'tower b', 'c', 'tower c' => 'Tower 2',
                default => trim($tower),
            };
        };

        $ownerReports = Owner::query()
            ->with(['documents', 'unitAssignments' => fn ($query) => $query->latest('assigned_start')])
            ->orderBy('tower')
            ->orderBy('unit_label')
            ->get()
            ->map(static function (Owner $owner) use ($normalizeReportTower): array {
                $assignment = $owner->unitAssignments->first();
                $isInactive = ! ($assignment?->is_active ?? true)
                    || ($assignment?->assigned_end?->isBefore(now()->startOfDay()) ?? false);

                return [
                    'id' => 'owner-'.$owner->id,
                    'residentId' => $owner->id,
                    'towerNumber' => $normalizeReportTower($owner->tower),
                    'unitNumber' => $owner->unit_label,
                    'residentName' => trim(implode(' ', array_filter([
                        $owner->first_name,
                        $owner->middle_name,
                        $owner->last_name,
                    ]))),
                    'residentType' => 'Owner',
                    'category' => 'ownership',
                    'contractEnd' => optional($assignment?->assigned_end)->format('Y-m-d'),
                    'isPastTenant' => $isInactive,
                    'documents' => $owner->documents
                        ->sortByDesc('created_at')
                        ->values()
                        ->map(static fn ($document): array => [
                            'id' => $document->id,
                            'title' => $document->displayTitle(),
                            'type' => $document->fileType(),
                            'category' => $document->category ?: 'General',
                            'uploaded' => optional($document->created_at)->format('M d, Y'),
                            'description' => $document->description,
                            'downloadUrl' => route('report-documents.show', ['document' => $document], false),
                        ])
                        ->all(),
                    'history' => [],
                ];
            });

        $tenantReports = Tenant::query()
            ->with(['documents', 'leases' => fn ($query) => $query->latest('contract_start')])
            ->orderBy('tower')
            ->orderBy('unit_label')
            ->get()
            ->map(static function (Tenant $tenant) use ($normalizeReportTower): array {
                $lease = $tenant->leases->first();
                $contractEnd = optional($lease?->contract_end)->format('Y-m-d');
                $isPastTenant = $lease?->contract_end?->isBefore(now()->startOfDay()) ?? false;

                return [
                    'id' => 'tenant-'.$tenant->id,
                    'residentId' => $tenant->id,
                    'towerNumber' => $normalizeReportTower($tenant->tower),
                    'unitNumber' => $tenant->unit_label,
                    'residentName' => trim(implode(' ', array_filter([
                        $tenant->first_name,
                        $tenant->middle_name,
                        $tenant->last_name,
                    ]))),
                    'residentType' => 'Tenant',
                    'category' => 'leases',
                    'contractEnd' => $contractEnd,
                    'isPastTenant' => $isPastTenant,
                    'documents' => $tenant->documents
                        ->sortByDesc('created_at')
                        ->values()
                        ->map(static fn ($document): array => [
                            'id' => $document->id,
                            'title' => $document->displayTitle(),
                            'type' => $document->fileType(),
                            'category' => $document->category ?: 'General',
                            'uploaded' => optional($document->created_at)->format('M d, Y'),
                            'description' => $document->description,
                            'downloadUrl' => route('report-documents.show', ['document' => $document], false),
                        ])
                        ->all(),
                    'history' => [],
                ];
            });

        $reportData = $ownerReports
            ->concat($tenantReports)
            ->sortBy([
                ['towerNumber', 'asc'],
                ['unitNumber', 'asc'],
                ['residentName', 'asc'],
            ])
            ->values();

        return view('reports', compact('user', 'reportData'));
    })->name('reports.index');

    Route::get('/past-occupants', function () {
        $tenantRecords = Lease::query()
            ->with(['tenant' => fn ($query) => $query->withTrashed()])
            ->where(function ($query) {
                $query->where('is_active', false)
                    ->orWhereDate('contract_end', '<', now()->startOfDay());
            })
            ->orderByDesc('contract_end')
            ->get()
            ->unique('tenant_id')
            ->values()
            ->map(static function (Lease $lease): array {
                $tenant = $lease->tenant;

                return [
                    'residentId' => $tenant?->id,
                    'residentTypeKey' => 'tenant',
                    'tower' => $tenant?->tower,
                    'unitLabel' => $tenant?->unit_label,
                    'residentName' => trim(implode(' ', array_filter([
                        $tenant?->first_name,
                        $tenant?->middle_name,
                        $tenant?->last_name,
                    ]))),
                    'residentType' => 'Tenant',
                    'leaseType' => $tenant?->lease_type ?? 'Long Term',
                    'contractEnd' => optional($lease->contract_end)->format('M d, Y'),
                ];
            });

        $ownerRecords = UnitOwnerAssignment::query()
            ->with(['owner' => fn ($query) => $query->withTrashed()])
            ->where(function ($query) {
                $query->where('is_active', false)
                    ->orWhereDate('assigned_end', '<', now()->startOfDay());
            })
            ->orderByDesc('assigned_end')
            ->get()
            ->unique('owner_id')
            ->values()
            ->map(static function (UnitOwnerAssignment $assignment): array {
                $owner = $assignment->owner;

                return [
                    'residentId' => $owner?->id,
                    'residentTypeKey' => 'owner',
                    'tower' => $owner?->tower,
                    'unitLabel' => $owner?->unit_label,
                    'residentName' => trim(implode(' ', array_filter([
                        $owner?->first_name,
                        $owner?->middle_name,
                        $owner?->last_name,
                    ]))),
                    'residentType' => 'Owner',
                    'contractEnd' => optional($assignment->assigned_end)->format('M d, Y'),
                ];
            });

        $deletedTenantRecords = Tenant::query()
            ->onlyTrashed()
            ->doesntHave('leases')
            ->orderByDesc('deleted_at')
            ->get()
            ->map(static function (Tenant $tenant): array {
                return [
                    'residentId' => $tenant->id,
                    'residentTypeKey' => 'tenant',
                    'tower' => $tenant->tower,
                    'unitLabel' => $tenant->unit_label,
                    'residentName' => trim(implode(' ', array_filter([
                        $tenant->first_name,
                        $tenant->middle_name,
                        $tenant->last_name,
                    ]))),
                    'residentType' => 'Tenant',
                    'leaseType' => $tenant->lease_type ?? 'Long Term',
                    'contractEnd' => optional($tenant->deleted_at)->format('M d, Y'),
                ];
            });

        $pastOccupants = $tenantRecords
            ->concat($deletedTenantRecords)
            ->concat($ownerRecords)
            ->sortByDesc('contractEnd')
            ->values();

        return view('pastoccupants', compact('pastOccupants'));
    })->name('pastoccupants.index');

    Route::get('/past-occupants/data', function (Request $request) {
        $search = trim((string) $request->query('search', ''));
        $tower = trim((string) $request->query('tower', 'all'));
        $type = trim((string) $request->query('type', 'all'));

        $tenantQuery = Lease::query()
            ->with(['tenant' => fn ($query) => $query->withTrashed()])
            ->where(function ($query) {
                $query->where('is_active', false)
                    ->orWhereDate('contract_end', '<', now()->startOfDay());
            });

        $ownerQuery = UnitOwnerAssignment::query()
            ->with(['owner' => fn ($query) => $query->withTrashed()])
            ->where(function ($query) {
                $query->where('is_active', false)
                    ->orWhereDate('assigned_end', '<', now()->startOfDay());
            });

        if ($tower !== 'all') {
            $tenantQuery->whereHas('tenant', fn ($query) => $query->withTrashed()->where('tower', $tower));
            $ownerQuery->whereHas('owner', fn ($query) => $query->withTrashed()->where('tower', $tower));
        }

        if ($search !== '') {
            $like = "%{$search}%";

            $tenantQuery->whereHas('tenant', function ($query) use ($like) {
                $query->withTrashed()->where('unit_label', 'like', $like)
                    ->orWhere('tower', 'like', $like)
                    ->orWhere('first_name', 'like', $like)
                    ->orWhere('middle_name', 'like', $like)
                    ->orWhere('last_name', 'like', $like);
            });

            $ownerQuery->whereHas('owner', function ($query) use ($like) {
                $query->withTrashed()->where('unit_label', 'like', $like)
                    ->orWhere('tower', 'like', $like)
                    ->orWhere('first_name', 'like', $like)
                    ->orWhere('middle_name', 'like', $like)
                    ->orWhere('last_name', 'like', $like);
            });
        }

        $tenantRecords = collect();
        $ownerRecords = collect();

        $deletedTenantQuery = Tenant::query()
            ->onlyTrashed()
            ->doesntHave('leases');

        if ($tower !== 'all') {
            $deletedTenantQuery->where('tower', $tower);
        }

        if ($search !== '') {
            $like = "%{$search}%";

            $deletedTenantQuery->where(function ($query) use ($like) {
                $query->where('unit_label', 'like', $like)
                    ->orWhere('tower', 'like', $like)
                    ->orWhere('first_name', 'like', $like)
                    ->orWhere('middle_name', 'like', $like)
                    ->orWhere('last_name', 'like', $like);
            });
        }

        if ($type === 'all' || $type === 'tenant') {
            $tenantRecords = $tenantQuery
                ->orderByDesc('contract_end')
                ->get()
                ->unique('tenant_id')
                ->values()
                ->map(static function (Lease $lease): array {
                    $tenant = $lease->tenant;

                    return [
                        'residentId' => $tenant?->id,
                        'residentTypeKey' => 'tenant',
                        'tower' => $tenant?->tower,
                        'unitLabel' => $tenant?->unit_label,
                        'residentName' => trim(implode(' ', array_filter([
                            $tenant?->first_name,
                            $tenant?->middle_name,
                            $tenant?->last_name,
                        ]))),
                        'residentType' => 'Tenant',
                        'leaseType' => $tenant?->lease_type ?? 'Long Term',
                        'contractEnd' => optional($lease->contract_end)->format('M d, Y'),
                    ];
                });

            $deletedTenantRecords = $deletedTenantQuery
                ->orderByDesc('deleted_at')
                ->get()
                ->values()
                ->map(static function (Tenant $tenant): array {
                    return [
                        'residentId' => $tenant->id,
                        'residentTypeKey' => 'tenant',
                        'tower' => $tenant->tower,
                        'unitLabel' => $tenant->unit_label,
                        'residentName' => trim(implode(' ', array_filter([
                            $tenant->first_name,
                            $tenant->middle_name,
                            $tenant->last_name,
                        ]))),
                        'residentType' => 'Tenant',
                        'leaseType' => $tenant->lease_type ?? 'Long Term',
                        'contractEnd' => optional($tenant->deleted_at)->format('M d, Y'),
                    ];
                });

            $tenantRecords = $tenantRecords->concat($deletedTenantRecords);
        }

        if ($type === 'all' || $type === 'owner') {
            $ownerRecords = $ownerQuery
                ->orderByDesc('assigned_end')
                ->get()
                ->unique('owner_id')
                ->values()
                ->map(static function (UnitOwnerAssignment $assignment): array {
                    $owner = $assignment->owner;

                    return [
                        'residentId' => $owner?->id,
                        'residentTypeKey' => 'owner',
                        'tower' => $owner?->tower,
                        'unitLabel' => $owner?->unit_label,
                        'residentName' => trim(implode(' ', array_filter([
                            $owner?->first_name,
                            $owner?->middle_name,
                            $owner?->last_name,
                        ]))),
                        'residentType' => 'Owner',
                        'leaseType' => 'Ownership',
                        'contractEnd' => optional($assignment->assigned_end)->format('M d, Y'),
                    ];
                });
        }

        $records = $tenantRecords->concat($ownerRecords)
            ->sortByDesc('contractEnd')
            ->values();

        return response()->json($records);
    })->name('pastoccupants.data');

    Route::get('/past-occupants/details', function (Request $request) use ($mapOwnerForPrint, $mapTenantForPrint, $transformResidentDocuments) {
        $residentId = (int) $request->query('residentId');
        $residentType = strtolower(trim((string) $request->query('residentType', '')));

        abort_if($residentId <= 0 || ! in_array($residentType, ['tenant', 'owner'], true), 404);

        $implodeFilled = static function (array $values, string $separator = ' '): ?string {
            $filled = array_values(array_filter($values, static fn ($value): bool => $value !== null && $value !== ''));

            if ($filled === []) {
                return null;
            }

            return implode($separator, $filled);
        };

        $buildSections = static function (array $subject): array {
            return [
                [
                    'title' => 'Personal Information',
                    'fields' => [
                        ['label' => 'Name', 'value' => trim(implode(' ', array_filter([$subject['title'] ?? null, $subject['first'] ?? null, $subject['middle'] ?? null, $subject['last'] ?? null])))],
                        ['label' => 'Birthdate', 'value' => $subject['birth'] ?? null],
                        ['label' => 'Civil Status', 'value' => $subject['civil'] ?? null],
                        ['label' => 'Nationality', 'value' => $subject['nationality'] ?? null],
                        ['label' => 'Company', 'value' => $subject['company'] ?? null],
                        ['label' => 'Profession', 'value' => $subject['profession'] ?? null],
                        ['label' => 'TIN', 'value' => $subject['tin'] ?? null],
                        ['label' => 'ACR Number', 'value' => $subject['acr'] ?? null],
                    ],
                ],
                [
                    'title' => 'Contact Details',
                    'fields' => [
                        ['label' => 'Mobile', 'value' => $subject['mobile'] ?? null],
                        ['label' => 'Home', 'value' => $subject['home'] ?? null],
                        ['label' => 'Work', 'value' => $subject['work'] ?? null],
                        ['label' => 'Personal Email', 'value' => $subject['emailPersonal'] ?? null],
                        ['label' => 'Work Email', 'value' => $subject['emailWork'] ?? null],
                        ['label' => 'Permanent Address', 'value' => $subject['permanent'] ?? null],
                        ['label' => 'Mailing Address', 'value' => $subject['mailing'] ?? null],
                    ],
                ],
                [
                    'title' => 'Household Details',
                    'fields' => [
                        ['label' => 'Spouse', 'value' => $subject['spouse'] ?? null],
                        ['label' => 'Kids', 'value' => $subject['kids'] ?? null],
                        ['label' => 'Relatives', 'value' => $subject['relatives'] ?? null],
                        ['label' => 'Helpers', 'value' => $subject['helpers'] ?? null],
                        ['label' => 'Special Needs', 'value' => $subject['needs'] ?? null],
                        ['label' => 'Vehicles', 'value' => $subject['vehicles'] ?? null],
                        ['label' => 'Emergency Contacts', 'value' => $subject['emergencyList'] ?? null],
                    ],
                ],
            ];
        };

        if ($residentType === 'tenant') {
            $tenant = Tenant::query()
                ->withTrashed()
                ->with([
                    'documents',
                    'leases' => fn ($query) => $query->latest('contract_start'),
                ])
                ->findOrFail($residentId);

            $subject = (array) $mapTenantForPrint($tenant);
            $residentName = $implodeFilled([
                $tenant->title,
                $tenant->first_name,
                $tenant->middle_name,
                $tenant->last_name,
            ]) ?? 'Unknown';

            return response()->json([
                'residentName' => $residentName,
                'residentType' => 'Tenant',
                'tower' => $subject['tower'] ?? null,
                'unitLabel' => $subject['unit'] ?? null,
                'summaryFields' => [
                    ['label' => 'Tower', 'value' => $subject['tower'] ?? null],
                    ['label' => 'Unit No.', 'value' => $subject['unit'] ?? null],
                    ['label' => 'Resident Type', 'value' => 'Tenant'],
                    ['label' => 'Lease Type', 'value' => $tenant->lease_type ?? 'Long Term'],
                    ['label' => 'Contract Start', 'value' => $subject['contractStart'] ?? null],
                    ['label' => 'Contract End', 'value' => $subject['contractEnd'] ?? optional($tenant->deleted_at)->format('Y-m-d')],
                    ['label' => 'Parking', 'value' => $subject['parking'] ?? null],
                ],
                'sections' => $buildSections($subject),
                'documents' => $transformResidentDocuments($tenant->documents),
            ]);
        }

        $owner = Owner::query()
            ->withTrashed()
            ->with([
                'documents',
                'unitAssignments' => fn ($query) => $query->latest('assigned_start'),
            ])
            ->findOrFail($residentId);

        $subject = (array) $mapOwnerForPrint($owner);
        $residentName = $implodeFilled([
            $owner->title,
            $owner->first_name,
            $owner->middle_name,
            $owner->last_name,
        ]) ?? 'Unknown';

        return response()->json([
            'residentName' => $residentName,
            'residentType' => 'Owner',
            'tower' => $subject['tower'] ?? null,
            'unitLabel' => $subject['unit'] ?? null,
            'summaryFields' => [
                ['label' => 'Tower', 'value' => $subject['tower'] ?? null],
                ['label' => 'Unit No.', 'value' => $subject['unit'] ?? null],
                ['label' => 'Resident Type', 'value' => 'Owner'],
                ['label' => 'Lease Type', 'value' => 'Ownership'],
                ['label' => 'Assigned Start', 'value' => $subject['contractStart'] ?? null],
                ['label' => 'Assigned End', 'value' => $subject['contractEnd'] ?? null],
                ['label' => 'Parking', 'value' => $subject['parking'] ?? null],
            ],
            'sections' => $buildSections($subject),
            'documents' => $transformResidentDocuments($owner->documents),
        ]);
    })->name('pastoccupants.details');

    Route::get('/tenant', function () {
        return view('tenant');
    })->name('tenant.index');

    Route::get('/tenant/print/{id}', function (Request $request, string $id) use ($mapTenantForPrint) {
        $tenant = Tenant::query()
            ->with(['leases' => fn ($query) => $query->latest('contract_start')])
            ->findOrFail($id);

        $subject = $mapTenantForPrint($tenant);

        return view('tenant-print', [
            'tenant' => (object) array_merge((array) $subject, $request->only(['contractStart', 'contractEnd'])),
        ]);
    })->name('tenant.print');

    Route::get('/units', function () {
        return view('units');
    })->name('units.index');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/email', [SettingsController::class, 'updateEmail'])->name('settings.email.update');
    Route::post('/settings/email/verify', [SettingsController::class, 'verifyEmailChange'])->name('settings.email.verify');
    Route::post('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password.update');

    Route::middleware([EnsureSuperAdmin::class])->group(function (): void {
        Route::post('/settings/admins', [SettingsController::class, 'storeAdmin'])->name('settings.admins.store');
        Route::delete('/settings/admins/{admin}', [SettingsController::class, 'destroyAdmin'])->name('settings.admins.destroy');
    });

    // API endpoints used by web forms
    Route::get('/api/tenants', [TenantController::class, 'index'])->name('api.tenants.index');
    Route::post('/api/tenants', [TenantController::class, 'store'])->name('api.tenants.store');
    Route::put('/api/tenants/{tenant}', [TenantController::class, 'update'])->name('api.tenants.update');
    Route::delete('/api/tenants/{tenant}', [TenantController::class, 'destroy'])->name('api.tenants.destroy');
    Route::get('/api/owners', [OwnerController::class, 'index'])->name('api.owners.index');
    Route::post('/api/owners', [OwnerController::class, 'store'])->name('api.owners.store');
    Route::put('/api/owners/{owner}', [OwnerController::class, 'update'])->name('api.owners.update');
    Route::delete('/api/owners/{owner}', [OwnerController::class, 'destroy'])->name('api.owners.destroy');
    Route::get('/api/units', [UnitController::class, 'index'])->name('api.units.index');
    Route::post('/api/units', [UnitController::class, 'store'])->name('api.units.store');
    Route::put('/api/units/{unit}', [UnitController::class, 'update'])->name('api.units.update');
    Route::delete('/api/units/{unit}', [UnitController::class, 'destroy'])->name('api.units.destroy');
    Route::get('/api/residents', function (Request $request) {
        $tower = trim((string) $request->query('tower'));
        $unit = trim((string) $request->query('unit'));
        $type = trim((string) $request->query('type'));

        if ($tower === '' || $unit === '' || ! in_array($type, ['Owner', 'Tenant'], true)) {
            return response()->json(['name' => null]);
        }

        if ($type === 'Owner') {
            $resident = App\Models\Owner::query()
                ->whereRaw('LOWER(tower) = ?', [strtolower($tower)])
                ->whereRaw('LOWER(unit_label) = ?', [strtolower($unit)])
                ->latest()
                ->first();
        } else {
            $resident = App\Models\Tenant::query()
                ->whereRaw('LOWER(tower) = ?', [strtolower($tower)])
                ->whereRaw('LOWER(unit_label) = ?', [strtolower($unit)])
                ->latest()
                ->first();
        }

        if ($resident === null) {
            return response()->json(['name' => null]);
        }

        return response()->json(['name' => trim(implode(' ', array_filter([
            $resident->title,
            $resident->first_name,
            $resident->middle_name,
            $resident->last_name,
        ])))]);
    })->name('api.residents.index');
    Route::post('/api/report-documents', [ReportDocumentController::class, 'store'])->middleware('throttle:20,1')->name('api.report-documents.store');
    Route::delete('/api/report-documents/{document}', [ReportDocumentController::class, 'destroy'])->middleware('throttle:20,1')->name('api.report-documents.destroy');
    Route::get('/api/notifications', [NotificationController::class, 'index'])->name('api.notifications.index');
    Route::get('/api/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('api.notifications.unread-count');
    Route::post('/api/notifications/read-all', [NotificationController::class, 'readAll'])->name('api.notifications.read-all');
});

Route::get('/google-drive/oauth/callback', [GoogleDriveOAuthController::class, 'callback'])->name('google-drive.oauth.callback');
