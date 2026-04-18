<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Mis reservas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if($bookings->isEmpty())
                <div class="bg-white dark:bg-gray-800 p-6 rounded shadow">
                    No tienes reservas aún 🚗
                </div>
            @endif

            @foreach($bookings as $booking)
                <div class="bg-white dark:bg-gray-800 p-6 mb-4 rounded shadow">

                    <h3 class="text-lg font-bold">
                        {{ $booking->trip->origin }} → {{ $booking->trip->destination }}
                    </h3>

                    <p class="text-sm text-gray-500">
                        {{ $booking->trip->date }} - {{ $booking->trip->time }}
                    </p>

                    <div class="mt-2">
                        <p>💺 Asientos: {{ $booking->seats_reserved }}</p>
                        <p>💰 Precio: ${{ $booking->trip->price }}</p>
                        <p>📌 Estado: {{ $booking->status }}</p>
                    </div>

                </div>
            @endforeach

        </div>
    </div>
</x-app-layout>
