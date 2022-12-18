<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FoodGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $formGroups = '["Lácteos enteros","Lácteos semi/desnatados","Huevos","Carnes magras","Carnes gasas","Pescado blanco","Pescado azul","Verduras","Frutas","Frutos secos","Legumbres","Aceite de oliva","Otras grasas","Cereales refinados","Cereales integrales","Repostería industrial","Azúcares","Alcohol","Agua"]';
        
        DB::table('forms')->insert([
            'name' => 'Frecuencia de Consumo',
            'questions' => $formGroups,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
