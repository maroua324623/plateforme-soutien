<?php

namespace Database\Seeders;

use App\Models\Level;
use App\Models\Stream;
use Illuminate\Database\Seeder;

class LevelStreamSeeder extends Seeder
{
    public function run(): void
    {
        // ===== FILIÈRES =====
        $scientifique = Stream::create([
            'name' => 'Scientifique',
            'code' => 'scientifique'
        ]);

        $mathTech = Stream::create([
            'name' => 'Math Technique',
            'code' => 'math_technique'
        ]);

        $sciencesExp = Stream::create([
            'name' => 'Sciences Expérimentales',
            'code' => 'sciences_exp'
        ]);

        // ===== NIVEAUX =====
        $cem4 = Level::create([
            'name' => '4ème Année CEM',
            'code' => 'cem4',
            'has_streams' => false,
            'order' => 1
        ]);

        $lycee1 = Level::create([
            'name' => '1ère Année Lycée',
            'code' => 'lycee1',
            'has_streams' => true,
            'order' => 2
        ]);

        $lycee2 = Level::create([
            'name' => '2ème Année Lycée',
            'code' => 'lycee2',
            'has_streams' => true,
            'order' => 3
        ]);

        $lycee3 = Level::create([
            'name' => '3ème Année Lycée',
            'code' => 'lycee3',
            'has_streams' => true,
            'order' => 4
        ]);

        // ===== ASSOCIATIONS =====
        $lycee1->streams()->attach([$scientifique->id, $mathTech->id]);
        $lycee2->streams()->attach([$scientifique->id, $mathTech->id, $sciencesExp->id]);
        $lycee3->streams()->attach([$scientifique->id, $mathTech->id, $sciencesExp->id]);
    }
}
