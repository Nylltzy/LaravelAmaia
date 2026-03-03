<?php
// create_unit_history_entries_table
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('unit_history_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->enum('role', ['owner', 'tenant']);
            $table->string('person_name');
            $table->string('tower', 20)->nullable();
            $table->string('unit_no', 20)->nullable();
            $table->date('contract_start')->nullable();
            $table->date('contract_end')->nullable();
            $table->json('metadata')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['unit_id', 'role', 'created_at']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('unit_history_entries');
    }
};
