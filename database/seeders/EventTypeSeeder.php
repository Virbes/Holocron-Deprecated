<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Domains\Events\Models\EventType;

class EventTypeSeeder extends Seeder
{
    public function run(): void
    {
        EventType::insert([
            [
                'name' => 'Carrera',
                'slug' => EventType::generateSlug('carrera'),
                'description' => 'Eventos de running en diferentes distancias: 5K, 10K, media maratón, maratón, etc.',
            ],
            [
                'name' => 'Ciclismo',
                'slug' => EventType::generateSlug('ciclismo'),
                'description' => 'Eventos de ciclismo en ruta, montaña o pista.',
            ],
            [
                'name' => 'Natación',
                'slug' => EventType::generateSlug('natacion'),
                'description' => 'Competencias de natación en piscina o aguas abiertas.',
            ],
            [
                'name' => 'Triatlón',
                'slug' => EventType::generateSlug('triatlon'),
                'description' => 'Combinación de natación, ciclismo y carrera a pie.',
            ],
            [
                'name' => 'Duatlón',
                'slug' => EventType::generateSlug('duatlon'),
                'description' => 'Competencias que combinan carrera y ciclismo.',
            ],
            [
                'name' => 'Trail Running',
                'slug' => EventType::generateSlug('trail-running'),
                'description' => 'Carreras por senderos y terrenos naturales.',
            ],
            [
                'name' => 'Marcha atlética',
                'slug' => EventType::generateSlug('marcha-atletica'),
                'description' => 'Competencias de caminata rápida bajo reglas específicas.',
            ],
            [
                'name' => 'Aventuras y Retos',
                'slug' => EventType::generateSlug('aventuras-y-retos'),
                'description' => 'Eventos multideportivos o de resistencia que incluyen orientación y obstáculos.',
            ],
        ]);
    }
}
