<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Table;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    /**
     * Display a listing of reservations for a specific user.
     * Demonstrates: Relation, Filter, Ordering.
     */
    public function userReservations($userId)
    {
        return Reservation::where('user_id', $userId)
            ->orderBy('reservation_date', 'desc')
            ->get();
    }

    /**
     * Display all reservations with their assigned tables.
     * Demonstrates: Eager Loading.
     * Why Eager Loading? To avoid the N+1 problem by fetching all tables 
     * in a single query instead of one query per reservation.
     */
    public function indexWithTables()
    {
        return Reservation::with('tables')->get();
    }

    /**
     * Display reservations that are confirmed.
     * Demonstrates: Filter by relationship.
     */
    public function confirmedReservations()
    {
        return Reservation::whereHas('status', function ($query) {
            $query->where('name', 'Confirmed');
        })->get();
    }

    /**
     * Display tables with a minimum capacity.
     * Demonstrates: Simple filter and ordering.
     */
    public function largeTables()
    {
        return Table::where('capacity', '>=', 4)
            ->orderBy('capacity', 'asc')
            ->get();
    }

    /**
     * Display reviews with user information.
     * Demonstrates: Relationship and ordering.
     */
    public function reviewsWithUsers()
    {
        return Review::with('user')
            ->orderBy('rating', 'desc')
            ->get();
    }

    // CRUD Endpoints for Reservation

    public function index()
    {
        return Reservation::paginate(15);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'employee_id' => 'required|exists:employees,id',
            'time_slot_id' => 'required|exists:time_slots,id',
            'status_id' => 'required|exists:statuses,id',
            'reservation_date' => 'required|date',
            'guests_count' => 'required|integer|min:1',
        ]);

        return Reservation::create($validated);
    }

    public function show(Reservation $reservation)
    {
        return $reservation->load(['user', 'tables', 'status', 'employee', 'payment']);
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'status_id' => 'sometimes|exists:statuses,id',
            'guests_count' => 'sometimes|integer|min:1',
        ]);

        $reservation->update($validated);
        return $reservation;
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return response()->noContent();
    }
}
