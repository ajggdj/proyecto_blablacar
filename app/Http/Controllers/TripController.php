<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;

class TripController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Trip::query();

        if ($request->origin) {
            $query->where('origin', 'like', "%{$request->origin}%");
        }

        if ($request->destination) {
            $query->where('destination', 'like', "%{$request->destination}%");
        }

        $trips = $query->latest()->get();

        return view('trips.index', compact('trips'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('trips.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'origin' => 'required|string|max:255',
        'destination' => 'required|string|max:255',
        'date' => 'required|date',
        'time' => 'required',
        'price' => 'required|numeric|min:1',
        'seats_available' => 'required|integer|min:1'
        ]);

        Trip::create([
        'user_id' => auth()->id(),
        'origin' => $request->origin,
        'destination' => $request->destination,

        'date' => $request->date,
        'time' => $request->time,
        'price' => $request->price,
        'seats_available' => $request->seats_available,

        // 🧠 datos de ruta
        'distance' => $request->distance,
        'duration' => $request->duration,
        'route_index' => $request->route_index,
        'route_polyline' => $request->route_polyline,
    ]);

    return redirect()->back()->with('success', 'Viaje publicado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Trip $trip)
    {
        $trip = \App\Models\Trip::with('user')->findOrFail($id);

        return view('trips.show', compact('trip'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trip $trip)
    {
        $trip = \App\Models\Trip::findOrFail($id);

        // Seguridad
        if ($trip->user_id !== auth()->id()) {
            abort(403);
        }

        return view('trips.edit', compact('trip'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trip $trip)
    {
        $trip = \App\Models\Trip::findOrFail($id);

        if ($trip->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'origin' => 'required',
            'destination' => 'required',
            'date' => 'required|date',
            'time' => 'required',
            'price' => 'required|numeric',
            'seats_available' => 'required|integer|min:1'
        ]);

        $trip->update($request->all());

        return redirect()->route('driver')->with('success', 'Viaje actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trip $trip)
    {
         $trip = \App\Models\Trip::findOrFail($id);

        if ($trip->user_id !== auth()->id()) {
            abort(403);
        }

        $trip->delete();

        return back()->with('success', 'Viaje eliminado');
    }
}
