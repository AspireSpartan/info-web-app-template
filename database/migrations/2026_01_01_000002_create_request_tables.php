<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_permits', function (Blueprint $table) {
            $table->id();
            $this->requestColumns($table);
            $table->string('business_name');
            $table->string('business_type');
            $table->string('business_barangay');
            $table->string('business_address');
            $table->string('business_phone')->nullable();
            $table->string('business_email');
            $table->string('owner_first_name');
            $table->string('owner_last_name');
            $table->string('owner_address');
            $table->string('owner_phone');
            $table->string('owner_email');
            $table->text('business_activity');
            $table->decimal('capitalization', 15, 2);
        });

        Schema::create('cedula_applications', function (Blueprint $table) {
            $table->id();
            $this->requestColumns($table);
            $table->string('last_name');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('suffix')->nullable();
            $table->string('barangay');
            $table->string('residential_address');
            $table->date('date_of_birth');
            $table->string('place_of_birth');
            $table->string('citizenship');
            $table->string('civil_status');
            $table->string('profession');
            $table->decimal('gross_annual_income', 15, 2);
            $table->decimal('community_tax_due', 10, 2);
        });

        Schema::create('concerns', function (Blueprint $table) {
            $table->id();
            $this->requestColumns($table);
            $table->string('priority')->default('normal');
            $table->string('reporter_name');
            $table->string('reporter_email');
            $table->string('reporter_phone')->nullable();
            $table->string('reporter_address')->nullable();
            $table->date('concern_date');
            $table->string('concern_time', 5)->nullable();
            $table->string('concern_barangay');
            $table->string('concern_place')->nullable();
            $table->text('concern_description');
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject');
            $table->text('message');
            $table->timestamp('read_at')->nullable()->index();
            $table->boolean('is_sample')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['business_permits', 'cedula_applications', 'concerns', 'contact_messages'] as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function requestColumns(Blueprint $table): void
    {
        $table->string('reference', 20)->unique();
        $table->string('status')->default('pending')->index();
        $table->boolean('is_sample')->default(false);
        $table->timestamps();
    }
};
