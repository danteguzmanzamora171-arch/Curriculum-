<?php
namespace App\Models;
class Proyecto extends \Illuminate\Database\Eloquent\Model {
    protected $table='proyectos';
    protected $fillable=['titulo','descripcion'];
    public function perfil() { return $this->belongsTo(Perfil::class); }
}
