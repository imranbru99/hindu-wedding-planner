<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vivaha_plans', function (Blueprint $table) {
            $table->id();
            $table->string('couple_names');
            $table->dateTime('muhurta_on')->nullable();
            $table->string('priest_name');
            $table->string('mandap');
            $table->boolean('families_told')->default(false);
            $table->string('city_name');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vivaha_plans');
    }
};
