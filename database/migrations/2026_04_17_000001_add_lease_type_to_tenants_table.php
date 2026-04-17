<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('tenants', 'lease_type')) {
            Schema::table('tenants', function (Blueprint $table) {
                $table->string('lease_type', 20)->nullable()->after('parking');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tenants', 'lease_type')) {
            Schema::table('tenants', function (Blueprint $table) {
                $table->dropColumn('lease_type');
            });
        }
    }
};
