<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class IndicadorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'nombre' => $this->faker->words(3, true),
            'descripcion' => $this->faker->sentence(),
            'contable' => $this->faker->boolean(),

            'unidad_id' => $this->faker->numberBetween(1, 5),
            'user_id' => $this->faker->numberBetween(1, 3),
        ];
    }
}
