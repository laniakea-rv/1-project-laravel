<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Abonnementtype;

class AbonnementTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Abonnementtype::create([
            'naam' => 'Basis abonnement',
            'beschrijving' => 'Bevat de basis lessen en workshops',
            'prijs' => 2.49,

        ]);
        Abonnementtype::create([
            'naam' => 'Gevorderd abonnement',
            'beschrijving' => 'Voor de mensen die al wat ervaring hebben met muziek en workshops en die echt willen leren',
            'prijs' => 4.99,

        ]);
        Abonnementtype::create([
            'naam' => 'Luxe abonnement',
            'beschrijving' => 'Voor de mensen die toegang willen tot al mijn lesstoffen en workshops, inclusief exclusieve content en persoonlijke begeleiding',
            'prijs' => 9.49,

        ]);
    }
}
