<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class TowerTwoUnitSeeder extends Seeder
{
    public function run(): void
    {
        Unit::query()
            ->where(function ($query): void {
                $query
                    ->where('unit_no', 'like', '%04')
                    ->orWhere('unit_no', 'like', '%13');
            })
            ->delete();

        $towerTwoLegacyUnits = [
            '201',
            '202',
            '203',
            '205',
            '206',
            '207',
            '208',
            '209',
            '210',
            '211',
            '212',
            '214',
            '215',
            '216',
            '217',
            '218',
            '219',
            '220',
            '221',
            '222',
            '223',
            '224',
            '225',
            '226',
            '227',
            '228',
            '229',
            '230',
            '231',
            '232',
            '233',
            '234',
            '235',
            '236',
            '237',
            '238',
        ];

        foreach ($towerTwoLegacyUnits as $unitNumber) {
            Unit::query()->firstOrCreate(
                [
                    'tower' => 'Tower 2',
                    'unit_no' => $unitNumber,
                ],
                [
                    'status' => 'Vacant',
                ]
            );
        }

        $sharedTowerUnits = $this->buildSharedUnitNumbers();

        foreach (['Tower 1', 'Tower 2'] as $tower) {
            foreach ($sharedTowerUnits as $unitNumber) {
                Unit::query()->firstOrCreate(
                    [
                        'tower' => $tower,
                        'unit_no' => $unitNumber,
                    ],
                    [
                        'status' => 'Vacant',
                    ]
                );
            }
        }
    }

    private function buildSharedUnitNumbers(): array
    {
        $unitNumbers = [];

        foreach ([300, 400, 500, 600, 700, 800, 900] as $floorBase) {
            for ($offset = 1; $offset <= 38; $offset++) {
                if (in_array($offset, [4, 13], true)) {
                    continue;
                }

                $unitNumbers[] = (string) ($floorBase + $offset);
            }
        }

        return $unitNumbers;
    }
}
