<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find a Donation Center | B.A.S.I.C</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

        * { box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom, #fecaca, #fee2e2, #fef2f2);
            min-height: 100vh;
            margin: 0;
            cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="%23b91c1c" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>') 12 12, auto;
        }

        /* ── Shared ─────────────────────────────────────────────────── */
        .pulse-glow { animation: pulse-glow 2s infinite; }
        @keyframes pulse-glow {
            0%   { box-shadow: 0 0 5px rgba(185,28,28,0.3); }
            50%  { box-shadow: 0 0 20px rgba(185,28,28,0.6), 0 0 30px rgba(185,28,28,0.4); }
            100% { box-shadow: 0 0 5px rgba(185,28,28,0.3); }
        }

        .slide-up { animation: slideUp 0.6s ease-out forwards; opacity: 0; transform: translateY(30px); }
        @keyframes slideUp { to { opacity: 1; transform: translateY(0); } }

        .bg-gradient-radial { background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 70%); }

        .nav-item { position: relative; overflow: hidden; }
        .nav-item::before {
            content: ''; position: absolute; top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.5s;
        }
        .nav-item:hover::before { left: 100%; }

        .glass-strong {
            background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.85) 100%);
            backdrop-filter: saturate(180%) blur(16px);
            border: 1px solid rgba(255,255,255,0.6);
        }

        /* ── Map ─────────────────────────────────────────────────────── */
        #map { height: 560px; border-radius: 16px; }

        .leaflet-popup-content-wrapper {
            border-radius: 16px; padding: 0; overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            border: 2px solid #b91c1c;
        }
        .leaflet-popup-content { margin: 0 !important; padding: 0; }

        /* ── Cards ───────────────────────────────────────────────────── */
        .section-card {
            background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
            border-left: 5px solid #b91c1c;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(185,28,28,0.08);
        }

        .hospital-card {
            background: linear-gradient(135deg, #ffffff 0%, #fff7f7 100%);
            border-left: 4px solid #b91c1c;
            border-radius: 14px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .hospital-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(185,28,28,0.15);
        }

        /* Stat mini cards */
        .stat-mini {
            background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
            border-left: 4px solid #b91c1c;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(185,28,28,0.08);
            transition: all 0.3s ease;
        }
        .stat-mini:hover { transform: translateY(-3px); }

        /* Search */
        .search-container { position: relative; }
        .search-results {
            position: absolute; top: 100%; left: 0; right: 0;
            background: white; border: 1px solid #fecaca;
            border-top: none; border-radius: 0 0 12px 12px;
            max-height: 200px; overflow-y: auto;
            z-index: 1000; box-shadow: 0 10px 20px rgba(185,28,28,0.1);
        }
        .search-result-item {
            padding: 10px 14px; cursor: pointer;
            border-bottom: 1px solid #fff1f2; font-size: 13px;
            transition: background 0.15s;
        }
        .search-result-item:hover { background: #fff1f2; }
        .search-result-item:last-child { border-bottom: none; }

        /* Filter buttons */
        .filter-btn {
            transition: all 0.2s ease;
            font-size: 13px;
        }
        .filter-btn.active {
            background: #b91c1c !important;
            color: white !important;
            box-shadow: 0 4px 12px rgba(185,28,28,0.3);
        }

        /* Spinner */
        .spinner {
            border: 4px solid #fee2e2;
            border-top: 4px solid #b91c1c;
            border-radius: 50%;
            width: 40px; height: 40px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        .loading-overlay {
            position: absolute; inset: 0;
            background: rgba(255,255,255,0.92);
            display: flex; align-items: center; justify-content: center;
            border-radius: 16px; z-index: 1000;
        }

        /* Toast */
        .notification {
            position: fixed; bottom: 24px; right: 24px;
            z-index: 2000;
            transform: translateY(80px); opacity: 0;
            transition: all 0.3s ease;
        }
        .notification.show { transform: translateY(0); opacity: 1; }

        /* Btn helpers */
        .btn-red {
            background: #b91c1c; color: white; font-weight: 600;
            border-radius: 12px; transition: all 0.2s ease;
            display: inline-flex; align-items: center; gap: 6px;
            border: none; cursor: pointer;
            position: relative; overflow: hidden;
        }
        .btn-red::before {
            content: ''; position: absolute; top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.4s;
        }
        .btn-red:hover::before { left: 100%; }
        .btn-red:hover { background: #991b1b; transform: translateY(-1px); box-shadow: 0 6px 16px rgba(185,28,28,0.3); }
    </style>
</head>
<body>

    <!-- Background orbs -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-20 h-20 bg-white opacity-10 rounded-full pulse-glow"></div>
        <div class="absolute bottom-40 right-20 w-16 h-16 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay:0.5s"></div>
        <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay:1s"></div>
        <div class="absolute bg-gradient-radial w-full h-full"></div>
    </div>

    <!-- ══ HEADER ════════════════════════════════════════════════════ -->
    <header class="bg-white shadow-md sticky top-0 z-50 w-full">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">

            <!-- Left: back + logo -->
            <div class="flex items-center gap-4">
                <button onclick="goBack()"
                    class="flex items-center gap-2 px-4 py-2 text-[#b91c1c] hover:bg-red-50 rounded-full transition-all font-semibold text-sm">
                    <i class="fas fa-arrow-left"></i>
                    <span class="hidden sm:inline">Back</span>
                </button>

                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 bg-[#b91c1c] flex items-center justify-center rounded-full pulse-glow">
                        <img src="{{ asset('gallery/character.png') }}" alt="B.A.S.I.C Logo" class="h-7 w-7 object-contain">
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-[#b91c1c] leading-none">B.A.S.I.C</h1>
                        <p class="text-xs text-gray-500">Donation Centers</p>
                    </div>
                </div>
            </div>

            <!-- Right: nav + location btn -->
            <div class="flex items-center gap-3">
                <a href="{{ url('/') }}"
                   class="nav-item hidden md:flex items-center gap-2 px-4 py-2 text-gray-700 hover:text-[#b91c1c] font-medium rounded-full text-sm hover:bg-red-50 transition-all">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="/login"
                   class="nav-item hidden md:flex items-center gap-2 px-4 py-2 text-gray-700 hover:text-[#b91c1c] font-medium rounded-full text-sm hover:bg-red-50 transition-all">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <button id="locationBtn"
                    class="btn-red px-4 py-2 text-sm">
                    <i class="fas fa-location-arrow"></i>
                    <span class="hidden sm:inline">My Location</span>
                </button>
            </div>
        </div>
    </header>

    <!-- ══ MAIN ══════════════════════════════════════════════════════ -->
    <div class="container mx-auto px-6 py-10 relative z-10">

        <!-- Page title -->
        <div class="text-center mb-10 slide-up">
            <p style="font-size:12px;letter-spacing:3px;text-transform:uppercase;color:#b91c1c;font-weight:600;margin-bottom:8px;">Rizal Province</p>
            <h2 class="text-4xl font-extrabold text-[#b91c1c] mb-3">
                <i class="fas fa-map-marker-alt mr-2"></i>Find Donation Centers
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-sm leading-relaxed">
                Locate nearby hospitals and donation centers in Rizal Province. Find contact information, hours, and get directions.
            </p>
        </div>

        <!-- Stat mini-cards -->
        <div class="grid grid-cols-3 gap-4 max-w-lg mx-auto mb-8 slide-up">
            <div class="stat-mini p-4 text-center">
                <div class="text-2xl font-extrabold text-[#b91c1c]">5</div>
                <div class="text-xs text-gray-500 mt-1">Donation Centers</div>
            </div>
            <div class="stat-mini p-4 text-center">
                <div class="text-2xl font-extrabold text-green-600">24/7</div>
                <div class="text-xs text-gray-500 mt-1">Always Open</div>
            </div>
            <div class="stat-mini p-4 text-center">
                <div class="text-2xl font-extrabold text-blue-600">100%</div>
                <div class="text-xs text-gray-500 mt-1">Coverage</div>
            </div>
        </div>

        <!-- Search & Filter bar -->
        <div class="section-card p-5 mb-8 slide-up">
            <div class="flex flex-col lg:flex-row gap-4 items-center">
                <!-- Search -->
                <div class="search-container flex-1 w-full">
                    <div class="relative">
                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                        <input type="text" id="searchInput"
                               placeholder="Search hospitals or locations..."
                               class="w-full pl-10 pr-4 py-3 border border-red-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-300 transition bg-white">
                        <div id="searchResults" class="search-results hidden"></div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="flex gap-2 flex-wrap">
                    <button class="filter-btn active px-4 py-2 bg-white border border-red-200 text-gray-700 rounded-xl font-semibold" data-filter="all">
                        <i class="fas fa-th mr-1"></i> All
                    </button>
                    <button class="filter-btn px-4 py-2 bg-white border border-red-200 text-gray-700 rounded-xl font-semibold" data-filter="nearest">
                        <i class="fas fa-map-marker-alt mr-1"></i> Nearest
                    </button>
                    <button class="filter-btn px-4 py-2 bg-white border border-red-200 text-gray-700 rounded-xl font-semibold" data-filter="24h">
                        <i class="fas fa-clock mr-1"></i> 24 Hours
                    </button>
                </div>
            </div>
        </div>

        <!-- Map + List -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">

            <!-- Map -->
            <div class="lg:col-span-2 slide-up">
                <div class="section-card p-4">
                    <h3 class="text-base font-bold text-[#b91c1c] mb-3 flex items-center gap-2">
                        <i class="fas fa-map-marked-alt"></i> Interactive Map
                    </h3>
                    <div class="relative">
                        <div id="loadingMap" class="loading-overlay">
                            <div class="text-center">
                                <div class="spinner mb-3"></div>
                                <p class="text-[#b91c1c] font-medium text-sm">Loading map...</p>
                            </div>
                        </div>
                        <div id="map" class="w-full"></div>
                    </div>
                </div>
            </div>

            <!-- Hospital list -->
            <div class="lg:col-span-1 slide-up" style="animation-delay:0.1s">
                <div class="section-card p-5 h-full">
                    <h3 class="text-base font-bold text-[#b91c1c] mb-4 flex items-center gap-2">
                        <i class="fas fa-hospital-alt"></i> Donation Centers
                    </h3>
                    <div class="space-y-3" id="hospitalList"></div>
                </div>
            </div>
        </div>

        <!-- Emergency section -->
        <div class="section-card p-8 text-center slide-up" style="background:linear-gradient(135deg,#fff1f2,#ffe4e6);border-left:5px solid #dc2626;">
            <div class="w-14 h-14 bg-[#b91c1c] rounded-full flex items-center justify-center mx-auto mb-4 pulse-glow">
                <i class="fas fa-phone text-white text-xl"></i>
            </div>
            <h3 class="text-2xl font-extrabold text-[#b91c1c] mb-3">Need Urgent Blood?</h3>
            <p class="text-gray-600 mb-6 max-w-xl mx-auto text-sm leading-relaxed">
                In case of medical emergencies requiring immediate blood transfusion, contact the emergency hotline or visit the nearest hospital directly.
            </p>
            <div class="flex justify-center gap-4 flex-wrap">
                <a href="tel:911"
                   class="btn-red px-6 py-3 text-sm rounded-full">
                    <i class="fas fa-ambulance"></i> Emergency: 911
                </a>
                <a href="tel:143"
                   style="display:inline-flex;align-items:center;gap:8px;padding:12px 24px;background:#16a34a;color:white;font-weight:600;font-size:14px;border-radius:999px;text-decoration:none;transition:all 0.2s ease;"
                   onmouseover="this.style.background='#15803d';this.style.transform='translateY(-1px)';"
                   onmouseout="this.style.background='#16a34a';this.style.transform='translateY(0)';">
                    <i class="fas fa-phone"></i> DOH Hotline: 143
                </a>
            </div>
        </div>

    </div>

    <!-- ══ FOOTER ════════════════════════════════════════════════════ -->
    <footer class="glass-strong border-t border-gray-200/50 mt-10 relative z-10">
        <div class="container mx-auto px-6 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-[#b91c1c] rounded-full flex items-center justify-center">
                        <img src="{{ asset('gallery/character.png') }}" alt="B.A.S.I.C" class="h-6 w-6 object-contain">
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">B.A.S.I.C</p>
                        <p class="text-xs text-gray-500">Blood Management System</p>
                    </div>
                </div>
                <div class="text-sm text-gray-600">
                    This website is for <span class="text-[#b91c1c] font-semibold">thesis purposes only.</span>
                </div>
                <div class="flex items-center gap-4 text-sm">
                    <a href="{{ url('/') }}" class="text-gray-600 hover:text-[#b91c1c] transition-colors flex items-center gap-1"><i class="fas fa-home"></i> Home</a>
                    <a href="/login" class="text-gray-600 hover:text-[#b91c1c] transition-colors flex items-center gap-1"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="{{ route('contact') }}" class="text-gray-600 hover:text-[#b91c1c] transition-colors flex items-center gap-1"><i class="fas fa-envelope"></i> Contact</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Toast notification -->
    <div id="notification" class="notification bg-[#b91c1c] text-white px-6 py-3 rounded-2xl shadow-xl flex items-center gap-3">
        <i class="fas fa-check-circle text-lg"></i>
        <span id="notificationText">Done!</span>
    </div>

    @include('partials.chat')

<script>
    // ── Hospital data (unchanged) ────────────────────────────────────
    const hospitals = [
        { hospital_name: 'Angono Hospital',     latitude: 14.5266, longitude: 121.1534, address: 'G5G2+MV6, Jade St, Angono, 1930 Rizal',                                hours: 'Open 24 hours', phone: '0950 201 0567' },
        { hospital_name: 'Binangonan Hospital', latitude: 14.4650, longitude: 121.1920, address: 'F5QP+JHV, National Rd, Binangonan, Rizal',                              hours: 'Open 24 hours', phone: '(02) 8256 3000' },
        { hospital_name: 'Jala-Jala Hospital',  latitude: 14.3516, longitude: 121.3227, address: '474 National Road, Second District (POB.), 1990 Jala-Jala, Rizal',       hours: 'Open 24 hours', phone: '(02) 8401 4526' },
        { hospital_name: 'Antipolo Hospital',   latitude: 14.7328, longitude: 121.1485, address: 'Becco Street, Rodriguez, 1860 Rizal',                                   hours: 'Open 24 hours', phone: '0920 432 7079'  },
        { hospital_name: 'Morong Hospital',     latitude: 14.5131, longitude: 121.2390, address: 'T. Claudio, Morong, 1960 Rizal',                                        hours: 'Open 24 hours', phone: '(02) 8653 1051' }
    ];

    let map;
    let markers = [];
    let userLocation = null;

    document.addEventListener('DOMContentLoaded', function () {
        initializeMap();
        populateHospitalList();
        setupEventListeners();

        // Slide-up animations
        const obs = new IntersectionObserver((entries) => {
            entries.forEach((entry, i) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, i * 100);
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.slide-up').forEach(el => obs.observe(el));

        setTimeout(() => {
            document.getElementById('loadingMap').style.display = 'none';
        }, 2000);
    });

    // ── Map (unchanged logic) ─────────────────────────────────────────
    function initializeMap() {
        map = L.map('map').setView([14.5995, 121.1842], 11);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors | B.A.S.I.C Blood Donation System'
        }).addTo(map);

        hospitals.forEach((hospital, index) => {
            const icon = L.divIcon({
                className: '',
                html: `<div style="background:#b91c1c;width:44px;height:44px;border-radius:50%;border:4px solid white;box-shadow:0 4px 12px rgba(0,0,0,0.3);display:flex;align-items:center;justify-content:center;">
                           <i class="fas fa-hospital-alt" style="color:white;font-size:18px;"></i>
                       </div>`,
                iconSize: [44, 44], iconAnchor: [22, 22], popupAnchor: [0, -26]
            });

            const marker = L.marker([hospital.latitude, hospital.longitude], { icon })
                .addTo(map)
                .bindPopup(createPopupContent(hospital), { maxWidth: 320 });

            markers.push({ marker, hospital, index });
        });
    }

    function createPopupContent(hospital) {
        return `
            <div style="font-family:'Poppins',sans-serif;width:300px;padding:0;">
                <div style="background:linear-gradient(135deg,#b91c1c,#991b1b);padding:16px;border-radius:14px 14px 0 0;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:40px;height:40px;background:rgba(255,255,255,0.2);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas fa-hospital-alt" style="color:white;font-size:16px;"></i>
                        </div>
                        <div>
                            <p style="font-weight:700;font-size:14px;color:white;margin:0;">${hospital.hospital_name}</p>
                            <p style="font-size:11px;color:rgba(255,255,255,0.7);margin:2px 0 0;">${hospital.hours}</p>
                        </div>
                    </div>
                </div>
                <div style="padding:14px;">
                    <div style="display:flex;gap:8px;align-items:flex-start;margin-bottom:8px;font-size:12px;color:#374151;">
                        <i class="fas fa-map-marker-alt" style="color:#b91c1c;margin-top:2px;flex-shrink:0;"></i>
                        <span>${hospital.address}</span>
                    </div>
                    <div style="display:flex;gap:8px;align-items:center;margin-bottom:12px;font-size:12px;color:#374151;">
                        <i class="fas fa-phone" style="color:#b91c1c;flex-shrink:0;"></i>
                        <span>${hospital.phone}</span>
                    </div>
                    <div style="display:flex;gap:8px;">
                        <a href="tel:${hospital.phone}"
                           style="flex:1;padding:8px;background:#16a34a;color:white;font-size:12px;font-weight:600;border-radius:10px;text-align:center;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:5px;">
                            <i class="fas fa-phone"></i> Call
                        </a>
                        <a href="https://www.google.com/maps/search/?api=1&query=${hospital.latitude},${hospital.longitude}"
                           target="_blank"
                           style="flex:1;padding:8px;background:#2563eb;color:white;font-size:12px;font-weight:600;border-radius:10px;text-align:center;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:5px;">
                            <i class="fas fa-directions"></i> Directions
                        </a>
                    </div>
                </div>
            </div>`;
    }

    // ── Hospital list (unchanged logic) ──────────────────────────────
    function populateHospitalList() {
        const list = document.getElementById('hospitalList');
        list.innerHTML = '';
        hospitals.forEach((hospital, index) => {
            list.appendChild(createHospitalCard(hospital, index));
        });
    }

    function createHospitalCard(hospital, index) {
        const card = document.createElement('div');
        card.className = 'hospital-card p-4 shadow-sm';
        card.onclick = () => focusOnHospital(index);

        card.innerHTML = `
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <div style="width:38px;height:38px;background:linear-gradient(135deg,#b91c1c,#991b1b);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-hospital-alt" style="color:white;font-size:14px;"></i>
                </div>
                <div style="flex:1;min-width:0;">
                    <p style="font-weight:700;font-size:13px;color:#1f2937;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${hospital.hospital_name}</p>
                    <span style="font-size:11px;color:#16a34a;font-weight:600;"><i class="fas fa-clock" style="margin-right:3px;"></i>24/7</span>
                </div>
            </div>
            <div style="font-size:11px;color:#6b7280;margin-bottom:10px;display:flex;gap:6px;align-items:flex-start;">
                <i class="fas fa-map-marker-alt" style="color:#b91c1c;margin-top:1px;flex-shrink:0;"></i>
                <span>${hospital.address}</span>
            </div>
            <div style="display:flex;gap:6px;">
                <a href="tel:${hospital.phone}" onclick="event.stopPropagation()"
                   style="flex:1;padding:6px;background:#16a34a;color:white;font-size:11px;font-weight:600;border-radius:8px;text-align:center;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:4px;transition:background 0.2s;"
                   onmouseover="this.style.background='#15803d';" onmouseout="this.style.background='#16a34a';">
                    <i class="fas fa-phone"></i> Call
                </a>
                <button onclick="event.stopPropagation(); focusOnHospital(${index})"
                   style="flex:1;padding:6px;background:#b91c1c;color:white;font-size:11px;font-weight:600;border-radius:8px;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:4px;transition:background 0.2s;"
                   onmouseover="this.style.background='#991b1b';" onmouseout="this.style.background='#b91c1c';">
                    <i class="fas fa-eye"></i> View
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

    // ── Event listeners (unchanged logic) ────────────────────────────
    function setupEventListeners() {
        window.goBack = function () {
            if (history.length > 1) history.back();
            else window.location.href = '/';
        };

        // My Location
        document.getElementById('locationBtn').addEventListener('click', function () {
            if (navigator.geolocation) {
                const btn = this;
                const icon = btn.querySelector('i');
                icon.classList.add('fa-spin');
                btn.disabled = true;

                navigator.geolocation.getCurrentPosition(function (position) {
                    userLocation = [position.coords.latitude, position.coords.longitude];

                    L.marker(userLocation, {
                        icon: L.divIcon({
                            html: '<i class="fas fa-user" style="color:#2563eb;font-size:22px;"></i>',
                            className: '',
                            iconSize: [30, 30], iconAnchor: [15, 15]
                        })
                    }).addTo(map).bindPopup('Your Location');

                    map.setView(userLocation, 13);
                    showNotification('Location found successfully!');
                    icon.classList.remove('fa-spin');
                    btn.disabled = false;
                }, function () {
                    showNotification('Unable to get your location', 'error');
                    icon.classList.remove('fa-spin');
                    btn.disabled = false;
                });
            } else {
                showNotification('Geolocation is not supported', 'error');
            }
        });

        // Search
        const searchInput   = document.getElementById('searchInput');
        const searchResults = document.getElementById('searchResults');

        searchInput.addEventListener('input', function () {
            const q = this.value.toLowerCase();
            if (q.length > 0) {
                const filtered = hospitals.filter(h =>
                    h.hospital_name.toLowerCase().includes(q) || h.address.toLowerCase().includes(q)
                );
                displaySearchResults(filtered);
            } else {
                searchResults.classList.add('hidden');
            }
        });

        // Filter buttons
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                applyFilter(this.dataset.filter);
            });
        });

        // Hide search on outside click
        document.addEventListener('click', function (e) {
            if (!document.querySelector('.search-container').contains(e.target))
                searchResults.classList.add('hidden');
        });
    }

    function displaySearchResults(results) {
        const searchResults = document.getElementById('searchResults');
        if (results.length > 0) {
            searchResults.innerHTML = results.map(h => `
                <div class="search-result-item" onclick="selectSearchResult(${hospitals.indexOf(h)})">
                    <div style="font-weight:600;font-size:13px;">${h.hospital_name}</div>
                    <div style="font-size:11px;color:#9ca3af;">${h.address}</div>
                </div>`).join('');
        } else {
            searchResults.innerHTML = '<div class="search-result-item" style="color:#9ca3af;">No results found</div>';
        }
        searchResults.classList.remove('hidden');
    }

    function selectSearchResult(index) {
        focusOnHospital(index);
        document.getElementById('searchInput').value = hospitals[index].hospital_name;
        document.getElementById('searchResults').classList.add('hidden');
    }

    function applyFilter(filter) {
        switch (filter) {
            case 'all':     showNotification('Showing all donation centers'); break;
            case 'nearest':
                userLocation ? showNotification('Showing nearest centers') : showNotification('Please enable location first', 'error');
                break;
            case '24h': showNotification('All centers are open 24 hours'); break;
        }
    }

    function showNotification(message, type = 'success') {
        const notification = document.getElementById('notification');
        const text = document.getElementById('notificationText');
        notification.style.background = type === 'success' ? '#b91c1c' : '#dc2626';
        text.textContent = message;
        notification.classList.add('show');
        setTimeout(() => notification.classList.remove('show'), 3000);
    }

    // Resize map on window resize
    window.addEventListener('resize', () => { if (map) map.invalidateSize(); });
</script>
</body>
</html>