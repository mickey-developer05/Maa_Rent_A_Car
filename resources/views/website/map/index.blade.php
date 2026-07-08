@extends(WEBSITE)
@push('title', translate('Map'))

@section('content')
    <section class="breadcrumb-container">
        <img src="{{ asset('website/images/bg_1.jpg') }}" alt="" width="100%">

        <div class="ftco-animate pb-3">
            <p class="breadcrumbs">
                <span class="mr-2"><a href="{{ route('home') }}">{{ translate('Home') }} <i class="ion-ios-arrow-forward"></i></a></span>
                <span>{{ translate('Explore Map') }}</span>
            </p>

            <h1 class="bread">{{ translate('Explore Map') }}</h1>
        </div>
    </section>


    <div class="container">
        <div class="row">
            <div class="col-12 mt-5">
                <form id="get-route">
                    <div class="row justify-content-center mb-3">
                        <div class="col-md-3">
                            <select class="form-control select2" id="fromCity">
                                <option value="">{{ translate('Select a city') }}</option>

                                @foreach (cities() as $city)
                                    <option value="{{ $city }}">{{ $city }}</option>
                                @endforeach
                            </select>
                        </div>


                        <div class="col-md-3">
                            <select class="form-control select2" id="toCity">
                                <option value="">{{ translate('Select a city') }}</option>

                                @foreach (cities() as $city)
                                    <option value="{{ $city }}">{{ $city }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary h-100">{{ translate('Show Route') }}
                        </div>
                    </div>
                </form>

                <div class="text-center mt-3 fs-6">
                    <span>{{ translate('Distance:') }}</span>
                    <span id="distance">00</span>
                    <span class="me-4">{{ translate('km') }}</span>
                    <span>{{ translate('Estimated Time:') }}</span>
                    <span id="time">00</span>
                    <span>{{ translate('hour') }}</span>
                </div>
            </div>

            <div class="map-container">
                <div id="map" class="mb-5 shadow"></div>
                <div class="d-flex justify-content-center align-items-center" id="spinner-container">
                    <div class="spinner-border text-primary spinner-border-lg" role="status">
                        <span class="visually-hidden">{{ translate('Loading...') }}</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('js')

    <script>
        document.getElementById('get-route').addEventListener('submit', function(event) {
            event.preventDefault();
            document.querySelector('form button').disabled = true;
            document.querySelector('#map').classList.add('wait');
            document.querySelector('#spinner-container').classList.add('wait');
            findRoute()
        })

        var map = L.map('map');
        var mapLink = '<a href="http://openstreetmap.org">OpenStreetMap</a>';
        L.tileLayer(
            'http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: 'Map data &copy; ' + mapLink,
                maxZoom: 18,
            }).addTo(map);

        // routing control
        var routingControl = L.Routing.control({
            waypoints: [],
            show: false
        }).addTo(map);

        function enableMap() {
            document.querySelector('#map').classList.remove('wait');
            document.querySelector('#spinner-container').classList.remove('wait');
            document.querySelector('form button').disabled = false;
        }

        // calculate and display distance
        routingControl.on('routesfound', function(e) {
            let routes = e.routes;
            let distance = routes[0].summary.totalDistance / 1000;
            let time = routes[0].summary.totalTime / 3600

            document.getElementById('distance').innerHTML = distance.toFixed(2);
            document.getElementById('time').innerHTML = time.toFixed(2);

            enableMap()
        });

        // get coordinates
        async function getCoordinates(city) {
            let apiKey = @json(get_settings('map_api'));
            try {
                let response = await fetch(`https://api.openweathermap.org/geo/1.0/direct?q=${encodeURIComponent(city)}&limit=1&appid=${apiKey}`);
                let data = await response.json();
                if (data && data.length > 0) {
                    return {
                        lat: data[0].lat,
                        lng: data[0].lon
                    };
                } else {
                    error(`{{ translate('Could not find coordinates for') }} ${city}`);
                    enableMap()
                    return null;
                }
            } catch (error) {
                error("{{ translate('Error fetching coordinates:') }} " + error);
                enableMap()
                return null;
            }
        }

        // find route
        async function findRoute() {
            let fromCity = document.getElementById('fromCity').value;
            let toCity = document.getElementById('toCity').value;

            if (fromCity && toCity) {
                let fromCoordinates = await getCoordinates(fromCity);
                let toCoordinates = await getCoordinates(toCity);

                if (fromCoordinates && toCoordinates) {
                    routingControl.setWaypoints([
                        L.latLng(fromCoordinates.lat, fromCoordinates.lng),
                        L.latLng(toCoordinates.lat, toCoordinates.lng)
                    ]);
                    map.setView([fromCoordinates.lat, fromCoordinates.lng], 8);
                }
            } else {
                error("{{ translate('Please enter both cities') }}");
                enableMap()
            }
        }

        // current location on load
        function setCurrentLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    let lat = position.coords.latitude;
                    let lng = position.coords.longitude;

                    map.setView([lat, lng], 12);

                    L.marker([lat, lng]).addTo(map)
                        .bindPopup("<b>{{ translate('You are here!') }}</b>")
                        .openPopup();

                }, function(error) {
                    error("{{ translate('Unable to retrieve your location') }}");
                });
            } else {
                error("{{ translate('Geolocation is not supported by this browser') }}");
            }
        }

        setCurrentLocation();
    </script>
@endpush
