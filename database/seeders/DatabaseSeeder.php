<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Role;
use App\Models\Status;
use App\Models\Table;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        echo "Starting seed..." . PHP_EOL;

        // 1. Roles
        $roles = ['Admin', 'Manager', 'Waiter', 'Chef'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }
        echo "Roles created." . PHP_EOL;

        // 2. Statuses
        $statuses = ['Pending', 'Confirmed', 'Cancelled', 'Completed'];
        foreach ($statuses as $statusName) {
            Status::firstOrCreate(['name' => $statusName]);
        }
        echo "Statuses created." . PHP_EOL;

        // 3. Time Slots
        $times = [
            ['18:00', '19:30'],
            ['19:30', '21:00'],
            ['21:00', '22:30'],
            ['22:30', '00:00']
        ];
        foreach ($times as $time) {
            TimeSlot::firstOrCreate(['start_time' => $time[0], 'end_time' => $time[1]]);
        }
        echo "Time slots created." . PHP_EOL;

        // 4. Tables
        Table::factory()->count(50)->create();
        echo "Tables created: " . Table::count() . PHP_EOL;

        // 5. Users
        User::factory()->count(2000)->create();
        echo "Users created: " . User::count() . PHP_EOL;

        // 6. Employees
        Employee::factory()->count(20)->create();
        echo "Employees created: " . Employee::count() . PHP_EOL;

        // 7. Reservations
        $reservations = Reservation::factory()->count(4000)->create();
        echo "Reservations created: " . Reservation::count() . PHP_EOL;

        // 8. Pivot
        $tables = Table::all();
        $reservations->each(function ($reservation) use ($tables) {
            $reservation->tables()->attach(
                $tables->random(rand(1, 2))->pluck('id')->toArray()
            );
        });
        echo "Pivot entries created." . PHP_EOL;

        // 9. Payments
        $reservationIdsForPayments = Reservation::inRandomOrder()->take(2000)->pluck('id');
        foreach ($reservationIdsForPayments as $id) {
            Payment::factory()->create(['reservation_id' => $id]);
        }
        echo "Payments created: " . Payment::count() . PHP_EOL;

        // 10. Reviews
        $reservationIdsForReviews = Reservation::inRandomOrder()->take(2000)->pluck('id');
        foreach ($reservationIdsForReviews as $id) {
            $res = Reservation::find($id);
            Review::factory()->create([
                'reservation_id' => $id,
                'user_id' => $res->user_id
            ]);
        }
        echo "Reviews created: " . Review::count() . PHP_EOL;
    }
}
