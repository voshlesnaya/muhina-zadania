<?php

namespace Database\Factories;

use App\Models\Report;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{

    public function definition()
    {  
        $faker = \Faker\Factory::create();
        return [
            'number'=>$faker->numerify('aaa-###'),
            'description' =>$faker->paragraph,
            'created_at'=>$faker->dateTimeBetween('-1week', 'now'),
            'status_id' =>1
        ];
    }
}
