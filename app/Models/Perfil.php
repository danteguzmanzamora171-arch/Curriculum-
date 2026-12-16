<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Perfil extends Model {
    protected $table='perfiles';
    protected $fillable=['user_id','nombre','foto','descripcion','formacion','informacion_personal'];
    protected $hidden=['user_id'];
    public function user() { return $this->belongsTo(User::class); }
    public function cursos() { return $this->hasMany(Curso::class); }
    public function habilidades() { return $this->hasMany(Habilidad::class); }
    public function experiencias() { return $this->hasMany(Experiencia::class); }
    public function proyectos() { return $this->hasMany(Proyecto::class); }
}
