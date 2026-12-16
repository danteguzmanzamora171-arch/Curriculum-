<?php
namespace App\Models;
class Habilidad extends \Illuminate\Database\Eloquent\Model {
    protected $table='habilidades';
    protected $fillable=['titulo','descripcion'];
    public function perfil() { return $this->belongsTo(Perfil::class); }
}
