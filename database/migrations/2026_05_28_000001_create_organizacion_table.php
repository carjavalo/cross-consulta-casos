<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('organizacion', function (Blueprint $table) {
            $table->string('orgacodigos')->primary();
            $table->string('organombres');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizacion');
    }
};
