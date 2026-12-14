<?php

namespace Cloudmazing\FilamentEmailLog\Database\Factories;

use Cloudmazing\FilamentEmailLog\Models\Email;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmailFactory extends Factory
{
    protected $model = Email::class;

    public function definition()
    {
        return [
            'from' => $this->faker->email(),
            'to' => $this->faker->email(),
            'cc' => $this->faker->email(),
            'subject' => $this->faker->words(5, asText: true),
            'text_body' => $this->faker->paragraphs(3, asText: true),
        ];
    }
}
