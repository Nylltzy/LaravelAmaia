<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('units')) {
            return;
        }

        DB::transaction(function (): void {
            DB::table('units')
                ->whereNull('tower')
                ->orWhereNull('unit_no')
                ->delete();

            $duplicateGroups = DB::table('units')
                ->select('tower', 'unit_no')
                ->selectRaw('COUNT(*) as aggregate')
                ->groupBy('tower', 'unit_no')
                ->havingRaw('COUNT(*) > 1')
                ->get();

            foreach ($duplicateGroups as $group) {
                $rows = DB::table('units')
                    ->where('tower', $group->tower)
                    ->where('unit_no', $group->unit_no)
                    ->orderByRaw("CASE WHEN status = 'Occupied' THEN 0 WHEN status IN ('Maintenance', 'Under Maintenance') THEN 1 ELSE 2 END")
                    ->orderBy('id')
                    ->get(['id', 'status']);

                $keepId = $rows->first()?->id;

                if (! $keepId) {
                    continue;
                }

                $duplicateIds = $rows
                    ->pluck('id')
                    ->filter(fn (int $id): bool => $id !== $keepId)
                    ->values();

                if ($duplicateIds->isEmpty()) {
                    continue;
                }

                DB::table('documents')
                    ->whereIn('unit_id', $duplicateIds->all())
                    ->update(['unit_id' => $keepId]);

                DB::table('units')
                    ->whereIn('id', $duplicateIds->all())
                    ->delete();
            }
        });

        $this->dropLegacyUniqueIndexIfPresent();

        Schema::table('units', function (Blueprint $table): void {
            $table->unique(['tower', 'unit_no'], 'units_tower_unit_no_unique');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('units')) {
            return;
        }

        $this->dropLegacyUniqueIndexIfPresent();
    }

    private function dropLegacyUniqueIndexIfPresent(): void
    {
        $driver = DB::getDriverName();

        /** @var Collection<int, object> $indexes */
        $indexes = match ($driver) {
            'sqlite' => collect(DB::select("PRAGMA index_list('units')")),
            default => collect(DB::select('SHOW INDEX FROM units')),
        };

        $indexNameColumn = $driver === 'sqlite' ? 'name' : 'Key_name';

        $hasCompositeUnique = $indexes
            ->where($indexNameColumn, 'units_tower_unit_no_unique')
            ->count() > 0;

        if (! $hasCompositeUnique) {
            return;
        }

        Schema::table('units', function (Blueprint $table): void {
            $table->dropUnique('units_tower_unit_no_unique');
        });
    }
};
