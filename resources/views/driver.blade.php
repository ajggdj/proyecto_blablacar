<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Mis viajes (Conductor)</h2>
    </x-slot>
    
    <a href="{{ route('trips.create') }}" 
   class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-lg shadow transition">

    <span class="text-xl">＋</span>
    <span>Publicar viaje</span>

</a>

    <div class="py-12 max-w-5xl mx-auto">

        @forelse($trips as $trip)
            <div class="bg-white dark:bg-gray-800 p-6 mb-4 rounded shadow">

                <h3 class="text-lg font-bold">
                    {{ $trip->origin }} → {{ $trip->destination }}
                </h3>

                <p>{{ $trip->date }} - {{ $trip->time }}</p>

                <p>💺 Asientos disponibles: {{ $trip->seats_available }}</p>

                <p>💰 Precio: ${{ $trip->price }}</p>

                <hr class="my-3">

                <h4 class="font-bold">Reservas:</h4>

                @forelse($trip->bookings as $booking)
                    <div class="border p-2 mt-2 rounded">
                        <p>👤 Usuario ID: {{ $booking->user_id }}</p>
                        <p>💺 Asientos: {{ $booking->seats_reserved }}</p>
                        <p>📌 Estado: {{ $booking->status }}</p>
                    </div>
                @empty
                    <p>No hay reservas aún</p>
                @endforelse

                <hr class="my-3">

                <p class="font-bold">
                    💵 Ganancia total:
                    ${{ $trip->bookings->sum(function($b) use ($trip) {
                        return $b->seats_reserved * $trip->price;
                    }) }}
                </p>

            </div>
<a href="{{ route('trips.edit', $trip->id) }}" 
   class="bg-yellow-500 text-white px-3 py-1 rounded">
    Editar
</a>
<form method="POST" action="{{ route('trips.destroy', $trip->id) }}" style="display:inline;">
    @csrf
    @method('DELETE')

    <button class="bg-red-500 text-white px-3 py-1 rounded"
            onclick="return confirm('¿Eliminar este viaje?')">
        Eliminar
    </button>
</form>
        @empty
            <p>No has publicado viajes aún</p>
        @endforelse

    </div>
</x-app-layout>