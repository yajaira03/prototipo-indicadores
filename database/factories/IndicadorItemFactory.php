<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class IndicadorItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'descripcion' => $this->faker->word,
            'valor' => $this->faker->numberBetween(1, 100),
            'fecha' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'indicador_id' => $this->faker->numberBetween(1, 5),
            'user_id' => $this->faker->numberBetween(1, 5),
        ];
    }
}
