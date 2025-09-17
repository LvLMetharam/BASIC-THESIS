<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Blood Inventories - PulsePoint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fecaca 0%, #fee2e2 50%, #fef2f2 100%);
            min-height: 100vh;
        }
        
        #map { 
            height: 600px; 
            border-radius: 1rem;
            box-shadow: 0 20px 40px rgba(185, 28, 28, 0.15);
        }
        
        .leaflet-popup-content-wrapper {
            border-radius: 1rem;
            padding: 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .leaflet-popup-content {
            margin: 0 !important;
            padding: 0;
        }
        
        .leaflet-popup-tip {
            border-top-color: #b91c1c !important;
        }
        
        
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        
        .pulse-glow {
            animation: pulse-glow 2s infinite;
        }
        
        @keyframes pulse-glow {
            0% { box-shadow: 0 0 5px rgba(185, 28, 28, 0.3); }
            50% { box-shadow: 0 0 20px rgba(185, 28, 28, 0.6), 0 0 30px rgba(185, 28, 28, 0.4); }
            100% { box-shadow: 0 0 5px rgba(185, 28, 28, 0.3); }
        }
        
        .slide-in {
            animation: slideIn 0.8s ease-out forwards;
            opacity: 0;
            transform: translateX(-50px);
        }
        
        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .zoom-in {
            animation: zoomIn 0.6s ease-out forwards;
            opacity: 0;
            transform: scale(0.9);
        }
        
        @keyframes zoomIn {
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .blood-type-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            border: 2px solid transparent;
        }
        
        .blood-type-card:hover {
            transform: translateY(-5px) scale(1.02);
            border-color: #b91c1c;
            box-shadow: 0 15px 30px rgba(185, 28, 28, 0.2);
        }
        
        .control-panel {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(185, 28, 28, 0.1);
        }
        
        .legend {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .back-btn {
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        
        .back-btn:hover {
            transform: translateX(-5px) scale(1.05);
        }
        
        .stats-counter {
            font-size: 2rem;
            font-weight: bold;
            color: #b91c1c;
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
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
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
        
        /* Custom marker styles */
        .custom-marker {
            background: #b91c1c;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }
        
        .bg-gradient-radial {
            background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 70%);
        }
    </style>
</head>
<body>
    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-20 h-20 bg-white opacity-10 rounded-full pulse-glow"></div>
        <div class="absolute bottom-40 right-20 w-16 h-16 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 0.5s;"></div>
        <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 1s;"></div>
        <div class="absolute bg-gradient-radial w-full h-full"></div>
    </div>

    <!-- Header -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo and Title -->
                <div class="flex items-center gap-4">
                    <!-- Back Button -->
                    <button onclick="goBack()" class="back-btn flex items-center gap-2 px-4 py-2 text-[#b91c1c] hover:bg-[#fee2e2] rounded-full transition-all">
                        <i class="fas fa-arrow-left text-lg"></i>
                        <span class="hidden sm:inline">Back</span>
                    </button>
                    
                    <!-- Logo -->
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-[#b91c1c] flex items-center justify-center rounded-full pulse-glow">
                            <img src="gallery/character.png" alt="PulsePoint Logo" class="h-8 w-8 object-contain" onerror="this.innerHTML='<i class=\'fas fa-tint text-white\'></i>'">
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-[#b91c1c]">PulsePoint</h1>
                            <p class="text-sm text-gray-600">Blood Inventory System</p>
                        </div>
                    </div>
                </div>

                <!-- Controls -->
                <div class="flex items-center gap-4">
                    <!-- Refresh Button -->
                    <button id="refreshBtn" class="flex items-center gap-2 px-4 py-2 bg-[#b91c1c] text-white rounded-full hover:bg-[#991b1b] transition-colors">
                        <i class="fas fa-sync-alt"></i>
                        <span class="hidden sm:inline">Refresh</span>
                    </button>
                    
                    <!-- View Toggle -->
                    <div class="flex bg-gray-100 rounded-full p-1">
                        <button id="mapViewBtn" class="view-btn active px-4 py-2 rounded-full transition-colors">
                            <i class="fas fa-map-marked-alt"></i>
                        </button>
                        <button id="listViewBtn" class="view-btn px-4 py-2 rounded-full transition-colors">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-6 py-8">
        <!-- Page Title and Stats -->
        <div class="text-center mb-8 slide-in">
            <div class="floating">
                <h2 class="text-4xl font-bold text-[#b91c1c] mb-4">
                    <i class="fas fa-hospital-alt mr-3"></i>
                    Rizal Provincial Hospital System
                </h2>
                <p class="text-xl text-gray-700 mb-6">Real-time Blood Inventory Monitoring</p>
            </div>




            <div class="stats-container flex gap-4 justify-center my-4">
    <div class="stat-box text-center">
      <div class="stats-counter" id="hospitalCount">0</div>
      <div class="text-sm text-gray-600">Hospitals</div>
    </div>
    <div class="stat-box text-center">
      <div class="stats-counter" id="totalUnits">0</div>
      <div class="text-sm text-gray-600">Total Units</div>
    </div>
    <div class="stat-box text-center">
      <div class="stats-counter" id="avgSupply">0</div>
      <div class="text-sm text-gray-600">Average Supply</div>
    </div>
  </div>
            
           

        <!-- Control Panel -->
        <div class="control-panel rounded-xl p-4 mb-6 shadow-lg zoom-in">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <!-- Search -->
                <div class="relative flex-1 min-w-64">
                    <input type="text" id="searchInput" placeholder="Search hospitals..." 
                           class="w-full px-4 py-2 pl-10 border border-gray-300 rounded-full focus:ring-2 focus:ring-[#b91c1c] focus:border-transparent outline-none">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
                
                <!-- Blood Type Filter -->
                <div class="flex gap-2">
                    <button class="filter-btn active px-3 py-2 bg-[#b91c1c] text-white rounded-full text-sm font-medium" data-type="all">All</button>
                    <button class="filter-btn px-3 py-2 bg-gray-200 text-gray-700 rounded-full text-sm font-medium" data-type="low">Low Stock</button>
                    <button class="filter-btn px-3 py-2 bg-gray-200 text-gray-700 rounded-full text-sm font-medium" data-type="critical">Critical</button>
                </div>
            </div>
        </div>

        <!-- Map and Legend Container -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Map -->
            <div class="lg:col-span-3 relative">
                <div id="loadingOverlay" class="loading-overlay">
                    <div class="text-center">
                        <div class="spinner mb-4"></div>
                        <p class="text-[#b91c1c] font-medium">Loading hospital data...</p>
                    </div>
                </div>
                <div id="map" class="zoom-in"></div>
            </div>
            
            <!-- Legend and Info Panel -->
            <div class="lg:col-span-1">
                <div class="legend rounded-xl p-6 shadow-lg zoom-in">
                    <h3 class="text-lg font-bold text-[#b91c1c] mb-4 flex items-center gap-2">
                        <i class="fas fa-info-circle"></i>
                        Legend
                    </h3>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-4 h-4 bg-green-500 rounded-full"></div>
                            <span class="text-sm">Good Stock (50+ units)</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-4 h-4 bg-yellow-500 rounded-full"></div>
                            <span class="text-sm">Low Stock (10-49 units)</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-4 h-4 bg-red-500 rounded-full"></div>
                            <span class="text-sm">Critical (0-9 units)</span>
                        </div>
                    </div>
                    
                    <div class="border-t pt-4">
                        <h4 class="font-semibold text-gray-800 mb-2">Blood Types</h4>
                        <div class="grid grid-cols-2 gap-2 text-sm">
                            <div class="flex items-center gap-1">
                                <i class="fas fa-tint text-red-500"></i>
                                <span>Type A</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <i class="fas fa-tint text-red-600"></i>
                                <span>Type B</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <i class="fas fa-tint text-red-700"></i>
                                <span>Type O</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <i class="fas fa-tint text-red-800"></i>
                                <span>Type AB</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="border-t pt-4 mt-4">
                        <h4 class="font-semibold text-gray-800 mb-2">Quick Actions</h4>
                        <button class="w-full mb-2 px-3 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors text-sm">
                            <i class="fas fa-download mr-2"></i>Export Data
                        </button>
                        <button class="w-full px-3 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors text-sm">
                            <i class="fas fa-print mr-2"></i>Print Report
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hospital List View (Hidden by default) -->
        <div id="listView" class="hidden mt-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="hospitalList">
                <!-- Hospital cards will be populated here -->
            </div>
        </div>
    </div>

    <!-- Notification -->
    <div id="notification" class="notification bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
        <i class="fas fa-check-circle mr-2"></i>
        <span id="notificationText">Data updated successfully!</span>
    </div>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        // Sample data - replace with your actual data
       
       const hospitals = [
      {
        hospital_name: 'Rizal Provincial Hospital System (RPHS) - Angono',
        latitude: 14.5266,
        longitude: 121.1534,
        address: 'G5G2+MV6, Jade St, Angono, 1930 Rizal',
        hours: 'Open 24 hours',
        phone: '0950 201 0567',
        supply_Apos: 10,
        supply_Aneg: 5,
        supply_Bpos: 8,
        supply_Bneg: 4,
        supply_ABpos: 6,
        supply_ABneg: 3,
        supply_Opos: 12,
        supply_Oneg: 7
      },
      {
        hospital_name: 'Margarito A. Duavit Memorial Hospital',
        latitude: 14.4650,
        longitude: 121.1920,
        address: 'F5QP+JHV, National Rd, Binangonan, Rizal',
        hours: 'Open 24 hours',
        phone: '(02) 8256 3000',
        supply_Apos: 2,
        supply_Aneg: 1,
        supply_Bpos: 3,
        supply_Bneg: 2,
        supply_ABpos: 1,
        supply_ABneg: 0,
        supply_Opos: 4,
        supply_Oneg: 2
      },
      {
        hospital_name: 'Ynares Municipal Hospital',
        latitude: 14.3516,
        longitude: 121.3227,
        address: '474 National Road, Second District (POB.), 1990 Jala-Jala, Rizal',
        hours: 'Open 24 hours',
        phone: '(02) 8401 4526',
        supply_Apos: 20,
        supply_Aneg: 10,
        supply_Bpos: 15,
        supply_Bneg: 8,
        supply_ABpos: 12,
        supply_ABneg: 6,
        supply_Opos: 25,
        supply_Oneg: 12
      },
      {
        hospital_name: 'Casimiro A. Ynares Sr. Memorial Hospital',
        latitude: 14.7328,
        longitude: 121.1485,
        address: 'Becco Street, Rodriguez, 1860 Rizal',
        hours: 'Open 24 hours',
        phone: '0920 432 7079',
        supply_Apos: 3,
        supply_Aneg: 2,
        supply_Bpos: 4,
        supply_Bneg: 1,
        supply_ABpos: 2,
        supply_ABneg: 1,
        supply_Opos: 5,
        supply_Oneg: 2
      },
      {
        hospital_name: 'Rizal Provincial Hospital - Morong',
        latitude: 14.5131,
        longitude: 121.2390,
        address: 'T. Claudio, Morong, 1960 Rizal',
        hours: 'Open 24 hours',
        phone: '(02) 8653 1051',
        supply_Apos: 1,
        supply_Aneg: 1,
        supply_Bpos: 2,
        supply_Bneg: 2,
        supply_ABpos: 1,
        supply_ABneg: 1,
        supply_Opos: 3,
        supply_Oneg: 2
      }
    ];



    let map;
    let markers = [];
    let currentView = 'map';

    document.addEventListener('DOMContentLoaded', function() {
      initializeMap();
      updateStats();
      setupEventListeners();

      // Hide loading overlay after 2 seconds
      setTimeout(() => {
        document.getElementById('loadingOverlay').style.display = 'none';
      }, 2000);
    });

    function initializeMap() {
      // Initialize map centered to fit all hospitals
      const latLngs = hospitals.map(h => [h.latitude, h.longitude]);
      const bounds = L.latLngBounds(latLngs);
      map = L.map('map').fitBounds(bounds);

      // Tile Layer
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors | PulsePoint Blood Inventory System'
      }).addTo(map);

      // Add markers for each hospital
      addHospitalMarkers();
    }

    function addHospitalMarkers() {
      hospitals.forEach(hospital => {
        const totalSupply =
          hospital.supply_Apos + hospital.supply_Aneg +
          hospital.supply_Bpos + hospital.supply_Bneg +
          hospital.supply_ABpos + hospital.supply_ABneg +
          hospital.supply_Opos + hospital.supply_Oneg;
        

        const markerColor = getMarkerColor(totalSupply);
        const customIcon = L.divIcon({
          className: 'custom-marker',
          html: `<div style="background: ${markerColor}; width: 20px; height: 20px; border-radius: 50%; border: 3px solid white; box-shadow: 0 4px 8px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center;"><i class="fas fa-hospital" style="color: white; font-size: 10px;"></i></div>`,
          iconSize: [26, 26],
          iconAnchor: [13, 13]
        });

        const popupContent = createPopupContent(hospital, totalSupply);

        const marker = L.marker([hospital.latitude, hospital.longitude], { icon: customIcon })
          .addTo(map)
          .bindPopup(createPopupContent(hospital));
        markers.push({ marker, hospital, totalSupply });
      });
    }

    function createPopupContent(hospital, totalSupply) {
  const statusClass = getStatusClass(totalSupply);
  const statusText = getStatusText(totalSupply);
  return `
    <div class="p-4 min-w-64">
      <div class="flex items-center gap-3 mb-3">
        <div class="w-10 h-10 bg-[#b91c1c] rounded-full flex items-center justify-center">
          <i class="fas fa-hospital text-white"></i>
        </div>
        <div>
          <h2 class="text-lg font-bold text-[#b91c1c]">${hospital.hospital_name}</h2>
          <div class="flex items-center gap-2">
            <span class="px-2 py-1 rounded-full text-xs font-medium ${statusClass}">${statusText}</span>
            <span class="text-sm text-gray-600">Total: ${totalSupply} units</span>
          </div>
        </div>
      </div>
      <!-- Optional: list individual blood types -->
      <div>
        <p>Blood Samples:</p>
        <ul class="text-sm list-disc list-inside">
          <li>A+: ${hospital.supply_Apos}</li>
          <li>A-: ${hospital.supply_Aneg}</li>
          <li>B+: ${hospital.supply_Bpos}</li>
          <li>B-: ${hospital.supply_Bneg}</li>
          <li>AB+: ${hospital.supply_ABpos}</li>
          <li>AB-: ${hospital.supply_ABneg}</li>
          <li>O+: ${hospital.supply_Opos}</li>
          <li>O-: ${hospital.supply_Oneg}</li>
        </ul>
      </div>
      <!-- Buttons or other info -->
      <div class="flex gap-2 mt-4">
        <button class="flex-1 px-3 py-2 bg-[#b91c1c] text-white rounded-lg hover:bg-[#991b1b] transition-colors text-sm">
          <i class="fas fa-info-circle mr-1"></i>Details
        </button>
        <button class="flex-1 px-3 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors text-sm">
          <i class="fas fa-route mr-1"></i>Directions
        </button>
      </div>
    </div>
  `;
}

    function getMarkerColor(totalSupply) {
      if (totalSupply >= 50) return '#22c55e'; // Green
      if (totalSupply >= 10) return '#eab308'; // Yellow
      return '#ef4444'; // Red
    }

    function getStatusClass(totalSupply) {
      if (totalSupply >= 50) return 'bg-green-100 text-green-800';
      if (totalSupply >= 10) return 'bg-yellow-100 text-yellow-800';
      return 'bg-red-100 text-red-800';
    }

    function getStatusText(totalSupply) {
      if (totalSupply >= 50) return 'Good Stock';
      if (totalSupply >= 10) return 'Low Stock';
      return 'Critical';
    }

function updateStats() {
  const hospitalCount = hospitals.length;
  const totalUnits = hospitals.reduce((sum, h) =>
    sum + h.supply_Apos + h.supply_Aneg +
          h.supply_Bpos + h.supply_Bneg +
          h.supply_ABpos + h.supply_ABneg +
          h.supply_Opos + h.supply_Oneg, 0);
  const avgSupply = Math.round(totalUnits / hospitalCount);
  animateCounter('hospitalCount', hospitalCount);
  animateCounter('totalUnits', totalUnits);
  animateCounter('avgSupply', avgSupply);
}

    function animateCounter(elementId, target) {
      const element = document.getElementById(elementId);
      let current = 0;
      const increment = target / 50;
      const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
          element.textContent = target;
          clearInterval(timer);
        } else {
          element.textContent = Math.ceil(current);
        }
      }, 30);
    }

    function setupEventListeners() {
      document.querySelector('.back-btn').addEventListener('click', goBack);
      document.getElementById('refreshBtn').addEventListener('click', refreshData);
      document.getElementById('mapViewBtn').addEventListener('click', () => toggleView('map'));
      document.getElementById('listViewBtn').addEventListener('click', () => toggleView('list'));
      document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
          setActiveFilter(this);
          filterHospitals(this.dataset.type);
        });
      });
      document.getElementById('searchInput').addEventListener('input', handleSearch);
    }

    function goBack() {
      if (history.length > 1) {
        history.back();
      } else {
        window.location.href = '/';
      }
    }

    function refreshData() {
      const btn = document.getElementById('refreshBtn');
      const icon = btn.querySelector('i');
      icon.classList.add('fa-spin');
      btn.disabled = true;
      setTimeout(() => {
        icon.classList.remove('fa-spin');
        btn.disabled = false;
        showNotification('Data refreshed successfully!');
        updateStats();
      }, 2000);
    }

    function toggleView(view) {
      const mapContainer = document.getElementById('map').parentElement;
      const listView = document.getElementById('listView');
      const mapViewBtn = document.getElementById('mapViewBtn');
      const listViewBtn = document.getElementById('listViewBtn');

      if (view === 'map') {
        mapContainer.classList.remove('hidden');
        listView.classList.add('hidden');
        mapViewBtn.classList.add('active', 'bg-[#b91c1c]', 'text-white');
        listViewBtn.classList.remove('active', 'bg-[#b91c1c]', 'text-white');
      } else {
        mapContainer.classList.add('hidden');
        listView.classList.remove('hidden');
        listViewBtn.classList.add('active', 'bg-[#b91c1c]', 'text-white');
        mapViewBtn.classList.remove('active', 'bg-[#b91c1c]', 'text-white');
        populateListView();
      }
    }

    function populateListView() {
      const listContainer = document.getElementById('hospitalList');
      listContainer.innerHTML = '';
      hospitals.forEach(h => {
        const totalSupply = h.supply_a + h.supply_b + h.supply_o + h.supply_ab;
        const statusClass = getStatusClass(totalSupply);
        const statusText = getStatusText(totalSupply);
        const card = document.createElement('div');
        card.className = 'blood-type-card rounded-xl p-6 shadow-lg';
        card.innerHTML = `
          <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 bg-[#b91c1c] rounded-full flex items-center justify-center">
              <i class="fas fa-hospital text-white"></i>
            </div>
            <div>
              <h3 class="font-bold text-gray-800">${h.hospital_name}</h3>
              <span class="px-2 py-1 rounded-full text-xs font-medium ${statusClass}">${statusText}</span>
            </div>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div class="text-center p-2 bg-red-50 rounded-lg">
              <div class="text-xl font-bold text-red-600">${h.supply_b}</div>
              <div class="text-sm text-gray-600">Type B</div>
            </div>
            <div class="text-center p-2 bg-red-50 rounded-lg">
              <div class="text-xl font-bold text-red-700">${h.supply_o}</div>
              <div class="text-sm text-gray-600">Type O</div>
            </div>
            <div class="text-center p-2 bg-red-50 rounded-lg">
              <div class="text-xl font-bold text-red-800">${h.supply_ab}</div>
              <div class="text-sm text-gray-600">Type AB</div>
            </div>
          </div>
          <div class="flex gap-2 mt-4">
            <button class="flex-1 px-3 py-2 bg-[#b91c1c] text-white rounded-lg hover:bg-[#991b1b] transition-colors text-sm" onclick="showOnMap(${h.latitude}, ${h.longitude})">
              <i class="fas fa-map-marker-alt mr-1"></i>Show on Map
            </button>
          </div>
        `;
        listContainer.appendChild(card);
      });
    }

    function setActiveFilter(activeBtn) {
      document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active', 'bg-[#b91c1c]', 'text-white');
        btn.classList.add('bg-gray-200', 'text-gray-700');
      });
      activeBtn.classList.add('active', 'bg-[#b91c1c]', 'text-white');
      activeBtn.classList.remove('bg-gray-200', 'text-gray-700');
    }

    function filterHospitals(filterType) {
      markers.forEach(({ marker, hospital, totalSupply }) => {
        let show = true;
        switch (filterType) {
          case 'low':
            show = totalSupply >= 10 && totalSupply < 50;
            break;
          case 'critical':
            show = totalSupply < 10;
            break;
          case 'all':
          default:
            show = true;
        }
        if (show) {
          marker.addTo(map);
        } else {
          map.removeLayer(marker);
        }
      });
      showNotification(`Filter applied: ${filterType}`);
    }

    function handleSearch() {
      const searchTerm = document.getElementById('searchInput').value.toLowerCase();
      markers.forEach(({ marker, hospital }) => {
        if (hospital.hospital_name.toLowerCase().includes(searchTerm)) {
          marker.addTo(map);
        } else {
          map.removeLayer(marker);
        }
      });
    }

    function showOnMap(lat, lng) {
      toggleView('map');
      map.setView([lat, lng], 15);
      // Open the popup for the specific hospital
      markers.forEach(({ marker, hospital }) => {
        if (hospital.latitude === lat && hospital.longitude === lng) {
          marker.openPopup();
        }
      });
    }

    function showNotification(message) {
      const notification = document.getElementById('notification');
      const notificationText = document.getElementById('notificationText');
      notificationText.textContent = message;
      notification.classList.add('show');
      setTimeout(() => {
        notification.classList.remove('show');
      }, 3000);
    }

        // Export functionality
        function exportData() {
            const data = hospitals.map(h => ({
                Hospital: h.hospital_name,
                'Type A': h.supply_a,
                'Type B': h.supply_b,
                'Type O': h.supply_o,
                'Type AB': h.supply_ab,
                'Total': h.supply_a + h.supply_b + h.supply_o + h.supply_ab
            }));
            
            const csv = convertToCSV(data);
            downloadCSV(csv, 'hospital_blood_inventory.csv');
            showNotification('Data exported successfully!');
        }

        function convertToCSV(data) {
            const header = Object.keys(data[0]).join(',');
            const rows = data.map(row => Object.values(row).join(','));
            return [header, ...rows].join('\n');
        }

        function downloadCSV(csv, filename) {
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = filename;
            link.click();
            window.URL.revokeObjectURL(url);
        }

        // Print functionality
        function printReport() {
            const printWindow = window.open('', '_blank');
            const hospitalData = hospitals.map(h => `
                <tr>
                    <td>${h.hospital_name}</td>
                    <td>${h.supply_a}</td>
                    <td>${h.supply_b}</td>
                    <td>${h.supply_o}</td>
                    <td>${h.supply_ab}</td>
                    <td>${h.supply_a + h.supply_b + h.supply_o + h.supply_ab}</td>
                </tr>
            `).join('');

            printWindow.document.write(`
                <html>
                    <head>
                        <title>Hospital Blood Inventory Report</title>
                        <style>
                            body { font-family: Arial, sans-serif; margin: 20px; }
                            .header { text-align: center; margin-bottom: 30px; }
                            .logo { color: #b91c1c; font-size: 24px; font-weight: bold; }
                            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                            th { background-color: #b91c1c; color: white; }
                            .footer { margin-top: 30px; text-align: center; color: #666; }
                        </style>
                    </head>
                    <body>
                        <div class="header">
                            <div class="logo">🩸 PulsePoint</div>
                            <h1>Hospital Blood Inventory Report</h1>
                            <p>Generated on: ${new Date().toLocaleDateString()}</p>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Hospital Name</th>
                                    <th>Type A</th>
                                    <th>Type B</th>
                                    <th>Type O</th>
                                    <th>Type AB</th>
                                    <th>Total Units</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${hospitalData}
                            </tbody>
                        </table>
                        <div class="footer">
                            <p>PulsePoint Blood Inventory Management System</p>
                        </div>
                    </body>
                </html>
            `);
            
            printWindow.document.close();
            printWindow.print();
            showNotification('Report prepared for printing!');
        }

        // Add click events for export and print buttons
        document.addEventListener('DOMContentLoaded', function() {
            // Add export functionality to export button
            document.querySelector('button[class*="bg-blue-500"]').addEventListener('click', exportData);
            
            // Add print functionality to print button
            document.querySelector('button[class*="bg-green-500"]').addEventListener('click', printReport);
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                // Clear search and filters
                document.getElementById('searchInput').value = '';
                document.querySelector('.filter-btn[data-type="all"]').click();
            }
            
            if (e.ctrlKey && e.key === 'f') {
                e.preventDefault();
                document.getElementById('searchInput').focus();
            }
            
            if (e.ctrlKey && e.key === 'r') {
                e.preventDefault();
                refreshData();
            }
        });

        // Auto-refresh every 5 minutes
        setInterval(refreshData, 300000);

        // Responsive map resize
        window.addEventListener('resize', function() {
            if (map) {
                map.invalidateSize();
            }
        });
    </script>
</body>
</html>