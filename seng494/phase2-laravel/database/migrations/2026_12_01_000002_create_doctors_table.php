<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('specialty', 100);
            $table->string('email', 150)->unique();
            $table->string('phone', 20)->nullable();
            $table->text('bio')->nullable();
            $table->string('photo_path')->nullable(); // file on the "public" disk
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
