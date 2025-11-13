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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('company_name', 255);
            $table->string('legal_representative_name', 255);
            $table->string('legal_representative_lastname', 255);
            $table->string('legal_representative_dni', 255);
            $table->string('nit', 255);
            $table->string('person_type', 255);
            $table->string('legal_representative_email', 255);
            $table->string('legal_name_company', 255);
            $table->string('legal_and_conditions', 255);
            $table->string('processing_of_personal_data', 255);
            $table->string('pdf_single_tax_registry', 255);
            $table->string('pdf_bank_certificate', 255);
            $table->string('pdf_legal_representative', 255);
            $table->string('profile_photo', 255);
            $table->string('account_holder_name', 255);
            $table->string('account_holder_lastname', 255);
            $table->string('bank_name', 255);
            $table->string('account_type', 255);
            $table->string('account_number', 255);
            $table->string('billing_address', 255);
            $table->string('billing_contact_phone_number', 255);
            $table->string('billing_contact_email', 255);
            $table->foreignId('users_iduser')->nullable()->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
