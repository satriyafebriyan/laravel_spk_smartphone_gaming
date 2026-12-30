<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ahp_comparisons', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('row_index');
            $table->unsignedTinyInteger('col_index');
            $table->double('value');
            $table->timestamps();

            $table->unique(['row_index', 'col_index']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ahp_comparisons');
    }
};
