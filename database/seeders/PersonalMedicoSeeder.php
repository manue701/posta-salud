<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PersonalMedico;
use App\Models\User;

class PersonalMedicoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usuario = User::where('email', 'medico@posta.test')->first();
        PersonalMedico::factory()->create([
            'user_id'      => $usuario->id,
            'nombres'      => 'Rosa',
            'apellidos'    => 'Huamán Quispe',
            'especialidad' => 'Medicina general',
        ]);
        
        PersonalMedico::factory()->count(4)->create();
        PersonalMedico::factory()->inactivo()->create(); // Para probar RN04
    }
}
