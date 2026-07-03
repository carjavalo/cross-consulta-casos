<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('segurisocial', function (Blueprint $table) {
            $table->string('sesocodigos')->primary();
            $table->string('sesonombres');
            $table->timestamps();
        });

        Schema::create('condiusuario', function (Blueprint $table) {
            $table->string('couscodigos')->primary();
            $table->string('cousnombres');
            $table->timestamps();
        });

        Schema::create('localizacion', function (Blueprint $table) {
            $table->string('locacodigos')->primary();
            $table->string('locanombres');
            $table->timestamps();
        });

        Schema::create('mediorecepcion', function (Blueprint $table) {
            $table->string('merecodigos')->primary();
            $table->string('merenombres');
            $table->timestamps();
        });

        Schema::create('ipsservicio', function (Blueprint $table) {
            $table->string('ipsecodigos')->primary();
            $table->string('ipsenombres');
            $table->timestamps();
        });

        Schema::create('tipoorden', function (Blueprint $table) {
            $table->string('tiorcodigos')->primary();
            $table->string('tiornombres');
            $table->timestamps();
        });

        Schema::create('estadoacta', function (Blueprint $table) {
            $table->string('esaccodigos')->primary();
            $table->string('esacnombres');
            $table->timestamps();
        });

        Schema::create('prioridad', function (Blueprint $table) {
            $table->string('priocodigos')->primary();
            $table->string('prionombres');
            $table->timestamps();
        });

        Schema::create('infractor', function (Blueprint $table) {
            $table->string('infrcodigos')->primary();
            $table->string('infrnombres');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('infractor');
        Schema::dropIfExists('prioridad');
        Schema::dropIfExists('estadoacta');
        Schema::dropIfExists('tipoorden');
        Schema::dropIfExists('ipsservicio');
        Schema::dropIfExists('mediorecepcion');
        Schema::dropIfExists('localizacion');
        Schema::dropIfExists('condiusuario');
        Schema::dropIfExists('segurisocial');
    }
};
