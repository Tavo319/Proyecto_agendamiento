<?php

namespace Database\Factories;

use App\Models\Paciente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Paciente>
 */
class PacienteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'Nombre' => $this->faker->name,
            'Apellidos' => $this->faker->lastName,
            'CC' => $this->faker->unique()->numerify(string: '########'),
            'Nro_seguro' => $this->faker->unique()->numerify(string: '########'),
            'Fecha_nacimiento' => $this->faker->date(format: 'Y-M-D', max: '2020-01-01'),//Hay que organizar el formato
            'Genero' => $this->faker->randomElement(['M','F']),
            'Celular' => $this->faker->phoneNumber,
            'Correo' => $this->faker->unique()->safeEmail,
            'Direccion' => $this->faker->address,
            'Correo' => $this->faker->unique()->safeEmail,
            'Grupo_sanguineo' => $this->faker->randomElement(['A+','A-','B+','B-','AB+','AB-','O+','O-']),
            'Alergias' => $this->faker->sentence,
            'Contacto_emergencia_1' => $this->faker->phoneNumber,
            'Contacto_emergencia_2' => $this->faker->phoneNumber,
            'Observaciones' => $this->faker->paragraph,

        ];
    }
}
