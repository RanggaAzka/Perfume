<?php

namespace Database\Seeders;

use App\Models\FragranceNote;
use App\Models\Refill;
use Illuminate\Database\Seeder;

class RefillSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Aventus',
            'Acqua Di Gio',
            'Allure Homme Sport',
            'Baccarat Rouge 540',
            'Bleu de Chanel',
            'Black Opium',
            'Coco Mademoiselle',
            'Dior Sauvage',
            'Erba Pura',
            'Good Girl',
            'Him',
            'Invictus',
            'Jasmin Rouge',
            'Kirke',
            'La Vie Est Belle',
            'Le Male',
            'Musc Ravageur',
            'Noir Extreme',
            'Oud Wood',
            'Portrait of a Lady',
            'Rose Nacree du Desert',
            'Santal 33',
            'Tobacco Vanille',
            'Wood Sage & Sea Salt',
        ];

        $notes = FragranceNote::all();

        foreach ($names as $index => $name) {
            $refill = Refill::updateOrCreate(
                ['name' => $name],
                ['sort_order' => $index + 1]
            );

            if ($notes->isNotEmpty() && $refill->fragranceNotes()->count() === 0) {
                $sampleNotes = $notes->random(min(rand(2, 3), $notes->count()));
                $sync = [];
                $positions = ['top', 'heart', 'base'];
                foreach ($sampleNotes->values() as $idx => $note) {
                    $sync[$note->id] = ['position' => $positions[$idx % 3]];
                }
                $refill->fragranceNotes()->sync($sync);
            }
        }
    }
}
