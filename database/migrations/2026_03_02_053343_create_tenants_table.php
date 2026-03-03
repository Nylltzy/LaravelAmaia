<?php
// create_tenants_table
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('unit_label', 50)->nullable();
            $table->string('tower', 20)->nullable();
            $table->string('parking', 50)->nullable();

            $table->string('title', 30)->nullable();
            $table->string('first_name', 100)->nullable();
            $table->string('middle_name', 100)->nullable();
            $table->string('last_name', 100)->nullable();
            $table->date('birthdate')->nullable();
            $table->string('civil_status', 50)->nullable();
            $table->string('nationality', 80)->nullable();
            $table->string('acr_no', 80)->nullable();
            $table->string('company_name', 150)->nullable();
            $table->string('profession', 120)->nullable();
            $table->string('tin', 80)->nullable();

            $table->string('permanent_address')->nullable();
            $table->string('mailing_address')->nullable();
            $table->string('mobile_phone', 30)->nullable();
            $table->string('home_phone', 30)->nullable();
            $table->string('work_phone', 30)->nullable();
            $table->string('email_personal', 150)->nullable();
            $table->string('email_work', 150)->nullable();
            $table->string('hobbies')->nullable();
            $table->string('sports')->nullable();

            $table->json('spouse_data')->nullable();
            $table->json('kids')->nullable();
            $table->json('relatives')->nullable();
            $table->json('helpers')->nullable();
            $table->json('special_needs')->nullable();
            $table->json('vehicles')->nullable();
            $table->json('emergency_contacts')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['last_name', 'first_name']);
            $table->index(['tower', 'unit_label']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('tenants');
    }
};
