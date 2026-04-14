<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('units')) {
            return;
        }

        DB::table('units')
            ->whereNull('tower')
            ->orWhereNull('unit_no')
            ->delete();

        $timestamp = Carbon::now();

        DB::table('units')->upsert(
            $this->buildUnitInventory($timestamp),
            ['tower', 'unit_no'],
            ['updated_at']
        );
    }

    public function down(): void
    {
        if (! Schema::hasTable('units')) {
            return;
        }

        foreach (['Tower 1', 'Tower 2'] as $tower) {
            DB::table('units')
                ->where('tower', $tower)
                ->whereIn('unit_no', $this->buildUnitNumbers())
                ->delete();
        }
    }

    /**
     * @return array<int, array{tower: string, unit_no: string, status: string, created_at: \Illuminate\Support\Carbon, updated_at: \Illuminate\Support\Carbon}>
     */
    private function buildUnitInventory(Carbon $timestamp): array
    {
        $records = [];

        foreach (['Tower 1', 'Tower 2'] as $tower) {
            foreach ($this->buildUnitNumbers() as $unitNumber) {
                $records[] = [
                    'tower' => $tower,
                    'unit_no' => $unitNumber,
                    'status' => 'Vacant',
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ];
            }
        }

        return $records;
    }

    /**
     * @return array<int, string>
     */
    private function buildUnitNumbers(): array
    {
        $unitNumbers = [];
        $skippedSuffixes = [4, 13];

        foreach (range(2, 9) as $floor) {
            foreach (range(1, 38) as $suffix) {
                if (in_array($suffix, $skippedSuffixes, true)) {
                    continue;
                }

                $unitNumbers[] = sprintf('%d%02d', $floor, $suffix);
            }
        }

        return $unitNumbers;
    }
};
