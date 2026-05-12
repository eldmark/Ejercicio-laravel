<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Reservation;
use App\Models\Status;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReservationFactory extends Factory
{
    protected $model = Reservation::class;

    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'employee_id' => Employee::inRandomOrder()->first()->id ?? Employee::factory(),
            'time_slot_id' => TimeSlot::inRandomOrder()->first()->id ?? TimeSlot::factory(),
            'status_id' => Status::inRandomOrder()->first()->id ?? Status::factory(),
            'reservation_date' => $this->faker->dateTimeBetween('now', '+1 month'),
            'guests_count' => $this->faker->numberBetween(1, 10),
        ];
    }
}
