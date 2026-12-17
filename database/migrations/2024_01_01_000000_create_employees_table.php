<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->unique();
            $table->string('full_name');
            $table->string('photo')->nullable();
            $table->unsignedTinyInteger('productivity')->default(0);
            $table->unsignedTinyInteger('safety')->default(0);
            $table->unsignedTinyInteger('quality')->default(0);
            $table->unsignedTinyInteger('compliance')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
