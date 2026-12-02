<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\VivahaPlan::query()->updateOrCreate(
            ['couple_names' => 'Couple 1'],
            [
                'couple_names' => 'Couple 1',
                'muhurta_on' => '2026-12-02 07:30',
                'priest_name' => 'Priest 1',
                'mandap' => 'Mandap 1',
                'families_told' => true,
                'city_name' => 'City 1',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\VivahaPlan::query()->updateOrCreate(
            ['couple_names' => 'Couple 2'],
            [
                'couple_names' => 'Couple 2',
                'muhurta_on' => '2026-12-03 08:30',
                'priest_name' => 'Priest 2',
                'mandap' => 'Mandap 2',
                'families_told' => false,
                'city_name' => 'City 2',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\VivahaPlan::query()->updateOrCreate(
            ['couple_names' => 'Couple 3'],
            [
                'couple_names' => 'Couple 3',
                'muhurta_on' => '2026-12-04 09:30',
                'priest_name' => 'Priest 3',
                'mandap' => 'Mandap 3',
                'families_told' => true,
                'city_name' => 'City 3',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Vivahapatra Temple',
                'reach' => 'desk1@hindu-wedding-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Vivahapatra Temple',
                'reach' => 'desk2@hindu-wedding-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Vivahapatra Temple',
                'reach' => 'desk3@hindu-wedding-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
