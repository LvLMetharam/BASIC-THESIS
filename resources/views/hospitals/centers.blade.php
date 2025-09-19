<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find a Donation Center | PulsePoint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fecaca 0%, #fee2e2 50%, #fef2f2 100%);
            min-height: 100vh;
             cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="%23b91c1c" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>') 12 12, auto;
        }

         .custom-cursor {
            cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="%23b91c1c" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>') 12 12, auto;
        }
        
        .pulse-glow {
            animation: pulse-glow 2s infinite;
        }
        
        @keyframes pulse-glow {
            0% { box-shadow: 0 0 5px rgba(185, 28, 28, 0.3); }
            50% { box-shadow: 0 0 20px rgba(185, 28, 28, 0.6), 0 0 30px rgba(185, 28, 28, 0.4); }
            100% { box-shadow: 0 0 5px rgba(185, 28, 28, 0.3); }
        }
        
        .back-btn {
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        
        .back-btn:hover {
            transform: translateX(-5px) scale(1.05);
        }
        
        .map-container {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(185, 28, 28, 0.1);
        }
        
        .hospital-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            border-left: 4px solid #b91c1c;
        }
        
        .hospital-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(185, 28, 28, 0.2);
        }
        
        .bg-gradient-radial {
            background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 70%);
        }
        
        /* Custom Leaflet styles */
        .leaflet-popup-content-wrapper {
            border-radius: 16px;
            padding: 0;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: 2px solid #b91c1c;
        }
        
        .leaflet-popup-content {
            margin: 0 !important;
            padding: 0;
        }
        
        .leaflet-popup-tip {
            border-top-color: #b91c1c !important;
        }
        
        .search-container {
            position: relative;
        }
        
        .search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #e5e7eb;
            border-top: none;
            border-radius: 0 0 0.75rem 0.75rem;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .search-result-item {
            padding: 0.75rem;
            cursor: pointer;
            transition: background-color 0.2s;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .search-result-item:hover {
            background-color: #fee2e2;
        }
        
        .search-result-item:last-child {
            border-bottom: none;
        }
        
        .filter-btn {
            transition: all 0.3s ease;
        }
        
        .filter-btn.active {
            background: #b91c1c;
            color: white;
            transform: scale(1.05);
        }
        
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 2000;
            transform: translateX(400px);
            transition: transform 0.3s ease-out;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            z-index: 1000;
        }
        
        .spinner {
            border: 4px solid #fee2e2;
            border-top: 4px solid #b91c1c;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .hospital-marker {
            background: #b91c1c;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body class="custom-cursor">
    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-20 h-20 bg-white opacity-10 rounded-full pulse-glow"></div>
        <div class="absolute bottom-40 right-20 w-16 h-16 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 0.5s;"></div>
        <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 1s;"></div>
        <div class="absolute bg-gradient-radial w-full h-full"></div>
    </div>

    <!-- Header -->
    <header class="w-full bg-white shadow-lg sticky top-0 z-50">
        <div class="w-full px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo and Back Button -->
                <div class="flex items-center gap-4">
                    <!-- Back Button -->
                    <button onclick="goBack()" class="back-btn flex items-center gap-2 px-4 py-2 text-[#b91c1c] hover:bg-[#fee2e2] rounded-full transition-all">
                        <i class="fas fa-arrow-left text-lg"></i>
                        <span class="hidden sm:inline">Back</span>
                    </button>
                    
                    <!-- Logo -->
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-[#b91c1c] flex items-center justify-center rounded-full pulse-glow">
                            <img src="{{ asset('gallery/character.png') }}" alt="PulsePoint Logo" class="w-8 h-8">
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-[#b91c1c]">PulsePoint</h1>
                            <p class="text-sm text-gray-600">Donation Centers</p>
                        </div>
                    </div>
                </div>

                <!-- Controls -->
                <div class="flex items-center gap-4">
                    <!-- My Location Button -->
                    <button id="locationBtn" class="flex items-center gap-2 px-4 py-2 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition-colors">
                        <i class="fas fa-location-arrow"></i>
                        <span class="hidden sm:inline">My Location</span>
                    </button>
                    
              
                </div>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-6 py-8 relative z-10">
        <!-- Page Title -->
        <div class="text-center mb-10">
            <h2 class="text-4xl font-bold text-[#b91c1c] mb-4">
                <i class="fas fa-map-marker-alt mr-3"></i>
                Find Blood Donation Centers
            </h2>
            <p class="text-xl text-gray-700 max-w-3xl mx-auto">
                Locate nearby hospitals and donation centers in Rizal Province. Find contact information, hours, and get directions.
            </p>
            
            <!-- Quick Stats -->
            <div class="flex justify-center gap-6 mt-8 flex-wrap">
                <div class="bg-white rounded-xl p-4 shadow-lg">
                    <div class="text-2xl font-bold text-[#b91c1c]" id="totalCenters">5</div>
                    <div class="text-sm text-gray-600">Donation Centers</div>
                </div>
                <div class="bg-white rounded-xl p-4 shadow-lg">
                    <div class="text-2xl font-bold text-green-600">24/7</div>
                    <div class="text-sm text-gray-600">Always Open</div>
                </div>
                <div class="bg-white rounded-xl p-4 shadow-lg">
                    <div class="text-2xl font-bold text-blue-600">100%</div>
                    <div class="text-sm text-gray-600">Coverage</div>
                </div>
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="mb-8 bg-white rounded-2xl shadow-lg p-6">
            <div class="flex flex-col lg:flex-row gap-4 items-center">
                <!-- Search Bar -->
                <div class="search-container flex-1 w-full lg:w-auto">
                    <div class="relative">
                        <input type="text" 
                               id="searchInput" 
                               placeholder="Search for hospitals or locations..." 
                               class="w-full px-4 py-3 pl-12 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-[#b91c1c] focus:border-transparent outline-none transition-all">
                        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <div id="searchResults" class="search-results hidden"></div>
                    </div>
                </div>
                
                <!-- Filter Buttons -->
                <div class="flex gap-3 flex-wrap">
                    <button class="filter-btn active px-4 py-2 bg-gray-100 text-gray-700 rounded-full font-medium" data-filter="all">
                        <i class="fas fa-th mr-2"></i>All Centers
                    </button>
                    <button class="filter-btn px-4 py-2 bg-gray-100 text-gray-700 rounded-full font-medium" data-filter="nearest">
                        <i class="fas fa-map-marker-alt mr-2"></i>Nearest
                    </button>
                    <button class="filter-btn px-4 py-2 bg-gray-100 text-gray-700 rounded-full font-medium" data-filter="24h">
                        <i class="fas fa-clock mr-2"></i>24 Hours
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Map Section -->
            <div class="lg:col-span-2">
                <div class="map-container rounded-2xl shadow-lg overflow-hidden relative">
                    <div id="loadingMap" class="loading-overlay">
                        <div class="text-center">
                            <div class="spinner mb-4"></div>
                            <p class="text-[#b91c1c] font-medium">Loading map...</p>
                        </div>
                    </div>
                    <div id="map" class="w-full h-[600px]"></div>
                </div>
            </div>
            
            <!-- Hospital List Section -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-[#b91c1c] mb-6 flex items-center gap-2">
                        <i class="fas fa-hospital-alt"></i>
                        Donation Centers
                    </h3>
                    
                    <div class="space-y-4" id="hospitalList">
                        <!-- Hospital cards will be populated here -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Emergency Contact Section -->
        <div class="mt-12 bg-gradient-to-r from-red-50 to-red-100 rounded-2xl p-8 border border-red-200">
            <div class="text-center">
                <div class="w-16 h-16 bg-[#b91c1c] rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-phone text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-[#b91c1c] mb-4">Need Urgent Blood?</h3>
                <p class="text-gray-700 mb-6 max-w-2xl mx-auto">
                    In case of medical emergencies requiring immediate blood transfusion, contact the emergency hotline or visit the nearest hospital directly.
                </p>
                <div class="flex justify-center gap-4 flex-wrap">
                    <a href="tel:911" class="px-6 py-3 bg-[#b91c1c] text-white rounded-full hover:bg-[#991b1b] transition-colors flex items-center gap-2 font-semibold">
                        <i class="fas fa-ambulance"></i>
                        Emergency: 911
                    </a>
                    <a href="tel:143" class="px-6 py-3 bg-green-600 text-white rounded-full hover:bg-green-700 transition-colors flex items-center gap-2 font-semibold">
                        <i class="fas fa-phone"></i>
                        DOH Hotline: 143
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification -->
    <div id="notification" class="notification bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
        <i class="fas fa-check-circle mr-2"></i>
        <span id="notificationText">Action completed!</span>
    </div>

    <script>
        // Hospital data
        const hospitals = [
            {
                'hospital_name': 'Rizal Provincial Hospital System (RPHS) - Angono',
                'latitude': 14.5266,
                'longitude': 121.1534,
                'address': 'G5G2+MV6, Jade St, Angono, 1930 Rizal',
                'hours': 'Open 24 hours',
                'phone': '0950 201 0567',
            },
            {
                'hospital_name': 'Margarito A. Duavit Memorial Hospital',
                'latitude': 14.4650,
                'longitude': 121.1920,
                'address': 'F5QP+JHV, National Rd, Binangonan, Rizal',
                'hours': 'Open 24 hours',
                'phone': '(02) 8256 3000',
            },
            {
                'hospital_name': 'Ynares Municipal Hospital',
                'latitude': 14.3516,
                'longitude': 121.3227,
                'address': '474 National Road, Second District (POB.), 1990 Jala-Jala, Rizal',
                'hours': 'Open 24 hours',
                'phone': '(02) 8401 4526',
            },
            {
                'hospital_name': 'Casimiro A. Ynares Sr. Memorial Hospital',
                'latitude': 14.7328,
                'longitude': 121.1485,
                'address': 'Becco Street, Rodriguez, 1860 Rizal',
                'hours': 'Open 24 hours',
                'phone': '0920 432 7079',
            },
            {
                'hospital_name': 'Rizal Provincial Hospital - Morong',
                'latitude': 14.5131,
                'longitude': 121.2390,
                'address': 'T. Claudio, Morong, 1960 Rizal',
                'hours': 'Open 24 hours',
                'phone': '(02) 8653 1051',
            }
        ];

        let map;
        let markers = [];
        let userLocation = null;

        document.addEventListener('DOMContentLoaded', function() {
            initializeMap();
            populateHospitalList();
            setupEventListeners();
            
            // Hide loading overlay after map loads
            setTimeout(() => {
                document.getElementById('loadingMap').style.display = 'none';
            }, 2000);
        });

        function initializeMap() {
            // Initialize map centered on Rizal
            map = L.map('map').setView([14.5995, 121.1842], 11);

            // Add tile layer
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors | PulsePoint Blood Donation System'
            }).addTo(map);

            // Add hospital markers
            hospitals.forEach((hospital, index) => {
                const marker = L.marker([hospital.latitude, hospital.longitude])
                    .addTo(map)
                    .bindPopup(createPopupContent(hospital));
                
                markers.push({ marker, hospital, index });
            });
        }

        function createPopupContent(hospital) {
            return `
                <div class="p-6 min-w-80">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 bg-[#b91c1c] rounded-full flex items-center justify-center">
                            <i class="fas fa-hospital-alt text-white"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-[#b91c1c]">${hospital.hospital_name}</h3>
                            <div class="flex items-center gap-2 text-sm text-green-600">
                                <i class="fas fa-clock"></i>
                                <span>${hospital.hours}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-3 mb-4">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-map-marker-alt text-[#b91c1c] mt-1"></i>
                            <p class="text-gray-700 text-sm">${hospital.address}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-phone text-[#b91c1c]"></i>
                            <p class="text-gray-700 text-sm">${hospital.phone}</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-2">
                        <a href="tel:${hospital.phone}" 
                           class="flex-1 px-3 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition-colors text-center flex items-center justify-center gap-2">
                            <i class="fas fa-phone"></i>
                            Call Now
                        </a>
                        <a href="https://www.google.com/maps/search/?api=1&query=${hospital.latitude},${hospital.longitude}" 
                           target="_blank" 
                           class="flex-1 px-3 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors text-center flex items-center justify-center gap-2">
                            <i class="fas fa-directions"></i>
                            Directions
                        </a>
                    </div>
                </div>
            `;
        }

        function populateHospitalList() {
            const hospitalList = document.getElementById('hospitalList');
            hospitalList.innerHTML = '';

            hospitals.forEach((hospital, index) => {
                const card = createHospitalCard(hospital, index);
                hospitalList.appendChild(card);
            });
        }

        function createHospitalCard(hospital, index) {
            const card = document.createElement('div');
            card.className = 'hospital-card rounded-xl p-4 shadow-md cursor-pointer';
            card.onclick = () => focusOnHospital(index);
            
            card.innerHTML = `
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-[#b91c1c] rounded-full flex items-center justify-center">
                        <i class="fas fa-hospital-alt text-white text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-gray-800 text-sm leading-tight">${hospital.hospital_name}</h4>
                        <div class="flex items-center gap-1 text-xs text-green-600 mt-1">
                            <i class="fas fa-clock"></i>
                            <span>24/7</span>
                        </div>
                    </div>
                </div>
                
                <div class="text-xs text-gray-600 mb-3 flex items-start gap-2">
                    <i class="fas fa-map-marker-alt text-[#b91c1c] mt-0.5"></i>
                    <span>${hospital.address}</span>
                </div>
                
                <div class="flex gap-2">
                    <a href="tel:${hospital.phone}" 
                       class="flex-1 px-3 py-1.5 bg-green-600 text-white text-xs rounded-lg hover:bg-green-700 transition-colors text-center"
                       onclick="event.stopPropagation()">
                        <i class="fas fa-phone mr-1"></i>Call
                    </a>
                    <button class="flex-1 px-3 py-1.5 bg-[#b91c1c] text-white text-xs rounded-lg hover:bg-[#991b1b] transition-colors"
                            onclick="event.stopPropagation(); focusOnHospital(${index})">
                        <i class="fas fa-eye mr-1"></i>View
                    </button>
                </div>
            `;
            
            return card;
        }

        function focusOnHospital(index) {
            const hospital = hospitals[index];
            map.setView([hospital.latitude, hospital.longitude], 15);
            markers[index].marker.openPopup();
            showNotification(`Focused on ${hospital.hospital_name}`);
        }

        function setupEventListeners() {
            // Back button
            window.goBack = function() {
                if (history.length > 1) {
                    history.back();
                } else {
                    window.location.href = '/';
                }
            };

            // My Location button
            document.getElementById('locationBtn').addEventListener('click', function() {
                if (navigator.geolocation) {
                    const btn = this;
                    const icon = btn.querySelector('i');
                    
                    icon.classList.add('fa-spin');
                    btn.disabled = true;
                    
                    navigator.geolocation.getCurrentPosition(function(position) {
                        userLocation = [position.coords.latitude, position.coords.longitude];
                        
                        // Add user marker
                        L.marker(userLocation, {
                            icon: L.divIcon({
                                html: '<i class="fas fa-user text-blue-600" style="font-size: 20px;"></i>',
                                className: 'custom-div-icon',
                                iconSize: [30, 30],
                                iconAnchor: [15, 15]
                            })
                        }).addTo(map).bindPopup('Your Location');
                        
                        map.setView(userLocation, 13);
                        showNotification('Location found successfully!');
                        
                        icon.classList.remove('fa-spin');
                        btn.disabled = false;
                    }, function() {
                        showNotification('Unable to get your location', 'error');
                        icon.classList.remove('fa-spin');
                        btn.disabled = false;
                    });
                } else {
                    showNotification('Geolocation is not supported', 'error');
                }
            });

            // Search functionality
            const searchInput = document.getElementById('searchInput');
            const searchResults = document.getElementById('searchResults');
            
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase();
                
                if (query.length > 0) {
                    const filteredHospitals = hospitals.filter(hospital =>
                        hospital.hospital_name.toLowerCase().includes(query) ||
                        hospital.address.toLowerCase().includes(query)
                    );
                    
                    displaySearchResults(filteredHospitals);
                } else {
                    searchResults.classList.add('hidden');
                }
            });

            // Filter buttons
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    // Update active state
                    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    const filter = this.dataset.filter;
                    applyFilter(filter);
                });
            });
        }

        function displaySearchResults(results) {
            const searchResults = document.getElementById('searchResults');
            
            if (results.length > 0) {
                searchResults.innerHTML = results.map((hospital, index) => `
                    <div class="search-result-item" onclick="selectSearchResult(${hospitals.indexOf(hospital)})">
                        <div class="font-medium text-sm">${hospital.hospital_name}</div>
                        <div class="text-xs text-gray-600">${hospital.address}</div>
                    </div>
                `).join('');
                searchResults.classList.remove('hidden');
            } else {
                searchResults.innerHTML = '<div class="search-result-item text-gray-500">No results found</div>';
                searchResults.classList.remove('hidden');
            }
        }

        function selectSearchResult(index) {
            focusOnHospital(index);
            document.getElementById('searchInput').value = hospitals[index].hospital_name;
            document.getElementById('searchResults').classList.add('hidden');
        }

        function applyFilter(filter) {
            // Implementation for different filters
            switch (filter) {
                case 'all':
                    showNotification('Showing all donation centers');
                    break;
                case 'nearest':
                    if (userLocation) {
                        // Sort by distance logic would go here
                        showNotification('Showing nearest centers');
                    } else {
                        showNotification('Please enable location first', 'error');
                    }
                    break;
                case '24h':
                    showNotification('All centers are open 24 hours');
                    break;
            }
        }

        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const notificationText = document.getElementById('notificationText');
            
            notification.className = `notification px-6 py-3 rounded-lg shadow-lg ${
                type === 'success' ? 'bg-green-500' : 'bg-red-500'
            } text-white`;
            
            notificationText.textContent = message;
            notification.classList.add('show');
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }

        // Hide search results when clicking outside
        document.addEventListener('click', function(e) {
            const searchContainer = document.querySelector('.search-container');
            if (!searchContainer.contains(e.target)) {
                document.getElementById('searchResults').classList.add('hidden');
            }
        });
    </script>
</body>
</html>