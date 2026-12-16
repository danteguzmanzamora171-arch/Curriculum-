<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('perfiles', function (Blueprint $table) {
            $table->text('informacion_personal')->nullable();
        });

        // Conservar el contenido de la tarjeta anterior en los perfiles existentes.
        foreach (DB::table('perfiles')->get() as $perfil) {
            $texto = "Nombre completo: ".$perfil->nombre;
            if ($perfil->descripcion) {
                $texto .= "\nPresentación profesional: ".$perfil->descripcion;
            }
            DB::table('perfiles')->where('id', $perfil->id)->update(['informacion_personal' => $texto]);
        }
    }

    public function down(): void {
        Schema::table('perfiles', function (Blueprint $table) {
            $table->dropColumn('informacion_personal');
        });
    }
};
