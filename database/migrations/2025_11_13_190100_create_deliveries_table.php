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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->string('gender', 255);
            $table->string('birth_date', 255);
            $table->string('vehicle_type', 255);
            $table->string('dni_document_front', 255);
            $table->string('dni_document_back', 255);
            $table->string('driving_license', 255);
            $table->string('transit_license', 255);
            $table->string('mandatory_insurance', 255);
            $table->string('profile_photo', 255);
            $table->foreignId('users_iduser')->nullable()->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
