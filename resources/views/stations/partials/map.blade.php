@php
    $stationLatitude = old('latitude', isset($station) ? $station->latitude : null);
    $stationLongitude = old('longitude', isset($station) ? $station->longitude : null);
@endphp

<div class="station-map-toolbar mb-3">
    <div class="input-group">
        <input type="search" id="station-map-search" class="form-control" placeholder="Search for an address or place" autocomplete="off">
        <button type="button" id="station-map-search-button" class="btn btn-outline-primary">Search</button>
        <button type="button" id="station-map-current-location" class="btn btn-outline-secondary">Use my location</button>
    </div>
    <div id="station-map-search-results" class="list-group mt-2" hidden></div>
    <div id="station-map-feedback" class="small text-muted mt-2" role="status">
        Select a point on the map, search for a place, or use your current location.
    </div>
</div>

<div id="station-map" class="station-map rounded border" aria-label="Station location map"></div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mapElement = document.getElementById('station-map');
        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');
        const searchInput = document.getElementById('station-map-search');
        const searchButton = document.getElementById('station-map-search-button');
        const currentLocationButton = document.getElementById('station-map-current-location');
        const searchResults = document.getElementById('station-map-search-results');
        const feedback = document.getElementById('station-map-feedback');

        if (!mapElement || !latitudeInput || !longitudeInput || typeof L === 'undefined') {
            return;
        }

        const defaultCenter = [35.1318, 36.7578];
        const initialLatitude = parseFloat(@json($stationLatitude));
        const initialLongitude = parseFloat(@json($stationLongitude));
        const hasInitialLocation = Number.isFinite(initialLatitude) && Number.isFinite(initialLongitude);
        const map = L.map(mapElement).setView(hasInitialLocation ? [initialLatitude, initialLongitude] : defaultCenter, hasInitialLocation ? 16 : 13);
        let marker = null;

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        function updateFeedback(latitude, longitude, address) {
            const coordinates = `${latitude.toFixed(6)}, ${longitude.toFixed(6)}`;
            feedback.textContent = address ? `${address} (${coordinates})` : `Selected location: ${coordinates}`;
        }

        function setLocation(latitude, longitude, address, shouldReverseGeocode = true) {
            latitude = Number(latitude);
            longitude = Number(longitude);

            if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) {
                return;
            }

            latitudeInput.value = latitude.toFixed(8);
            longitudeInput.value = longitude.toFixed(8);

            if (marker) {
                marker.setLatLng([latitude, longitude]);
            } else {
                marker = L.marker([latitude, longitude], {draggable: true}).addTo(map);
                marker.on('dragend', function () {
                    const position = marker.getLatLng();
                    setLocation(position.lat, position.lng);
                });
            }

            map.setView([latitude, longitude], Math.max(map.getZoom(), 16));
            updateFeedback(latitude, longitude, address);

            if (shouldReverseGeocode && !address) {
                feedback.textContent = `Selected location: ${latitude.toFixed(6)}, ${longitude.toFixed(6)}. Looking up address...`;
                fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(latitude)}&lon=${encodeURIComponent(longitude)}`)
                    .then(response => response.ok ? response.json() : null)
                    .then(result => updateFeedback(latitude, longitude, result && result.display_name ? result.display_name : null))
                    .catch(() => updateFeedback(latitude, longitude));
            }
        }

        map.on('click', function (event) {
            setLocation(event.latlng.lat, event.latlng.lng);
        });

        if (hasInitialLocation) {
            setLocation(initialLatitude, initialLongitude, null, false);
        }

        function renderSearchResults(results) {
            searchResults.replaceChildren();
            results.forEach(function (result) {
                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'list-group-item list-group-item-action text-left';
                item.textContent = result.display_name;
                item.addEventListener('click', function () {
                    setLocation(result.lat, result.lon, result.display_name, false);
                    searchResults.hidden = true;
                });
                searchResults.appendChild(item);
            });
            searchResults.hidden = results.length === 0;
        }

        function searchPlace() {
            const query = searchInput.value.trim();
            if (query.length < 3) {
                feedback.textContent = 'Enter at least 3 characters to search.';
                return;
            }

            searchButton.disabled = true;
            feedback.textContent = 'Searching for places...';
            fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&limit=5&addressdetails=1&q=${encodeURIComponent(query)}`)
                .then(response => response.ok ? response.json() : [])
                .then(renderSearchResults)
                .then(() => {
                    if (searchResults.hidden) {
                        feedback.textContent = 'No matching places were found.';
                    }
                })
                .catch(() => {
                    searchResults.hidden = true;
                    feedback.textContent = 'The address search is temporarily unavailable. You can still place the marker manually.';
                })
                .finally(() => { searchButton.disabled = false; });
        }

        searchButton.addEventListener('click', searchPlace);
        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                searchPlace();
            }
        });

        currentLocationButton.addEventListener('click', function () {
            if (!navigator.geolocation) {
                feedback.textContent = 'Current location is not supported by this browser.';
                return;
            }

            currentLocationButton.disabled = true;
            feedback.textContent = 'Requesting your current location...';
            navigator.geolocation.getCurrentPosition(
                position => {
                    setLocation(position.coords.latitude, position.coords.longitude);
                    currentLocationButton.disabled = false;
                },
                () => {
                    feedback.textContent = 'Unable to read your current location. Please place the marker manually.';
                    currentLocationButton.disabled = false;
                },
                {enableHighAccuracy: true, timeout: 10000, maximumAge: 60000}
            );
        });

        setTimeout(() => map.invalidateSize(), 150);
    });
</script>
