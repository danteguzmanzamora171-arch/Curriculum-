<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class RecursoController {
    private function recursos(Request $r) { return $r->user()->perfil->{$r->route('tipo')}(); }
    public function index(Request $r) { return response()->json($this->recursos($r)->get()); }
    public function store(Request $r) { return response()->json($this->recursos($r)->create($this->datos($r)),201); }
    public function update(Request $r,$id) { $item=$this->recursos($r)->findOrFail($id); $item->update($this->datos($r)); return response()->json($item); }
    public function destroy(Request $r,$id) { $this->recursos($r)->findOrFail($id)->delete(); return response()->json(['message'=>'Eliminado']); }
    private function datos(Request $r) { return $r->validate(['titulo'=>'required|string|max:150','descripcion'=>'nullable|string|max:3000']); }
}
