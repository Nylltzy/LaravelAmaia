<?php
// create_units_table
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('tower', 20);
            $table->string('unit_no', 20);
            $table->enum('status', ['Occupied', 'Vacant', 'Maintenance'])->default('Vacant');
            $table->timestamps();

            $table->unique(['tower', 'unit_no']);
            $table->index('status');
        });
    }

    public function down(): void {
        Schema::dropIfExists('units');
    }
};
