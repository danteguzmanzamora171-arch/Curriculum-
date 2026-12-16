<?php
namespace App\Models;
class Curso extends \Illuminate\Database\Eloquent\Model {
    protected $table='cursos';
    protected $fillable=['titulo','descripcion'];
    public function perfil() { return $this->belongsTo(Perfil::class); }
}
