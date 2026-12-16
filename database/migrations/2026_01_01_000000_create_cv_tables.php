<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('users', function(Blueprint $t) { $t->id(); $t->string('name'); $t->string('email')->unique(); $t->string('password'); $t->timestamps(); });
        Schema::create('perfiles', function(Blueprint $t) { $t->id(); $t->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete(); $t->string('nombre'); $t->string('foto')->nullable(); $t->text('descripcion')->nullable(); $t->text('formacion')->nullable(); $t->timestamps(); });
        foreach (['cursos','habilidades','experiencias','proyectos'] as $tabla) {
            Schema::create($tabla, function(Blueprint $t) { $t->id(); $t->foreignId('perfil_id')->constrained('perfiles')->cascadeOnDelete(); $t->string('titulo'); $t->text('descripcion')->nullable(); $t->timestamps(); });
        }
        Schema::create('tokens_revocados', function(Blueprint $t) { $t->string('jti')->primary(); $t->unsignedBigInteger('exp'); });
    }
    public function down(): void { foreach (['tokens_revocados','proyectos','experiencias','habilidades','cursos','perfiles','users'] as $tabla) Schema::dropIfExists($tabla); }
};
