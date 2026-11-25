<?php

namespace Database\Seeders;

use App\Models\Especialidad;
use Illuminate\Database\Seeder;

class EspecialidadSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['nombre' => 'Medicina general', 'descripcion' => 'Atención médica general.'],
            ['nombre' => 'Pediatría', 'descripcion' => 'Atención de niños y adolescentes.'],
            ['nombre' => 'Odontología', 'descripcion' => 'Atención de salud oral.'],
            ['nombre' => 'Dermatología', 'descripcion' => 'Atención de enfermedades de la piel.'],
        ] as $especialidad) {
            Especialidad::firstOrCreate(['nombre' => $especialidad['nombre']], ['descripcion' => $especialidad['descripcion']]);
        }
    }
}
