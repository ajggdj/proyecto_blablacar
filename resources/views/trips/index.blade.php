<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Buscar viajes</h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto">

        {{-- BUSCADOR --}}
        <form method="GET" class="bg-white p-4 rounded shadow mb-6 flex gap-2">

            <input id="origin" name="origin" placeholder="Origen" class="border p-2 w-full rounded">
            <input id="destination" name="destination" placeholder="Destino" class="border p-2 w-full rounded">

            <input type="hidden" id="origin_lat">
            <input type="hidden" id="origin_lng">
            <input type="hidden" id="destination_lat">
            <input type="hidden" id="destination_lng">

            <button type="submit" class="bg-blue-500 text-white px-4 rounded">
                Buscar
            </button>
        </form>

        {{-- LISTA DE VIAJES --}}
        <div class="grid md:grid-cols-2 gap-6">

            @if(request()->filled('origin') && request()->filled('destination'))

                @foreach($trips as $trip)

                    <div
                        onclick='openModal(@json($trip))'
                        class="bg-white rounded-lg shadow p-5 hover:shadow-lg transition cursor-pointer"
                    >

                        <h3 class="text-lg font-bold">
                            {{ $trip->origin }} → {{ $trip->destination }}
                        </h3>

                        <p class="text-gray-500 text-sm">
                            {{ $trip->date }} - {{ $trip->time }}
                        </p>

                        <p class="font-bold text-green-600">
                            ${{ $trip->price }}
                        </p>

                        <p class="text-sm text-gray-600">
                            💺 {{ $trip->seats_available }} disponibles
                        </p>

                    </div>

                @endforeach

            @endif

        </div>
    </div>

    {{-- MODAL --}}
    <div id="routeModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

        <div class="bg-white w-full max-w-3xl rounded-lg shadow-lg p-4 relative">

            <button onclick="closeModal()" class="absolute top-2 right-3 text-xl">✖</button>

            <h2 class="text-lg font-bold mb-2">Ruta del viaje</h2>

            <div id="modalMap" style="height:400px;width:100%;" class="rounded mb-4"></div>

            <div id="routeInfo" class="hidden bg-gray-100 p-3 rounded">
                <p id="routeText"></p>
            </div>

        </div>

    </div>

    <script>
        let modalMap;

        function initMap() {
            initAutocomplete();
        }

        // 🔍 AUTOCOMPLETE
        function initAutocomplete() {

            const options = { componentRestrictions: { country: "mx" } };

            const origin = document.getElementById("origin");
            const destination = document.getElementById("destination");

            const auto1 = new google.maps.places.Autocomplete(origin, options);
            const auto2 = new google.maps.places.Autocomplete(destination, options);

            auto1.addListener("place_changed", () => {
                const p = auto1.getPlace();
                if (!p.geometry) return;
                document.getElementById("origin_lat").value = p.geometry.location.lat();
                document.getElementById("origin_lng").value = p.geometry.location.lng();
            });

            auto2.addListener("place_changed", () => {
                const p = auto2.getPlace();
                if (!p.geometry) return;
                document.getElementById("destination_lat").value = p.geometry.location.lat();
                document.getElementById("destination_lng").value = p.geometry.location.lng();
            });
        }

        // 🚗 ABRIR MODAL
        function openModal(trip) {

            document.getElementById("routeModal").classList.remove("hidden");

            modalMap = new google.maps.Map(document.getElementById("modalMap"), {
                zoom: 6,
                center: { lat: 20.5888, lng: -100.3899 }
            });

            // 🟢 SI YA TIENE RUTA GUARDADA (CONDUCTOR)
            if (trip.route_polyline) {

                const path = google.maps.geometry.encoding.decodePath(trip.route_polyline);

                const polyline = new google.maps.Polyline({
                    path: path,
                    strokeColor: "#FF0000",
                    strokeWeight: 6,
                    map: modalMap
                });

                const bounds = new google.maps.LatLngBounds();
                path.forEach(p => bounds.extend(p));
                modalMap.fitBounds(bounds);

                document.getElementById("routeInfo").classList.remove("hidden");

                document.getElementById("routeText").innerHTML = `
                    🚗 Ruta seleccionada por el conductor<br>
                    📍 ${(trip.distance / 1000).toFixed(1)} km<br>
                    ⏱ ${Math.round(trip.duration / 60)} min
                `;

                return;
            }

            // 🔵 fallback si no hay ruta guardada
            const service = new google.maps.DirectionsService();

            service.route({
                origin: trip.origin,
                destination: trip.destination,
                travelMode: google.maps.TravelMode.DRIVING,
                provideRouteAlternatives: true
            }, (res, status) => {

                if (status !== "OK") return;

                const bounds = new google.maps.LatLngBounds();

                res.routes.forEach((route, i) => {

                    const poly = new google.maps.Polyline({
                        path: route.overview_path,
                        strokeColor: i === 0 ? "#FF0000" : "#999999",
                        strokeWeight: i === 0 ? 6 : 4,
                        map: modalMap
                    });

                    route.overview_path.forEach(p => bounds.extend(p));
                });

                modalMap.fitBounds(bounds);
            });
        }

        function closeModal() {
            document.getElementById("routeModal").classList.add("hidden");
        }
    </script>

    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places,geometry&callback=initMap"
        async defer>
    </script>

</x-app-layout>