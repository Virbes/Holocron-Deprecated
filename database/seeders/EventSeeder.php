<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Event;
use App\Models\EventType;
use App\Models\EventCategory;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear tipo de evento para carreras
        $raceType = EventType::create([
            'name' => 'Carrera',
            'description' => 'Eventos deportivos de carreras y maratones',
            'is_active' => true,
        ]);

        // Crear evento de carrera
        $event = Event::create([
            'event_type_id' => $raceType->id,
            'name' => 'Maratón de la Ciudad 2025',
            'slug' => 'maraton-ciudad-2025',
            'description' => 'Una emocionante maratón que recorre los puntos más emblemáticos de la ciudad. Disfruta de un recorrido único con vistas espectaculares y una experiencia inolvidable.',
            'image' => 'https://picsum.photos/seed/' . uniqid() . '/600/400',
            'location' => 'Centro Histórico',
            'country' => 'México',
            'state' => 'CDMX',
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(5),
            'max_participants' => 1000,
            'extra_data' => [
                'registration_deadline' => '2025-03-10 23:59:59',
                'entry_fee' => 800,
                'prize_pool' => 50000,
                'difficulty_level' => 'Intermediate',
                'terrain_type' => 'Asfalto y concreto',
                'elevation_gain' => 150,
                'route_map_url' => '/images/events/route.png',
                'sponsors' => [
                    ['name' => 'Nike', 'logo' => '/images/sponsors/nike.png'],
                    ['name' => 'Gatorade', 'logo' => '/images/sponsors/gatorade.png'],
                ],
                'kit_requirements' => [
                    ['name' => 'Chip de tiempo', 'description' => 'Obligatorio para el registro de tiempo', 'is_mandatory' => true],
                    ['name' => 'Número de corredor', 'description' => 'Visible en el pecho', 'is_mandatory' => true],
                ],
                'rules' => [
                    'No se permiten auriculares durante la carrera',
                    'Respetar las indicaciones de los oficiales',
                    'Mantener el número visible en todo momento',
                ],
            ],
            'status' => \App\Enums\EventStatus::ACTIVE,
        ]);

        // Crear categorías para el evento
        $categories = [
            [
                'name' => '5K',
                'description' => 'Carrera de 5 kilómetros para principiantes',
                'distance' => 5.0,
                'age_group' => '18+',
                'time_limit' => 60,
            ],
            [
                'name' => '10K',
                'description' => 'Carrera de 10 kilómetros para corredores intermedios',
                'distance' => 10.0,
                'age_group' => '18+',
                'time_limit' => 90,
            ],
            [
                'name' => 'Media Maratón',
                'description' => 'Carrera de 21 kilómetros para corredores experimentados',
                'distance' => 21.1,
                'age_group' => '18+',
                'time_limit' => 180,
            ],
            [
                'name' => 'Maratón Completa',
                'description' => 'Carrera de 42.2 kilómetros para expertos',
                'distance' => 42.2,
                'age_group' => '18+',
                'time_limit' => 360,
            ],
        ];

        foreach ($categories as $categoryData) {
            EventCategory::create([
                'event_id' => $event->id,
                'name' => $categoryData['name'],
                'description' => $categoryData['description'],
                'distance' => $categoryData['distance'],
                'extra_data' => [
                    'age_group' => $categoryData['age_group'],
                    'time_limit' => $categoryData['time_limit'],
                ],
                'is_active' => true,
            ]);
        }

        // Crear otro evento de ejemplo
        $trailEvent = Event::create([
            'event_type_id' => $raceType->id,
            'name' => 'Trail Running Montaña Azul',
            'slug' => 'trail-running-montana-azul',
            'description' => 'Desafía tus límites en esta emocionante carrera de trail running por la hermosa Montaña Azul. Terreno variado con vistas espectaculares.',
            'image' => 'https://picsum.photos/seed/' . uniqid() . '/600/400',
            'location' => 'Montaña Azul',
            'country' => 'México',
            'state' => 'Puebla',
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(10),
            'max_participants' => 500,
            'extra_data' => [
                'registration_deadline' => '2025-04-15 23:59:59',
                'entry_fee' => 1200,
                'difficulty_level' => 'Advanced',
                'terrain_type' => 'Sendero de montaña',
                'elevation_gain' => 800,
                'kit_requirements' => [
                    ['name' => 'Botella de agua', 'description' => 'Mínimo 1.5L', 'is_mandatory' => true],
                    ['name' => 'Lámpara frontal', 'description' => 'Para salidas tempranas', 'is_mandatory' => true],
                    ['name' => 'Chaleco reflectante', 'description' => 'Para visibilidad', 'is_mandatory' => true],
                ],
            ],
            'status' => \App\Enums\EventStatus::ACTIVE,
        ]);

        // Crear categorías para el trail
        $trailCategories = [
            [
                'name' => '15K Trail',
                'description' => 'Ruta de 15 kilómetros por senderos de montaña',
                'distance' => 15.0,
                'age_group' => '18+',
                'time_limit' => 180,
            ],
            [
                'name' => '25K Trail',
                'description' => 'Ruta de 25 kilómetros para corredores experimentados',
                'distance' => 25.0,
                'age_group' => '18+',
                'time_limit' => 300,
            ],
        ];

        foreach ($trailCategories as $categoryData) {
            EventCategory::create([
                'event_id' => $trailEvent->id,
                'name' => $categoryData['name'],
                'description' => $categoryData['description'],
                'distance' => $categoryData['distance'],
                'extra_data' => [
                    'age_group' => $categoryData['age_group'],
                    'time_limit' => $categoryData['time_limit'],
                ],
                'is_active' => true,
            ]);
        }
    }
}
