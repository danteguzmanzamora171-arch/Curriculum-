<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    private const PASSWORD_HASHES = [
        'martin' => '$2y$12$oyovVFJeNUAAnpaP.GOPv.u1JqpJyJoEmFiFIe2ISpXm48Wcg9Wii',
        'dante' => '$2y$12$kyq.SCeOiEV1whj8uWnBnOQcAwrjWjRksOtyXp6viQSYY4A.kUwFG',
    ];

    public function run(): void
    {
        $profiles = json_decode(file_get_contents(__DIR__.'/perfiles.json'), true, 512, JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($profiles) {
            foreach ($profiles as $username => $data) {
                $user = User::firstOrCreate(['email' => $username.'@cv.test'], [
                    'name' => $data['nombre'],
                    'password' => self::PASSWORD_HASHES[$username],
                ]);

                // Actualizar solo las cuentas que conservan la clave de prueba anterior.
                if (!$user->wasRecentlyCreated && Hash::check('DemoCV-'.$username.'-2026', $user->password)) {
                    $user->update(['password' => self::PASSWORD_HASHES[$username]]);
                }

                // Docker ejecuta este seeder en cada inicio. Conservar las ediciones locales.
                if ($user->perfil()->exists()) {
                    continue;
                }

                $sections = ['cursos', 'habilidades', 'experiencias', 'proyectos'];
                $profile = $user->perfil()->create(array_diff_key($data, array_flip($sections)));
                foreach ($sections as $section) {
                    $profile->{$section}()->createMany($data[$section]);
                }
            }
        });
    }
}
