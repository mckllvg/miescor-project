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
        Schema::create('sap_users', function (Blueprint $table) {
            $table->id();
            $table->string('user_name')->unique();
            $table->string('complete_name')->nullable();
            $table->string('cost_center')->nullable();
            $table->string('wbs')->nullable();
            $table->string('company')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sap_users');
    }
};
