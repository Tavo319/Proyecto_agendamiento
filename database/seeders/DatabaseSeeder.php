<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
// ¡ESTA ES LA LÍNEA QUE DEBES AGREGAR! Importar el seeder correcto
use Database\Seeders\PacienteSeeder; 

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ... (Tus usuarios comentados se quedan igual) ...

        // Ahora Laravel sabrá exactamente qué clase es PacienteSeeder
        $this->call([PacienteSeeder::class]);
    }
}