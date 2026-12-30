<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('smartphones', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 24);
            $table->string('nama', 160);
            $table->unsignedBigInteger('antutu');
            $table->double('ram');
            $table->double('storage');
            $table->double('baterai');
            $table->double('refresh_rate');
            $table->unsignedBigInteger('harga');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smartphones');
    }
};
