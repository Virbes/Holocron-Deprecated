<?php

namespace Database\Seeders;

use App\Models\EventType;
use Illuminate\Database\Seeder;

class EventTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EventType::insert([
            [
                'name' => 'Carrera',
                'description' => 'Eventos de running en diferentes distancias: 5K, 10K, media maratón, maratón, etc.',
            ],
            [
                'name' => 'Ciclismo',
                'description' => 'Eventos de ciclismo en ruta, montaña o pista.',
            ],
            [
                'name' => 'Natación',
                'description' => 'Competencias de natación en piscina o aguas abiertas.',
            ],
            [
                'name' => 'Triatlón',
                'description' => 'Combinación de natación, ciclismo y carrera a pie.',
            ],
            [
                'name' => 'Duatlón',
                'description' => 'Competencias que combinan carrera y ciclismo.',
            ],
            [
                'name' => 'Trail Running',
                'description' => 'Carreras por senderos y terrenos naturales.',
            ],
            [
                'name' => 'Marcha atlética',
                'description' => 'Competencias de caminata rápida bajo reglas específicas.',
            ],
            [
                'name' => 'Aventuras y Reto',
                'description' => 'Eventos multideportivos o de resistencia que incluyen orientación y obstáculos.',
            ],
        ]);
    }
}
