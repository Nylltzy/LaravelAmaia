<?php

namespace Database\Seeders;

use App\Models\Lease;
use App\Models\Owner;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\UnitOwnerAssignment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ResidentSampleDataSeeder extends Seeder
{
    public function run(): void
    {
        [$ownerUnit, $secondOwnerUnit, $tenantUnit, $secondTenantUnit] = $this->prepareUnits();

        $owner = Owner::query()->updateOrCreate(
            ['tower' => 'A', 'unit_label' => '101', 'last_name' => 'Villanueva'],
            [
                'parking' => 'P1-14',
                'title' => 'Mr.',
                'first_name' => 'Marco',
                'middle_name' => 'Santos',
                'birthdate' => '1985-07-14',
                'civil_status' => 'Married',
                'nationality' => 'Filipino',
                'acr_no' => null,
                'company_name' => 'Amaia Property Services',
                'profession' => 'Civil Engineer',
                'tin' => '123-456-789-000',
                'permanent_address' => 'Mandaue City, Cebu',
                'mailing_address' => 'Amaia Steps Mandaue, Tower A Unit 101',
                'mobile_phone' => '09171234567',
                'home_phone' => '0323456789',
                'work_phone' => '0321234567',
                'email_personal' => 'marco.owner@example.com',
                'email_work' => 'marco.villanueva@amaia.test',
                'hobbies' => 'Gardening, Reading',
                'sports' => 'Badminton',
                'spouse_data' => [
                    'title' => 'Mrs.',
                    'last_name' => 'Villanueva',
                    'first_name' => 'Angela',
                    'middle_name' => 'Lopez',
                    'birthdate' => '1987-09-03',
                    'gender' => 'Female',
                    'civil_status' => 'Married',
                    'nationality' => 'Filipino',
                    'company_name' => 'Cebu General Hospital',
                    'profession' => 'Doctor',
                    'tin' => '987-654-321-000',
                    'mobile_phone' => '09181234567',
                    'home_phone' => '0324567890',
                    'work_phone' => '0329876543',
                    'email_personal' => 'angela.owner@example.com',
                    'email_work' => 'angela.villanueva@hospital.test',
                    'hobbies' => 'Cooking',
                    'sports' => 'Swimming',
                ],
                'kids' => [
                    ['name' => 'Mia Villanueva', 'gender' => 'F', 'age' => '11', 'birthdate' => '2014-01-12', 'grade' => 'Grade 6'],
                    ['name' => 'Noah Villanueva', 'gender' => 'M', 'age' => '8', 'birthdate' => '2017-05-21', 'grade' => 'Grade 3'],
                ],
                'relatives' => [
                    ['name' => 'Lola Rosa', 'age' => '67', 'relation' => 'Mother'],
                ],
                'helpers' => [
                    ['name' => 'Liza Mendoza', 'position' => 'Helper', 'stayin' => 'Yes', 'stayout' => 'No', 'dayoff' => 'Sunday'],
                ],
                'special_needs' => [
                    ['name' => 'Lola Rosa', 'pwd' => 'No', 'others' => 'Senior', 'description' => 'Needs help during evacuation'],
                ],
                'vehicles' => [
                    ['type' => 'SUV', 'brand' => 'Toyota', 'model' => 'Fortuner', 'color' => 'White', 'plate' => 'GAN1234'],
                ],
                'emergency_contacts' => [
                    ['name' => 'Paolo Santos', 'relation' => 'Brother', 'contact' => '09190001111'],
                ],
            ]
        );

        $secondOwner = Owner::query()->updateOrCreate(
            ['tower' => 'B', 'unit_label' => '205', 'last_name' => 'Reyes'],
            [
                'parking' => 'P2-07',
                'title' => 'Ms.',
                'first_name' => 'Therese',
                'middle_name' => 'Gomez',
                'birthdate' => '1990-02-28',
                'civil_status' => 'Single',
                'nationality' => 'Filipino',
                'company_name' => 'Freelance Studio',
                'profession' => 'Interior Designer',
                'tin' => '222-333-444-555',
                'permanent_address' => 'Cebu City',
                'mailing_address' => 'Amaia Steps Mandaue, Tower B Unit 205',
                'mobile_phone' => '09175555555',
                'home_phone' => '0325551234',
                'work_phone' => '0325554321',
                'email_personal' => 'therese.owner@example.com',
                'email_work' => 'therese.reyes@studio.test',
                'hobbies' => 'Painting',
                'sports' => 'Yoga',
                'spouse_data' => [],
                'kids' => [],
                'relatives' => [],
                'helpers' => [],
                'special_needs' => [],
                'vehicles' => [
                    ['type' => 'Sedan', 'brand' => 'Honda', 'model' => 'City', 'color' => 'Gray', 'plate' => 'ABC2025'],
                ],
                'emergency_contacts' => [
                    ['name' => 'Lea Gomez', 'relation' => 'Sister', 'contact' => '09181112222'],
                ],
            ]
        );

        UnitOwnerAssignment::query()->updateOrCreate(
            ['owner_id' => $owner->id, 'unit_id' => $ownerUnit->id],
            [
                'assigned_start' => '2024-01-01',
                'assigned_end' => null,
                'is_active' => true,
            ]
        );

        UnitOwnerAssignment::query()->updateOrCreate(
            ['owner_id' => $secondOwner->id, 'unit_id' => $secondOwnerUnit->id],
            [
                'assigned_start' => '2025-06-01',
                'assigned_end' => null,
                'is_active' => true,
            ]
        );

        $tenant = Tenant::query()->updateOrCreate(
            ['tower' => 'C', 'unit_label' => '312', 'last_name' => 'Dizon'],
            [
                'parking' => 'P3-02',
                'title' => 'Mrs.',
                'first_name' => 'Rica',
                'middle_name' => 'Fernandez',
                'birthdate' => '1992-11-06',
                'civil_status' => 'Married',
                'nationality' => 'Filipino',
                'company_name' => 'Global Tech Solutions',
                'profession' => 'Project Manager',
                'tin' => '456-123-789-111',
                'permanent_address' => 'Lapu-Lapu City',
                'mailing_address' => 'Amaia Steps Mandaue, Tower C Unit 312',
                'mobile_phone' => '09176667777',
                'home_phone' => '0326677889',
                'work_phone' => '0329988776',
                'email_personal' => 'rica.tenant@example.com',
                'email_work' => 'rica.dizon@globaltech.test',
                'hobbies' => 'Travel, Baking',
                'sports' => 'Tennis',
                'spouse_data' => [
                    'title' => 'Mr.',
                    'last_name' => 'Dizon',
                    'first_name' => 'Carlo',
                    'middle_name' => 'Fernandez',
                    'birthdate' => '1991-10-19',
                    'gender' => 'Male',
                    'civil_status' => 'Married',
                    'nationality' => 'Filipino',
                    'company_name' => 'Northpoint Logistics',
                    'profession' => 'Operations Lead',
                    'tin' => '654-321-987-222',
                    'mobile_phone' => '09178889999',
                    'home_phone' => '0327788990',
                    'work_phone' => '0321122334',
                    'email_personal' => 'carlo.tenant@example.com',
                    'email_work' => 'carlo.dizon@northpoint.test',
                    'hobbies' => 'Cycling',
                    'sports' => 'Basketball',
                ],
                'kids' => [
                    ['name' => 'Ella Dizon', 'gender' => 'F', 'age' => '6', 'birthdate' => '2019-08-08', 'grade' => 'Grade 1'],
                ],
                'relatives' => [
                    ['name' => 'Jonna Fernandez', 'age' => '24', 'relation' => 'Cousin'],
                ],
                'helpers' => [
                    ['name' => 'Mila Ramos', 'position' => 'Nanny', 'stayin' => 'Yes', 'stayout' => 'No', 'dayoff' => 'Saturday'],
                ],
                'special_needs' => [],
                'vehicles' => [
                    ['type' => 'Hatchback', 'brand' => 'Mazda', 'model' => '3', 'color' => 'Red', 'plate' => 'JDM3124'],
                ],
                'emergency_contacts' => [
                    ['name' => 'Nina Fernandez', 'relation' => 'Mother', 'contact' => '09170009999'],
                ],
            ]
        );

        $secondTenant = Tenant::query()->updateOrCreate(
            ['tower' => 'A', 'unit_label' => '118', 'last_name' => 'Uy'],
            [
                'parking' => 'P1-03',
                'title' => 'Mr.',
                'first_name' => 'Kevin',
                'middle_name' => 'Tan',
                'birthdate' => '1988-04-16',
                'civil_status' => 'Single',
                'nationality' => 'Filipino',
                'company_name' => 'Cebu Sales Hub',
                'profession' => 'Sales Director',
                'tin' => '789-456-123-333',
                'permanent_address' => 'Mabolo, Cebu City',
                'mailing_address' => 'Amaia Steps Mandaue, Tower A Unit 118',
                'mobile_phone' => '09179990000',
                'home_phone' => '0322233445',
                'work_phone' => '0325566778',
                'email_personal' => 'kevin.tenant@example.com',
                'email_work' => 'kevin.uy@saleshub.test',
                'hobbies' => 'Gaming',
                'sports' => 'Running',
                'spouse_data' => [],
                'kids' => [],
                'relatives' => [],
                'helpers' => [],
                'special_needs' => [],
                'vehicles' => [
                    ['type' => 'Pickup', 'brand' => 'Ford', 'model' => 'Ranger', 'color' => 'Blue', 'plate' => 'KUT1188'],
                ],
                'emergency_contacts' => [
                    ['name' => 'Diane Uy', 'relation' => 'Sister', 'contact' => '09173334444'],
                ],
            ]
        );

        Lease::query()->updateOrCreate(
            ['tenant_id' => $tenant->id, 'unit_id' => $tenantUnit->id],
            [
                'contract_start' => '2026-01-01',
                'contract_end' => '2027-01-01',
                'is_active' => true,
            ]
        );

        Lease::query()->updateOrCreate(
            ['tenant_id' => $secondTenant->id, 'unit_id' => $secondTenantUnit->id],
            [
                'contract_start' => '2025-09-01',
                'contract_end' => '2026-09-01',
                'is_active' => true,
            ]
        );
    }

    private function prepareUnits(): array
    {
        $unitColumns = Schema::getColumnListing('units');

        if (in_array('tower', $unitColumns, true) && in_array('unit_no', $unitColumns, true)) {
            $unitAttributes = in_array('status', $unitColumns, true)
                ? ['status' => 'Occupied']
                : [];

            return [
                Unit::query()->updateOrCreate(
                    ['tower' => 'Tower A', 'unit_no' => '101'],
                    $unitAttributes
                ),
                Unit::query()->updateOrCreate(
                    ['tower' => 'Tower B', 'unit_no' => '205'],
                    $unitAttributes
                ),
                Unit::query()->updateOrCreate(
                    ['tower' => 'Tower C', 'unit_no' => '312'],
                    $unitAttributes
                ),
                Unit::query()->updateOrCreate(
                    ['tower' => 'Tower A', 'unit_no' => '118'],
                    $unitAttributes
                ),
            ];
        }

        $units = Unit::query()->orderBy('id')->take(4)->get();
        while ($units->count() < 4) {
            Unit::query()->create([]);
            $units = Unit::query()->orderBy('id')->take(4)->get();
        }

        return $units->values()->all();
    }
}
