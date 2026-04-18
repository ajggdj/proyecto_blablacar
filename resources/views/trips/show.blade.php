<div style="max-width: 600px; margin:auto; font-family:sans-serif;">

    <h2>{{ $trip->origin }} → {{ $trip->destination }}</h2>

    <p><strong>Fecha:</strong> {{ $trip->date }}</p>
    <p><strong>Hora:</strong> {{ $trip->time }}</p>

    <hr>

    <h3>💰 ${{ $trip->price }}</h3>

    <p>Asientos disponibles: {{ $trip->seats_available }}</p>

    <hr>

    <h4>👤 Conductor</h4>
    <p>{{ $trip->user->name }}</p>

    <hr>

    <form method="POST" action="{{ route('bookings.store') }}">
        @csrf
        <input type="hidden" name="trip_id" value="{{ $trip->id }}">

        <input type="number" 
               name="seats_reserved" 
               min="1" 
               max="{{ $trip->seats_available }}"
               placeholder="Asientos">

        <button type="submit" style="padding:10px; background:#28a745; color:white; border:none;">
            Reservar
        </button>
    </form>

</div>