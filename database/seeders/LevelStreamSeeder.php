<?php

namespace Database\Seeders;

use App\Models\Level;
use App\Models\Stream;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LevelStreamSeeder extends Seeder
{
    public function run(): void
    {
        // ===== FILIÈRES =====
        $scientifique = Stream::updateOrCreate(
            ['code' => 'scientifique'],
            ['name' => 'Scientifique', 'icon' => 'bi-flask', 'color' => '#4f46e5']
        );

        $mathTech = Stream::updateOrCreate(
            ['code' => 'math_technique'],
            ['name' => 'Math Technique', 'icon' => 'bi-calculator', 'color' => '#059669']
        );

        $mathElem = Stream::updateOrCreate(
            ['code' => 'math_elem'],
            ['name' => 'Math-Élem', 'icon' => 'bi-math', 'color' => '#d97706']
        );

        $informatique = Stream::updateOrCreate(
            ['code' => 'informatique'],
            ['name' => 'Informatique', 'icon' => 'bi-pc', 'color' => '#0ea5e9']
        );

        // ===== NIVEAUX =====
        $cem4 = Level::updateOrCreate(
            ['code' => 'cem4'],
            ['name' => '4ème Année CEM', 'has_streams' => false, 'order' => 1]
        );

        $lycee1 = Level::updateOrCreate(
            ['code' => 'lycee1'],
            ['name' => '1ère Année Lycée', 'has_streams' => true, 'order' => 2]
        );

        $lycee2 = Level::updateOrCreate(
            ['code' => 'lycee2'],
            ['name' => '2ème Année Lycée', 'has_streams' => true, 'order' => 3]
        );

        $lycee3 = Level::updateOrCreate(
            ['code' => 'lycee3'],
            ['name' => '3ème Année Lycée', 'has_streams' => true, 'order' => 4]
        );

        // ===== ASSOCIATIONS =====
        $lycee1->streams()->sync([
            $scientifique->id,
            $mathTech->id,
            $informatique->id
        ]);

        $lycee2->streams()->sync([
            $scientifique->id,
            $mathTech->id,
            $mathElem->id,
            $informatique->id
        ]);

        $lycee3->streams()->sync([
            $scientifique->id,
            $mathTech->id,
            $mathElem->id,
            $informatique->id
        ]);

        $this->command->info('✅ Niveaux et filières créés avec succès !');
    }
}
