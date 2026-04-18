<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold">🚗 Publicar viaje</h2>
    </x-slot>

    <div class="py-10 max-w-3xl mx-auto">

        <div class="bg-white shadow-lg rounded-xl p-6">

            <form method="POST" action="{{ route('trips.store') }}" class="space-y-5">
                @csrf

                {{-- ORIGEN --}}
                <input id="origin" name="origin" placeholder="Origen" class="w-full border p-3 rounded">

                {{-- DESTINO --}}
                <input id="destination" name="destination" placeholder="Destino" class="w-full border p-3 rounded">

                {{-- MAPA --}}
                <div id="map" style="height:400px;" class="rounded"></div>
                <input type="hidden" name="route_polyline" id="route_polyline">

                {{-- INFO RUTA --}}
                <div id="routeInfo" class="hidden bg-gray-100 p-3 rounded">
                    <p id="routeText"></p>
                </div>

                {{-- CAMPOS OCULTOS --}}
                <input type="hidden" name="distance" id="distance">
                <input type="hidden" name="duration" id="duration">
                <input type="hidden" name="route_index" id="route_index">

                {{-- FECHA --}}
                <input type="date" name="date" class="w-full border p-3 rounded">

                {{-- HORA --}}
                <input type="time" name="time" class="w-full border p-3 rounded">

                {{-- PRECIO --}}
                <input type="number" name="price" placeholder="Precio" class="w-full border p-3 rounded">

                {{-- ASIENTOS --}}
                <input type="number" name="seats_available" placeholder="Asientos" class="w-full border p-3 rounded">

                <button class="w-full bg-blue-500 text-white py-3 rounded">
                    Publicar viaje 🚀
                </button>

            </form>

        </div>
    </div>

<script>
let map;
let directionsService;
let polylines = [];
let selectedRoute = null;

let originPlace = null;
let destinationPlace = null;

function initMap() {

    map = new google.maps.Map(document.getElementById("map"), {
        zoom: 6,
        center: { lat: 20.5888, lng: -100.3899 }
    });

    directionsService = new google.maps.DirectionsService();

    initAutocomplete();
}

// 🔍 AUTOCOMPLETE (MEJORADO)
function initAutocomplete() {

    const originInput = document.getElementById("origin");
    const destinationInput = document.getElementById("destination");

    const autocompleteOrigin = new google.maps.places.Autocomplete(originInput, {
        componentRestrictions: { country: "mx" }
    });

    const autocompleteDestination = new google.maps.places.Autocomplete(destinationInput, {
        componentRestrictions: { country: "mx" }
    });

    autocompleteOrigin.addListener("place_changed", () => {
        originPlace = autocompleteOrigin.getPlace();
        tryRoute();
    });

    autocompleteDestination.addListener("place_changed", () => {
        destinationPlace = autocompleteDestination.getPlace();
        tryRoute();
    });
}

// 🔥 SOLO EJECUTAR CUANDO HAY AMBOS
function tryRoute() {

    if (!originPlace || !destinationPlace) return;

    calculateRoute(
        originPlace.geometry.location,
        destinationPlace.geometry.location
    );
}

// 🚗 CALCULAR RUTAS (MEJORADO)
function calculateRoute(origin, destination) {

    polylines.forEach(p => p.setMap(null));
    polylines = [];

    directionsService.route({
        origin: origin,
        destination: destination,
        travelMode: google.maps.TravelMode.DRIVING,

        // 🔥 CLAVE PARA MÁS OPCIONES
        provideRouteAlternatives: true,
        avoidTolls: false,
        avoidHighways: false
    }, (result, status) => {

        if (status === "OK") {

            const bounds = new google.maps.LatLngBounds();

            console.log("RUTAS ENCONTRADAS:", result.routes.length);

            result.routes.forEach((route, index) => {

                const polyline = new google.maps.Polyline({
                    path: route.overview_path,
                    strokeColor: index === 0 ? "#FF0000" : "#999999",
                    strokeWeight: index === 0 ? 6 : 4,
                    map: map
                });

                polylines.push(polyline);

                route.overview_path.forEach(p => bounds.extend(p));

                polyline.addListener("click", () => {
                    selectRoute(index, route);
                });
            });

            map.fitBounds(bounds);

        } else {
            console.error("Error Directions API:", status);
        }
    });
}

// ✅ SELECCIONAR RUTA
function selectRoute(index, route) {

    selectedRoute = route;

    polylines.forEach((poly, i) => {
        poly.setOptions({
            strokeColor: i === index ? "#FF0000" : "#CCCCCC",
            strokeWeight: i === index ? 7 : 3
        });
    });

    const leg = route.legs[0];

    document.getElementById("routeInfo").classList.remove("hidden");

    document.getElementById("routeText").innerHTML = `
        🚗 Ruta ${index + 1}<br>
        ⏱ ${leg.duration.text}<br>
        📍 ${leg.distance.text}
    `;

    // 🔥 guardar datos
    document.getElementById("distance").value = leg.distance.value;
    document.getElementById("duration").value = leg.duration.value;
    document.getElementById("route_index").value = index;

    // 🧠 CLAVE: guardar ruta exacta (polyline comprimida)
    document.getElementById("route_polyline").value =
        google.maps.geometry.encoding.encodePath(route.overview_path);

    document.getElementById("routeInfo").classList.remove("hidden");

    document.getElementById("routeText").innerHTML = `
        🚗 Ruta ${index + 1}<br>
        ⏱ ${leg.duration.text}<br>
        📍 ${leg.distance.text}
    `;
}
</script>

<script 
src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places&callback=initMap" 
async defer>
</script>

</x-app-layout>