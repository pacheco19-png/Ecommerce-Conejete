<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table("products")->insert([
            [
                "name" => "Calcetines LANY Neon",
                "description" => "Edicion especial con disenio brillante y acolchado deportivo.",
                "price" => 120.00,
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "name" => "Calcetines Termicos de Lana",
                "description" => "Ideales para clima frio con material transpirable.",
                "price" => 180.00,
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "name" => "Calcetines Invisibles Comfort",
                "description" => "Corte bajo antideslizante para uso diario.",
                "price" => 95.00,
                "created_at" => now(),
                "updated_at" => now(),
            ]
        ]);
    }
};
