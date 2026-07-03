<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('acta', function (Blueprint $table) {
            $table->string('actacodigos')->primary();
            $table->string('ordenumeros');
            $table->string('tarecodigos');
            $table->string('actaestacts')->nullable();
            $table->timestamp('actafechingn')->nullable(); // fecha ingreso
            $table->timestamp('actafechinin')->nullable(); // fecha inicio
            $table->timestamp('actafechvenn')->nullable(); // fecha vencimiento
            $table->string('usuacodigos')->nullable();
            $table->string('orgacodigos')->nullable();
            $table->char('actaactivas', 1)->default('A'); // A=activo, I=inactivo
            $table->foreign('ordenumeros')->references('ordenumeros')->on('orden')->onDelete('cascade');
            $table->foreign('tarecodigos')->references('tarecodigos')->on('tarea');
            $table->foreign('actaestacts')->references('esaccodigos')->on('estadoacta');
            $table->foreign('orgacodigos')->references('orgacodigos')->on('organizacion');
            $table->timestamps();
        });

        Schema::create('actaempresa', function (Blueprint $table) {
            $table->string('acemnumeros')->primary();
            $table->string('actacodigos');
            $table->string('esaccodigos')->nullable();
            $table->timestamp('acemfeccren')->nullable(); // fecha creación
            $table->timestamp('acemfecaten')->nullable(); // fecha atención
            $table->integer('acemhorainn')->nullable(); // hora inicio (en segundos)
            $table->integer('acemhorafin')->nullable(); // hora fin (en segundos)
            $table->string('orgacodigos')->nullable();
            $table->string('acemusuars')->nullable(); // código de grupo de usuarios
            $table->text('acemobservas')->nullable();
            $table->string('acemradicas')->nullable(); // radicación
            $table->char('acemactivas', 1)->default('A');
            $table->foreign('actacodigos')->references('actacodigos')->on('acta')->onDelete('cascade');
            $table->foreign('esaccodigos')->references('esaccodigos')->on('estadoacta');
            $table->foreign('orgacodigos')->references('orgacodigos')->on('organizacion');
            $table->timestamps();
        });

        Schema::create('transferencia', function (Blueprint $table) {
            $table->id();
            $table->string('actacodigos');
            $table->string('orgacodigos')->nullable();
            $table->timestamp('trtafechan')->nullable(); // fecha traslado
            $table->text('trtaobservas')->nullable();
            $table->foreign('actacodigos')->references('actacodigos')->on('acta')->onDelete('cascade');
            $table->foreign('orgacodigos')->references('orgacodigos')->on('organizacion');
            $table->timestamps();
        });

        Schema::create('actividad', function (Blueprint $table) {
            $table->string('acticodigos')->primary();
            $table->string('actinombres');
            $table->timestamps();
        });

        Schema::create('activiact', function (Blueprint $table) {
            $table->id();
            $table->string('acemnumeros');
            $table->string('acticodigos');
            $table->foreign('acemnumeros')->references('acemnumeros')->on('actaempresa')->onDelete('cascade');
            $table->foreign('acticodigos')->references('acticodigos')->on('actividad');
            $table->timestamps();
        });

        Schema::create('anexos', function (Blueprint $table) {
            $table->id();
            $table->string('ordenumeros');
            $table->string('anexnombarch'); // nombre del archivo
            $table->string('anexrutaarch')->nullable(); // ruta
            $table->foreign('ordenumeros')->references('ordenumeros')->on('orden')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('archivos', function (Blueprint $table) {
            $table->string('archcodigon')->primary();
            $table->string('archnombres');
            $table->string('archtipo')->nullable(); // tipo (atencion, etc.)
            $table->string('archrelacion')->nullable(); // id relación (ej: acemnumeros)
            $table->string('archruta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('archivos');
        Schema::dropIfExists('anexos');
        Schema::dropIfExists('activiact');
        Schema::dropIfExists('actividad');
        Schema::dropIfExists('transferencia');
        Schema::dropIfExists('actaempresa');
        Schema::dropIfExists('acta');
    }
};
