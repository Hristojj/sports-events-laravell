<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Organizer;
use App\Models\Sport;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $football = Sport::firstOrCreate(
            ['name' => 'Футбол'],
            ['description' => 'Футболни мачове и турнири']
        );

        $basketball = Sport::firstOrCreate(
            ['name' => 'Баскетбол'],
            ['description' => 'Баскетболни мачове и турнири']
        );

        $running = Sport::firstOrCreate(
            ['name' => 'Бягане'],
            ['description' => 'Състезания и събития по бягане']
        );

        $club = Organizer::firstOrCreate(
            ['name' => 'Спортен клуб Витоша'],
            ['description' => 'Организатор на спортни събития']
        );

        $association = Organizer::firstOrCreate(
            ['name' => 'Българска спортна асоциация'],
            ['description' => 'Организатор на състезания и турнири']
        );

        Event::firstOrCreate(
            ['title' => 'Футболен турнир за любители'],
            [
                'starts_at' => now()->addDays(5)->setTime(18, 0),
                'duration_minutes' => 120,
                'description' => 'Отворен турнир за любителски отбори.',
                'sport_id' => $football->id,
                'organizer_id' => $club->id,
            ]
        );

        Event::firstOrCreate(
            ['title' => 'Баскетболна среща'],
            [
                'starts_at' => now()->addDays(8)->setTime(17, 30),
                'duration_minutes' => 90,
                'description' => 'Приятелска среща за баскетболни отбори.',
                'sport_id' => $basketball->id,
                'organizer_id' => $club->id,
            ]
        );

        Event::firstOrCreate(
            ['title' => 'Градско бягане'],
            [
                'starts_at' => now()->addDays(12)->setTime(9, 0),
                'duration_minutes' => 180,
                'description' => 'Състезание за участници с различно ниво на подготовка.',
                'sport_id' => $running->id,
                'organizer_id' => $association->id,
            ]
        );
    }
}