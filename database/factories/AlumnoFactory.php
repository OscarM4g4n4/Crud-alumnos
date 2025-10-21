<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Alumno>
 */
class AlumnoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
     public function definition(): array
    {
        return [
            // Aquí definimos las reglas para generar datos falsos.
            'codigo' => fake()->unique()->numerify('########'),
            'nombre' => fake()->name(),
            'correo' => fake()->unique()->safeEmail(),
            'fecha_nacimiento' => fake()->date(),
            'sexo' => fake()->randomElement(['Masculino', 'Femenino']),
            'carrera' => fake()->randomElement([
                'Ingeniería en Software', 
                'Licenciatura en Diseño Gráfico', 
                'Arquitectura', 
                'Medicina',
                'Derecho'
            ]),
        ];
    }
}
