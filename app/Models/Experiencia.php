<?php
namespace App\Models;
class Experiencia extends \Illuminate\Database\Eloquent\Model {
    protected $table='experiencias';
    protected $fillable=['titulo','descripcion'];
    public function perfil() { return $this->belongsTo(Perfil::class); }
}
