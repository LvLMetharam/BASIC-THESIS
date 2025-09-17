<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Find a Donation Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <style>
        /* Custom Leaflet popup style */
        .leaflet-popup-content-wrapper {
            border-radius: 12px;
            padding: 0;
            overflow: hidden;
        }
        .leaflet-popup-content {
            margin: 0 !important;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <!-- Header -->
    <header class="bg-[#b91c1c] shadow-md p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-white">🩸 Find a Donation Center</h1>
        <a href="{{ url('/') }}" class="px-4 py-2 bg-white text-[#b91c1c] rounded-lg font-medium shadow hover:bg-gray-100 transition">
            Return
        </a>
    </header>

    <!-- Main -->
    <main class="p-6">
        <div class="bg-white rounded-xl shadow-lg p-4">
            <h2 class="text-xl font-semibold text-gray-800 mb-3">Find Centers</h2>
            <p class="text-gray-600 mb-4">Click on a hospital marker to view details such as address, phone, and hours.</p>
            <div id="map" class="w-full h-[600px] rounded-lg shadow-md border"></div>
        </div>
    </main>

    <!-- Map Script -->
    <script>
        var map = L.map('map').setView([14.5995, 120.9842], 11); // Rizal area

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        @foreach($hospitals as $hospital)
            L.marker([{{ $hospital['latitude'] }}, {{ $hospital['longitude'] }}]).addTo(map)
                .bindPopup(`
                    <div class="bg-white p-4 w-64">
                        <h2 class="font-bold text-lg text-[#b91c1c] mb-1">{{ $hospital['hospital_name'] }}</h2>
                        <p class="text-sm text-gray-700 mb-2">{{ $hospital['address'] }}</p>
                        <p class="text-sm text-gray-700"><b>Hours:</b> {{ $hospital['hours'] }}</p>
                        <p class="text-sm text-gray-700"><b>Phone:</b> {{ $hospital['phone'] }}</p>
                        <div class="mt-3 flex gap-2">
                            <a href="tel:{{ $hospital['phone'] }}" class="px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700 transition">📞 Call</a>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ $hospital['latitude'] }},{{ $hospital['longitude'] }}" target="_blank" class="px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 transition">🗺 Directions</a>
                        </div>
                    </div>
                `);
        @endforeach
    </script>
</body>
</html>
