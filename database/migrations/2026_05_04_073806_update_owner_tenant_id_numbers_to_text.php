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
            $table->text('acr_no')->nullable()->change();
            $table->text('tin')->nullable()->change();
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->text('acr_no')->nullable()->change();
            $table->text('tin')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('owners', function (Blueprint $table) {
            $table->string('acr_no', 80)->nullable()->change();
            $table->string('tin', 80)->nullable()->change();
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->string('acr_no', 80)->nullable()->change();
            $table->string('tin', 80)->nullable()->change();
        });
    }
};
