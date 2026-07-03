<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('proceso', function (Blueprint $table) {
            $table->string('proccodigos')->primary();
            $table->string('procnombres');
            $table->string('orgacodigos');
            $table->foreign('orgacodigos')->references('orgacodigos')->on('organizacion');
            $table->timestamps();
        });

        Schema::create('evento', function (Blueprint $table) {
            $table->string('tiorcodigos');
            $table->string('evencodigos');
            $table->string('evennombres');
            $table->primary(['tiorcodigos', 'evencodigos']);
            $table->foreign('tiorcodigos')->references('tiorcodigos')->on('tipoorden');
            $table->timestamps();
        });

        Schema::create('causa', function (Blueprint $table) {
            $table->string('tiorcodigos');
            $table->string('evencodigos');
            $table->string('causcodigos');
            $table->string('causnombres');
            $table->primary(['tiorcodigos', 'evencodigos', 'causcodigos']);
            $table->foreign(['tiorcodigos', 'evencodigos'])->references(['tiorcodigos', 'evencodigos'])->on('evento');
            $table->timestamps();
        });

        Schema::create('tarea', function (Blueprint $table) {
            $table->string('tarecodigos')->primary();
            $table->string('tarenombres');
            $table->timestamps();
        });

        Schema::create('paciente', function (Blueprint $table) {
            $table->string('paciindentis')->primary();
            $table->string('paciprinoms')->nullable();
            $table->string('pacisegnoms')->nullable();
            $table->string('pacipriapes')->nullable();
            $table->string('pacisegapes')->nullable();
            $table->string('pacitelefons')->nullable();
            $table->string('pacinumcels')->nullable();
            $table->string('pacihisclis')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paciente');
        Schema::dropIfExists('tarea');
        Schema::dropIfExists('causa');
        Schema::dropIfExists('evento');
        Schema::dropIfExists('proceso');
    }
};
