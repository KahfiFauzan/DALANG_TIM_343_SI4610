<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Addresses') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>
    <form method="post" action="{{ route('profile.address.update') }}" class="mt-6 space-y-6">
    @csrf
    <!-- MAP SECTION -->
    <section class="mt-6 p-4 border rounded bg-gray-50">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Select Location on Map</h3>
        <div id="map" style="height: 400px; width: 100%;"></div>

        <!-- Hidden fields to store lat/lng -->
        <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', optional($user->userAddress)->latitude) }}">
        <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', optional($user->userAddress)->longitude) }}">

        <div class="mt-4 flex justify-between gap-4">
            <button type="button" id="btn-gps" class="px-4 py-2 bg-black text-white rounded hover:bg-gray-900">Use My Location</button>
            <input type="text" id="location-search" placeholder="Search location" class="flex-grow rounded border border-gray-300 px-3 py-2" />
            <button type="button" id="btn-search" class="px-4 py-2 bg-black text-white rounded hover:bg-gray-900">Search</button>
        </div>
    </section>
    <section class="mt-6 p-4 border rounded bg-gray-50">
        <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Address Information') }}</h3>

        <div>
            <x-input-label for="address" :value="__('Alamat Lengkap (Blok dan No Rumah)')" />
            <x-text-input id="address" name="address" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" autocomplete="off" value="{{ old('address', optional($user->userAddress)->address) }}" />
            <x-input-error class="mt-2" :messages="$errors->get('address')" />
        </div>

        <div>
            <x-input-label for="province" :value="__('Province')" />
            <input list="province-list" id="province" name="province"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                   autocomplete="off" value="{{ old('province', optional($user->userAddress)->province) }}" />
            <datalist id="province-list"></datalist>
            <x-input-error class="mt-2" :messages="$errors->get('province')" />
        </div>

        <div>
            <x-input-label for="city" :value="__('City')" />
            <input list="city-list" id="city" name="city"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                   autocomplete="off" value="{{ old('city', optional($user->userAddress)->city) }}" />
            <datalist id="city-list"></datalist>
            <x-input-error class="mt-2" :messages="$errors->get('city')" />
        </div>

        <div>
            <x-input-label for="kecamatan" :value="__('Kecamatan')" />
            <input list="kecamatan-list" id="kecamatan" name="kecamatan"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                   autocomplete="off" value="{{ old('kecamatan', optional($user->userAddress)->kecamatan) }}" />
            <datalist id="kecamatan-list"></datalist>
            <x-input-error class="mt-2" :messages="$errors->get('kecamatan')" />
        </div>

        <div>
            <x-input-label for="postal_code" :value="__('Postal Code')" />
            <input list="postal_code-list" id="postal_code" name="postal_code"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                   autocomplete="off" value="{{ old('postal_code', optional($user->userAddress)->postal_code) }}" />
            <datalist id="postal_code-list"></datalist>
            <x-input-error class="mt-2" :messages="$errors->get('postal_code')" />
        </div>

        <div>
            <x-input-label for="country" :value="__('Country')" />
            <input list="country-list" id="country" name="country"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                   autocomplete="off" value="{{ old('country', optional($user->userAddress)->country) }}" />
            <datalist id="country-list"></datalist>
            <x-input-error class="mt-2" :messages="$errors->get('country')" />
        </div>
    </section>

    <div class="flex justify-between items-center gap-4">
        <x-primary-button>{{ __('Save') }}</x-primary-button>

        @if (session('status') === 'profile-updated')
            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
               class="text-sm text-gray-600">
                {{ __('Saved.') }}
            </p>
        @endif
    </div>
</form>
</section>

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js" crossorigin=""></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const map = L.map('map').setView([-6.2, 106.816666], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors',
        }).addTo(map);

        let marker;

        const setMarker = (lat, lng) => {
            if (!marker) {
                marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                marker.on('dragend', function (e) {
                    const pos = e.target.getLatLng();
                    updateForm(pos.lat, pos.lng);
                });
            } else {
                marker.setLatLng([lat, lng]);
            }
            map.setView([lat, lng], 15);
            updateForm(lat, lng);
        };

        const updateForm = (lat, lng) => {
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1`)
                .then(res => res.json())
                .then(data => {
                    const addr = data.address || {};
                    document.getElementById('province').value = addr.state || '';
                    document.getElementById('city').value = addr.city || addr.town || addr.village || '';
                    document.getElementById('kecamatan').value = addr.suburb || addr.city_district || '';
                    document.getElementById('postal_code').value = addr.postcode || '';
                    document.getElementById('country').value = addr.country || '';
                });
        };

        document.getElementById('btn-gps').addEventListener('click', () => {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(pos => {
                    setMarker(pos.coords.latitude, pos.coords.longitude);
                }, () => alert('Could not get your location'));
            } else {
                alert('Geolocation not supported');
            }
        });

        document.getElementById('btn-search').addEventListener('click', () => {
            const query = document.getElementById('location-search').value;
            if (!query) return;

            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&addressdetails=1`)
                .then(res => res.json())
                .then(data => {
                    if (data.length > 0) {
                        setMarker(data[0].lat, data[0].lon);
                    } else {
                        alert('Location not found');
                    }
                });
        });

        const existingLat = parseFloat(document.getElementById('latitude').value);
        const existingLng = parseFloat(document.getElementById('longitude').value);
        if (!isNaN(existingLat) && !isNaN(existingLng)) {
            setMarker(existingLat, existingLng);
        }
    });
</script>
