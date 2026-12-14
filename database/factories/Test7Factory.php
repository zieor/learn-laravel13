<?php

namespace Database\Factories;

use App\Models\Test7;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Test7>
 */
class Test7Factory extends Factory
{
    protected $model = Test7::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'surname' => $this->faker->lastName(),
            'name' => $this->faker->firstName(),
            'age' => $this->faker->numberBetween(14,100),
            'price' => $this->faker->randomFloat(2,10,1000000),
            'sex' => $this->faker->boolean(),
            'description' => $this->faker->realText(), //text()
            'paragraph' => $this->faker->paragraph(),//word()
            'email'=> $this->faker->unique()->email(),
            'password'=> $this->faker->password(),
            'phone'=> $this->faker->phoneNumber(),
            'address'=> $this->faker->address(),
            'url'=> $this->faker->url(),
            'mac'=> $this->faker->macAddress(),
            'ipv4'=> $this->faker->ipv4(),
            'username'=> $this->faker->optional(0.8)->userName(),
            'useragent'=> $this->faker->userAgent(),
            'image'=> $this->faker->imageUrl(),
            'extension'=>$this->faker->fileExtension(),
        ];
    }
}
