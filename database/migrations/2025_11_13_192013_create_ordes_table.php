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
        Schema::create('ordes', function (Blueprint $table) {
            $table->id();
            $table->string('date');
            $table->string('name_customer', 255);
            $table->string('address', 255);
            $table->string('phone', 255);
            $table->string('status', 255);
            $table->string('quantity', 255);
            $table->foreignId('products_idproduct')->constrained('products')->onDelete('cascade');
            $table->foreignId('services_idservice')->constrained('services')->onDelete('cascade');
            $table->foreignId('companies_idcompany')->constrained('companies')->onDelete('cascade');
            $table->foreignId('users_iduser')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordes');
    }
};
