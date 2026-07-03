<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orden', function (Blueprint $table) {
            $table->string('ordenumeros')->primary();
            $table->string('proccodigos');
            $table->string('ordesitiejes'); // área causante (orgacodigos)
            $table->string('usuacodigos')->nullable();
            $table->string('ordeestaacs')->nullable(); // estado actual
            $table->string('ordeestaans')->nullable(); // estado anterior
            $table->text('ordeobservs')->nullable();
            $table->timestamp('ordefecingd')->nullable(); // fecha digitación
            $table->timestamp('ordefecregd')->nullable(); // fecha registro
            $table->timestamp('ordefecvend')->nullable(); // fecha vencimiento
            $table->timestamp('ordefecfinad')->nullable(); // fecha finalización
            $table->timestamp('ordefecentn')->nullable(); // fecha entrega
            $table->string('oremnumsegs')->nullable(); // número de caso asociado
            $table->foreign('proccodigos')->references('proccodigos')->on('proceso');
            $table->foreign('ordesitiejes')->references('orgacodigos')->on('organizacion');
            $table->timestamps();
        });

        Schema::create('ordenempresa', function (Blueprint $table) {
            $table->string('ordenumeros')->primary();
            $table->string('contidentis')->nullable(); // acudiente/reclamante
            $table->string('priocodigos')->nullable();
            $table->string('tiorcodigos')->nullable();
            $table->string('evencodigos')->nullable();
            $table->string('causcodigos')->nullable();
            $table->string('orgacodigos')->nullable(); // dependencia
            $table->string('merecodigos')->nullable(); // medio recepción
            $table->string('locacodigos')->nullable();
            $table->string('oremradicas')->nullable(); // calificación prospecto
            $table->string('oremsolucios')->nullable();
            $table->string('infrcodigos')->nullable(); // persona/entidad denunciada
            $table->string('paciindentis')->nullable(); // paciente
            $table->string('sesocodigos')->nullable(); // seguridad social
            $table->string('couscodigos')->nullable(); // condición del usuario
            $table->string('ipsecodigos')->nullable(); // eps
            $table->foreign('ordenumeros')->references('ordenumeros')->on('orden')->onDelete('cascade');
            $table->foreign('orgacodigos')->references('orgacodigos')->on('organizacion');
            $table->foreign('merecodigos')->references('merecodigos')->on('mediorecepcion');
            $table->foreign('locacodigos')->references('locacodigos')->on('localizacion');
            $table->foreign('paciindentis')->references('paciindentis')->on('paciente');
            $table->foreign('sesocodigos')->references('sesocodigos')->on('segurisocial');
            $table->foreign('couscodigos')->references('couscodigos')->on('condiusuario');
            $table->foreign('ipsecodigos')->references('ipsecodigos')->on('ipsservicio');
            $table->foreign('infrcodigos')->references('infrcodigos')->on('infractor');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenempresa');
        Schema::dropIfExists('orden');
    }
};
