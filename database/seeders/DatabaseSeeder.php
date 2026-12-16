<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        foreach ([['Martín Vásquez Peñaloza','martin','martin.webp'],['Dante Guzmán Zamora','dante','dante.webp']] as [$nombre,$usuario,$foto]) {
            $user=User::firstOrCreate(['email'=>$usuario.'@cv.test'], ['name'=>$nombre,'password'=>Hash::make('DemoCV-'.$usuario.'-2026')]);
            $user->perfil()->firstOrCreate([], ['nombre'=>$nombre,'foto'=>'/photos/'.$foto,'descripcion'=>'Estudiante de Ingeniería Civil Informática.','formacion'=>null]);
        }
    }
}
