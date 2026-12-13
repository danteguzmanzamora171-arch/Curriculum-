<?php
namespace App\Http\Controllers;
use App\Models\Perfil;
use Illuminate\Http\Request;
class PerfilController {
    public function index() { return response()->json(Perfil::all()); }
    public function show($id) { return response()->json(Perfil::with(['cursos','habilidades','experiencias','proyectos'])->findOrFail($id)); }
    public function update(Request $r,$id) {
        $perfil=Perfil::findOrFail($id); abort_unless($perfil->user_id===$r->user()->id,403);
        $data=$r->validate(['nombre'=>'sometimes|required|string|max:150','descripcion'=>'nullable|string|max:3000','formacion'=>'nullable|string|max:3000','informacion_personal'=>'nullable|string|max:3000']);
        $perfil->update($data); return response()->json($perfil);
    }
}
