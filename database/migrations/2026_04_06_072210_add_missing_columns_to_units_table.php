<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('units', 'tower')) {
            Schema::table('units', function (Blueprint $table): void {
                $table->string('tower', 20)->nullable()->after('id');
            });
        }

        if (! Schema::hasColumn('units', 'unit_no')) {
            Schema::table('units', function (Blueprint $table): void {
                $table->string('unit_no', 20)->nullable()->after('tower');
            });
        }

        if (! Schema::hasColumn('units', 'status')) {
            Schema::table('units', function (Blueprint $table): void {
                $table->enum('status', ['Occupied', 'Vacant', 'Maintenance'])->default('Vacant')->after('unit_no');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('units', function (Blueprint $table): void {
            if (Schema::hasColumn('units', 'status')) {
                $table->dropColumn('status');
            }

            if (Schema::hasColumn('units', 'unit_no')) {
                $table->dropColumn('unit_no');
            }

            if (Schema::hasColumn('units', 'tower')) {
                $table->dropColumn('tower');
            }
        });
    }
};
