<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\Trip;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'trip_id' => 'required|exists:trips,id',
        'seats_reserved' => 'required|integer|min:1'
        ]);

        $trip = Trip::findOrFail($request->trip_id);

        // 🚫 1. NO puede reservar su propio viaje
        if ($trip->user_id == auth()->id()) {
            return back()->with('error', 'No puedes reservar tu propio viaje');
        }

        // 🚫 2. Validar asientos disponibles
        if ($request->seats_reserved > $trip->seats_available) {
            return back()->with('error', 'No hay suficientes asientos disponibles');
        }

        // 🚫 3. Evitar reservas duplicadas
        $existingBooking = Booking::where('user_id', auth()->id())
            ->where('trip_id', $trip->id)
            ->first();

        if ($existingBooking) {
            return back()->with('error', 'Ya tienes una reserva en este viaje');
        }

        // ✅ Crear reserva
        Booking::create([
            'user_id' => auth()->id(),
            'trip_id' => $trip->id,
            'seats_reserved' => $request->seats_reserved,
            'status' => 'confirmed'
        ]);

        // ✅ Descontar asientos
        $trip->decrement('seats_available', $request->seats_reserved);

        return back()->with('success', 'Reserva realizada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        //
    }
}
