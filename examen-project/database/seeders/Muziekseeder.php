<?php

namespace Database\Seeders;

//use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Muziek;

class MuziekSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Muziek::create([
            'naam'=>'Dancing queen',
            'beschrijving'=>'Een bekend lied van de band ABBA.',
            'bestand'=>'default.mp3',
            'prijs'=>30.00,
            'afbeelding'=>'storage/default.png',
        ]);
        Muziek::create([
            'naam'=>'One',
            'beschrijving'=>'Een bekend lied van de metalband Metallica',
            'bestand'=>'default.mp3',
            'prijs'=>30.00,
            'afbeelding'=>'storage/default.png',
        ]);
        Muziek::create([
            'naam'=>'Francis forever',
            'beschrijving'=>'Een emotioneel nummer van Mitski',
            'bestand'=>'default.mp3',
            'prijs'=>30.00,
            'afbeelding'=>'storage/default.png',
        ]);
        Muziek::create([
            'naam'=>'Hey Jude',
            'beschrijving'=>'Een van de bekendste nummers van The Beatles',
            'bestand'=>'default.mp3',
            'prijs'=>30.00,
            'afbeelding'=>'storage/default.png',
        ]);
        Muziek::create([
            'naam'=>'Walk like an egyptian',
            'beschrijving'=>'Een bekend nummer van de band The Bangles',
            'bestand'=>'default.mp3',
            'prijs'=>30.00,
            'afbeelding'=>'storage/default.png',
        ]);
        Muziek::create([
            'naam'=>'Cosmic Girl',
            'beschrijving'=>'Een relaxed nummer van Jamiroquai',
            'bestand'=>'default.mp3',
            'prijs'=>30.00,
            'afbeelding'=>'storage/default.png',
        ]);
       
    }
}
