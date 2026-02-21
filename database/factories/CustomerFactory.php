<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    protected static int $increment = 1;

    public function definition(): array
    {
        $datePart = Carbon::now()->format('dmY');

        $incrementPart = str_pad(self::$increment++, 3, '0', STR_PAD_LEFT);

        return [
            'user_id' => $datePart . $incrementPart,
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'status' => $this->faker->randomElement([
                'NEW CUSTOMER',
                'LOYAL CUSTOMER'
            ]),
        ];
    }
}
