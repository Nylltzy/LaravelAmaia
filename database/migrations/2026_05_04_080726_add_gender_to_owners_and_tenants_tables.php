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
        Schema::table('owners', function (Blueprint $table) {
            $table->string('gender', 30)->nullable()->after('birthdate');
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->string('gender', 30)->nullable()->after('birthdate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('owners', function (Blueprint $table) {
            $table->dropColumn('gender');
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn('gender');
        });
    }
};
