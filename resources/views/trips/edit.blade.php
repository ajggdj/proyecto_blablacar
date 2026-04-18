<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Editar viaje</h2>
    </x-slot>

    <div class="py-12 max-w-3xl mx-auto">

        <form method="POST" action="{{ route('trips.update', $trip->id) }}">
            @csrf
            @method('PUT')

            <input name="origin" value="{{ $trip->origin }}" class="w-full border p-2 mb-2">

            <input name="destination" value="{{ $trip->destination }}" class="w-full border p-2 mb-2">

            <input type="date" name="date" value="{{ $trip->date }}" class="w-full border p-2 mb-2">

            <input type="time" name="time" value="{{ $trip->time }}" class="w-full border p-2 mb-2">

            <input type="number" name="price" value="{{ $trip->price }}" class="w-full border p-2 mb-2">

            <input type="number" name="seats_available" value="{{ $trip->seats_available }}" class="w-full border p-2 mb-2">

            <button class="bg-blue-500 text-white px-4 py-2 rounded">
                Actualizar
            </button>
        </form>

    </div>
</x-app-layout>