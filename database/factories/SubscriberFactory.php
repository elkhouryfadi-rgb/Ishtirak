<?php

namespace Database\Factories;

use App\Models\ReadingRoute;
use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Default state is a metered subscriber. Use ->fixed() for a fixed-amperage one.
 *
 * @extends Factory<Subscriber>
 */
class SubscriberFactory extends Factory
{
    protected $model = Subscriber::class;

    private const FIRST = ['Rita', 'Fadi', 'Georges', 'Maya', 'Elie', 'Lara', 'Sami', 'Nour', 'Karim', 'Tony', 'Hadi', 'Joelle', 'Charbel', 'Mira', 'Hanane', 'Rami', 'Dina', 'Walid'];
    private const LAST = ['Haddad', 'Khoury', 'Saab', 'Aoun', 'Nassar', 'Chidiac', 'Karam', 'Mansour', 'Zgheib', 'Saade', 'Nachmeh', 'Nakad', 'Kattar', 'Gemayel', 'Abi Nader'];

    public function definition(): array
    {
        return [
            'route_id' => ReadingRoute::factory(),
            'full_name' => fake()->randomElement(self::FIRST) . ' ' . fake()->randomElement(self::LAST),
            'building' => 'Bldg ' . fake()->numberBetween(1, 15),
            'unit' => fake()->optional(0.7)->bothify('Apt ##'),
            'phone' => fake()->randomElement(['03', '70', '71', '76', '81']) . ' ' . fake()->numerify('### ###'),
            'billing_type' => Subscriber::METERED,
            'amperage' => fake()->randomElement([5, 10, 15, 20]),
            'meter_number' => 'M-' . fake()->unique()->numerify('######'),
            'initial_reading' => fake()->numberBetween(0, 20000) + fake()->randomElement([0, 0.5]),
        ];
    }

    public function fixed(): static
    {
        return $this->state(fn () => [
            'billing_type' => Subscriber::FIXED,
            'meter_number' => null,
            'initial_reading' => null,
        ]);
    }
}
