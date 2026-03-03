<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lease;
use App\Models\Tenant;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TenantController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'tower' => ['nullable', 'string', 'max:20'],
            'unit' => ['nullable', 'string', 'max:50'],
            'parking' => ['nullable', 'string', 'max:50'],
            'contractStart' => ['nullable', 'date'],
            'contractEnd' => ['nullable', 'date', 'after_or_equal:contractStart'],

            'title' => ['nullable', 'string', 'max:30'],
            'first' => ['nullable', 'string', 'max:100'],
            'middle' => ['nullable', 'string', 'max:100'],
            'last' => ['nullable', 'string', 'max:100'],
            'birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:30'],
            'civil' => ['nullable', 'string', 'max:50'],
            'nationality' => ['nullable', 'string', 'max:80'],
            'acr' => ['nullable', 'regex:/^\d{3}-\d{3}-\d{3}-\d{3}$/'],
            'company' => ['nullable', 'string', 'max:150'],
            'profession' => ['nullable', 'string', 'max:120'],
            'tin' => ['nullable', 'regex:/^\d{3}-\d{3}-\d{3}-\d{3}$/'],

            'permanent' => ['nullable', 'string'],
            'mailing' => ['nullable', 'string'],
            'mobile' => ['nullable', 'string', 'max:30'],
            'home' => ['nullable', 'string', 'max:30'],
            'work' => ['nullable', 'string', 'max:30'],
            'emailPersonal' => ['nullable', 'email', 'max:150'],
            'emailWork' => ['nullable', 'email', 'max:150'],
            'hobbies' => ['nullable', 'string'],
            'sports' => ['nullable', 'string'],

            'spouseTitle' => ['nullable', 'string', 'max:30'],
            'spouseLast' => ['nullable', 'string', 'max:100'],
            'spouseFirst' => ['nullable', 'string', 'max:100'],
            'spouseMiddle' => ['nullable', 'string', 'max:100'],
            'spouseBirth' => ['nullable', 'date'],
            'spouseGender' => ['nullable', 'string', 'max:30'],
            'spouseCivil' => ['nullable', 'string', 'max:50'],
            'spouseNationality' => ['nullable', 'string', 'max:80'],
            'spouseCompany' => ['nullable', 'string', 'max:150'],
            'spouseProfession' => ['nullable', 'string', 'max:120'],
            'spouseTIN' => ['nullable', 'regex:/^\d{3}-\d{3}-\d{3}-\d{3}$/'],
            'spouseMobile' => ['nullable', 'string', 'max:30'],
            'spouseHome' => ['nullable', 'string', 'max:30'],
            'spouseWork' => ['nullable', 'string', 'max:30'],
            'spouseEmailPersonal' => ['nullable', 'email', 'max:150'],
            'spouseEmailWork' => ['nullable', 'email', 'max:150'],
            'spouseHobbies' => ['nullable', 'string'],
            'spouseSports' => ['nullable', 'string'],

            'kids' => ['nullable', 'string'],
            'relatives' => ['nullable', 'string'],
            'helpers' => ['nullable', 'string'],
            'needs' => ['nullable', 'string'],
            'vehicles' => ['nullable', 'string'],
            'emergencyList' => ['nullable', 'string'],
            'emergencyName' => ['nullable', 'string'],
            'emergencyRelation' => ['nullable', 'string'],
            'emergencyContact' => ['nullable', 'string'],
        ]);

        $tenant = DB::transaction(function () use ($data, $request) {
            $tenant = Tenant::create([
                'unit_label' => $data['unit'] ?? null,
                'tower' => $data['tower'] ?? null,
                'parking' => $data['parking'] ?? null,

                'title' => $data['title'] ?? null,
                'first_name' => $data['first'] ?? null,
                'middle_name' => $data['middle'] ?? null,
                'last_name' => $data['last'] ?? null,
                'birthdate' => $data['birth'] ?? null,
                'civil_status' => $data['civil'] ?? null,
                'nationality' => $data['nationality'] ?? null,
                'acr_no' => $data['acr'] ?? null,
                'company_name' => $data['company'] ?? null,
                'profession' => $data['profession'] ?? null,
                'tin' => $data['tin'] ?? null,

                'permanent_address' => $data['permanent'] ?? null,
                'mailing_address' => $data['mailing'] ?? null,
                'mobile_phone' => $data['mobile'] ?? null,
                'home_phone' => $data['home'] ?? null,
                'work_phone' => $data['work'] ?? null,
                'email_personal' => $data['emailPersonal'] ?? null,
                'email_work' => $data['emailWork'] ?? null,
                'hobbies' => $data['hobbies'] ?? null,
                'sports' => $data['sports'] ?? null,

                'spouse_data' => [
                    'title' => $data['spouseTitle'] ?? null,
                    'last_name' => $data['spouseLast'] ?? null,
                    'first_name' => $data['spouseFirst'] ?? null,
                    'middle_name' => $data['spouseMiddle'] ?? null,
                    'birthdate' => $data['spouseBirth'] ?? null,
                    'gender' => $data['spouseGender'] ?? null,
                    'civil_status' => $data['spouseCivil'] ?? null,
                    'nationality' => $data['spouseNationality'] ?? null,
                    'company_name' => $data['spouseCompany'] ?? null,
                    'profession' => $data['spouseProfession'] ?? null,
                    'tin' => $data['spouseTIN'] ?? null,
                    'mobile_phone' => $data['spouseMobile'] ?? null,
                    'home_phone' => $data['spouseHome'] ?? null,
                    'work_phone' => $data['spouseWork'] ?? null,
                    'email_personal' => $data['spouseEmailPersonal'] ?? null,
                    'email_work' => $data['spouseEmailWork'] ?? null,
                    'hobbies' => $data['spouseHobbies'] ?? null,
                    'sports' => $data['spouseSports'] ?? null,
                ],

                'kids' => $this->parsePipeRows($data['kids'] ?? '', ['name', 'gender', 'age', 'birthdate', 'grade']),
                'relatives' => $this->parsePipeRows($data['relatives'] ?? '', ['name', 'age', 'relation']),
                'helpers' => $this->parsePipeRows($data['helpers'] ?? '', ['name', 'position', 'stayin', 'stayout', 'dayoff']),
                'special_needs' => $this->parsePipeRows($data['needs'] ?? '', ['name', 'pwd', 'others', 'description']),
                'vehicles' => $this->parsePipeRows($data['vehicles'] ?? '', ['type', 'brand', 'model', 'color', 'plate']),
                'emergency_contacts' => $this->buildEmergencyContacts($data),

                'created_by' => $request->user()?->id,
                'updated_by' => $request->user()?->id,
            ]);

            if (!empty($data['contractStart']) && !empty($data['contractEnd'])) {
                $resolvedUnitId = $this->resolveUnitId($data['tower'] ?? null, $data['unit'] ?? null);
                if ($resolvedUnitId) {
                    Lease::create([
                        'unit_id' => $resolvedUnitId,
                        'tenant_id' => $tenant->id,
                        'contract_start' => $data['contractStart'],
                        'contract_end' => $data['contractEnd'],
                        'is_active' => true,
                        'created_by' => $request->user()?->id,
                        'updated_by' => $request->user()?->id,
                    ]);
                }
            }

            return $tenant;
        });

        return response()->json($tenant, 201);
    }

    private function parsePipeRows(string $value, array $keys): array
    {
        $value = trim($value);
        if ($value === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $value) ?: [];
        $out = [];

        foreach ($lines as $line) {
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line));
            $row = [];
            foreach ($keys as $i => $key) {
                $row[$key] = $parts[$i] ?? null;
            }
            $out[] = $row;
        }

        return $out;
    }

    private function buildEmergencyContacts(array $data): array
    {
        $fromList = $this->parsePipeRows($data['emergencyList'] ?? '', ['name', 'relation', 'contact']);
        if (!empty($fromList)) {
            return $fromList;
        }

        $single = [
            'name' => $data['emergencyName'] ?? null,
            'relation' => $data['emergencyRelation'] ?? null,
            'contact' => $data['emergencyContact'] ?? null,
        ];

        return array_filter($single) ? [$single] : [];
    }

    private function resolveUnitId(?string $tower, ?string $unit): ?int
    {
        if (!$tower || !$unit) {
            return null;
        }

        $tower = trim($tower);
        $unit = trim($unit);

        $query = Unit::query()->where('tower', $tower)->where('unit_no', $unit);
        $found = $query->first();
        if ($found) {
            return $found->id;
        }

        $normalizedTower = stripos($tower, 'tower ') === 0 ? $tower : 'Tower ' . $tower;
        $found = Unit::query()->where('tower', $normalizedTower)->where('unit_no', $unit)->first();
        if ($found) {
            return $found->id;
        }

        $created = Unit::create([
            'tower' => $normalizedTower,
            'unit_no' => $unit,
            'status' => 'Occupied',
        ]);

        return $created->id;
    }
}

