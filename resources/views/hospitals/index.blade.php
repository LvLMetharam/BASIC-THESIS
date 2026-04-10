@extends('layouts.app')

@section('title', 'Hospital Locations')

@push('styles')
<style>
    nav.bg-red-600 { display: none !important; }
</style>
@endpush

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(to bottom, #fecaca, #fee2e2, #fef2f2);
        min-height: 100vh;
        margin: 0;
        padding: 0;
        cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="%23b91c1c" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>') 12 12, auto;
    }

    .custom-cursor {
        cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="%23b91c1c" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>') 12 12, auto;
    }

    .pulse-glow {
        animation: pulse-glow 2s infinite;
    }

    @keyframes pulse-glow {
        0%   { box-shadow: 0 0 5px rgba(185, 28, 28, 0.3); }
        50%  { box-shadow: 0 0 20px rgba(185, 28, 28, 0.6), 0 0 30px rgba(185, 28, 28, 0.4); }
        100% { box-shadow: 0 0 5px rgba(185, 28, 28, 0.3); }
    }

    .slide-up {
        animation: slideUp 0.6s ease-out forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    @keyframes slideUp {
        to { opacity: 1; transform: translateY(0); }
    }

    .nav-item {
        position: relative;
        overflow: hidden;
    }

    .nav-item::before {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }

    .nav-item:hover::before { left: 100%; }

    .glass-strong {
        background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.85) 100%);
        backdrop-filter: saturate(180%) blur(16px);
        -webkit-backdrop-filter: saturate(180%) blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.6);
    }

    .bg-gradient-radial {
        background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 70%);
    }

    .logout-btn {
        position: relative;
        overflow: hidden;
    }

    .logout-btn::before {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }

    .logout-btn:hover::before { left: 100%; }

    .notif-box {
        width: 420px;
        max-width: 90vw;
    }

    /* Map */
    #map {
        height: 520px;
        border-radius: 1.25rem;
        z-index: 1;
    }

    .leaflet-popup-content-wrapper {
        border-radius: 1rem;
        padding: 0;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .leaflet-popup-content { margin: 0 !important; padding: 0; }

    /* Stat cards */
    .stat-card {
        background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
        border-left: 5px solid #b91c1c;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(185, 28, 28, 0.15);
    }

    /* Map card */
    .map-card {
        background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
        border-left: 5px solid #b91c1c;
    }

    /* Hospital list cards */
    .hospital-card {
        background: linear-gradient(135deg, #ffffff 0%, #fff7f7 100%);
        transition: all 0.3s ease;
        border: 1px solid #fecaca;
    }

    .hospital-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(185, 28, 28, 0.15);
        border-color: #b91c1c;
    }

    /* Filter/search bar */
    .control-bar {
        background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
        border-left: 5px solid #b91c1c;
    }

    /* Spinner */
    .spinner {
        border: 4px solid #fee2e2;
        border-top: 4px solid #b91c1c;
        border-radius: 50%;
        width: 44px; height: 44px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0%   { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Notification toast */
    .toast {
        position: fixed;
        bottom: 24px; right: 24px;
        z-index: 9999;
        transform: translateY(100px);
        opacity: 0;
        transition: all 0.3s ease;
    }

    .toast.show {
        transform: translateY(0);
        opacity: 1;
    }

    .nav-active {
        background: white;
        color: #b91c1c;
        box-shadow: 0 4px 14px rgba(0,0,0,0.1);
    }

    .filter-btn.active {
        background: #b91c1c;
        color: white;
    }

    #searchInput:focus {
        outline: none;
        ring: 2px solid #b91c1c;
    }
</style>

<div class="min-h-screen custom-cursor m-0 p-0">

    <!-- Background orbs -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-20 h-20 bg-white opacity-10 rounded-full pulse-glow"></div>
        <div class="absolute bottom-40 right-20 w-16 h-16 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay:0.5s"></div>
        <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay:1s"></div>
        <div class="absolute bg-gradient-radial w-full h-full"></div>
    </div>

    <!-- HEADER -->
    <header class="bg-white shadow-md sticky top-0 z-50 w-screen">
        <div class="w-full px-6 py-4 flex justify-between items-center max-w-none">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-[#b91c1c] flex items-center justify-center rounded-full pulse-glow">
                    <img src="{{ asset('gallery/character.png') }}" alt="B.A.S.I.C Logo" class="h-8 w-8 object-contain">
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-[#b91c1c]">B.A.S.I.C</h1>
                    <p class="text-sm text-gray-600">Healthcare Dashboard</p>
                </div>
            </div>

            <div class="flex items-center gap-4 relative">
                <div class="hidden md:block text-right">
                    <p class="text-sm text-gray-600">Welcome back,</p>
                    <p class="font-semibold text-gray-800">{{ Auth::user()->name ?? 'Healthcare Worker' }}</p>
                </div>

                     <div class="w-10 h-10 bg-[#fee2e2] rounded-full flex items-center justify-center border-2 border-[#b91c1c] shadow-md pulse-glow">
    <i class="fas fa-user-md text-[#b91c1c] text-lg"></i>
</div>

                @php $notifCount = ($expiredCount ?? 0) + ($expiringSoonCount ?? 0); @endphp

                <div class="relative">
                    <button id="healthNotifBtn" type="button"
                        class="relative w-11 h-11 rounded-full bg-white border-2 border-[#b91c1c] text-[#b91c1c] flex items-center justify-center shadow-md hover:bg-red-50 transition">
                        <i class="fas fa-bell text-lg"></i>
                        @if($notifCount > 0)
                            <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold min-w-[18px] h-[18px] px-1 rounded-full flex items-center justify-center leading-none">
                                {{ $notifCount }}
                            </span>
                        @endif
                    </button>

                    <div id="healthNotifBox"
                        class="notif-box hidden absolute right-0 top-full mt-3 bg-white rounded-2xl shadow-2xl border border-red-100 z-50 overflow-hidden">
                        <div class="px-4 py-4 bg-gradient-to-r from-[#b91c1c] to-[#991b1b] text-white">
                            <h3 class="font-bold text-lg">Blood Inventory Alerts</h3>
                            <p class="text-sm text-red-100">Expired and expiring blood notifications</p>
                        </div>
                        <div class="max-h-[420px] overflow-y-auto">
                            @if(($expiredCount ?? 0) > 0)
                                <div class="p-4 border-b">
                                    <h4 class="font-semibold text-red-700 mb-3">⚠ Expired Blood</h4>
                                    @foreach($expiredBatches as $batch)
                                        <div class="p-3 mb-3 rounded-xl bg-red-50 border border-red-100">
                                            <p class="font-semibold text-red-700">{{ $batch->hospital_name ?? 'Hospital' }}</p>
                                            <p class="text-sm text-gray-700">{{ $batch->blood_type }} • {{ $batch->quantity }} unit(s)</p>
                                            <p class="text-xs text-gray-500">Expired on {{ \Carbon\Carbon::parse($batch->expiry_date)->format('M d, Y') }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @if(($expiringSoonCount ?? 0) > 0)
                                <div class="p-4">
                                    <h4 class="font-semibold text-yellow-700 mb-3">⏳ Expiring Soon</h4>
                                    @foreach($expiringSoonBatches as $batch)
                                        <div class="p-3 mb-3 rounded-xl bg-yellow-50 border border-yellow-100">
                                            <p class="font-semibold text-yellow-700">{{ $batch->hospital_name ?? 'Hospital' }}</p>
                                            <p class="text-sm text-gray-700">{{ $batch->blood_type }} • {{ $batch->quantity }} unit(s)</p>
                                            <p class="text-xs text-gray-500">Expires on {{ \Carbon\Carbon::parse($batch->expiry_date)->format('M d, Y') }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @if($notifCount === 0)
                                <div class="p-4 text-sm text-gray-500">No blood inventory alerts right now.</div>
                            @endif
                        </div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                        class="logout-btn flex items-center gap-2 px-4 py-2 bg-[#b91c1c] text-white rounded-full hover:bg-[#991b1b] transition-all duration-300 hover:shadow-lg"
                        onclick="return confirm('Are you sure you want to logout?')">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="hidden sm:inline">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- NAV -->
    <nav class="bg-[#b91c1c] shadow-2xl relative z-10 w-screen">
        <div class="w-full px-6 max-w-none">
            <div class="flex justify-center space-x-8 py-6">
                <a href="{{ route('healthcare.dashboard') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-home text-lg"></i> Dashboard
                </a>
                <a href="{{ route('inventory') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-vials text-lg"></i> Blood Bank Inventory
                </a>
                <a href="{{ route('healthcare.analytics') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-vials text-lg"></i>
                    Analytics
                </a>
                <a href="{{ route('healthcare.schedules') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-calendar-days text-lg"></i> View Schedules
                </a>
                <a href="{{ route('donors.index') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-users text-lg"></i> Donor List
                </a>
                <a href="{{ route('hospitals.index') }}"
                   class="nav-item nav-active px-6 py-3 font-semibold rounded-full transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-hospital text-lg"></i> Hospitals
                </a>
                <a href="{{ route('account.settings') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-cog text-lg"></i> Account Settings
                </a>
                <a href="{{ route('healthcare.inbox') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-inbox text-lg"></i> Inbox
                    @if(($inboxCount ?? 0) > 0)
                        <span class="ml-2 bg-white text-[#b91c1c] text-xs font-bold px-2 py-0.5 rounded-full shadow-md">{{ $inboxCount }}</span>
                    @endif
                </a>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="max-w-7xl mx-auto px-6 py-10 relative z-10">

        <!-- Page Title -->
        <div class="text-center mb-10 slide-up">
            <h2 class="text-4xl font-bold text-[#b91c1c] mb-2">
                <i class="fas fa-hospital-alt mr-2"></i>Hospital Locations
            </h2>
            <p class="text-gray-600">Locate hospitals with available blood</p>
        </div>



        <!-- Search & Filter Bar -->
        <div class="control-bar rounded-2xl shadow-lg p-5 mb-6 slide-up">
            <div class="flex gap-3 items-center">
                <div class="relative flex-1">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input id="searchInput" type="text" placeholder="Search hospital by name..."
                        class="w-full pl-10 pr-4 py-3 border border-red-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-300 transition">
                </div>
                <button id="searchBtn"
                    class="px-5 py-3 bg-[#b91c1c] text-white font-semibold rounded-xl hover:bg-[#991b1b] transition-all duration-300 flex items-center gap-2 shadow-md">
                    <i class="fas fa-search"></i>
                    <span class="hidden sm:inline">Search</span>
                </button>
                <button id="refreshBtn"
                    class="px-4 py-3 rounded-xl border border-red-200 bg-white text-[#b91c1c] hover:bg-red-50 transition-all duration-200 flex items-center gap-2 font-semibold text-sm">
                    <i class="fas fa-sync-alt"></i>
                    <span class="hidden sm:inline">Refresh</span>
                </button>
            </div>
        </div>

        <!-- Map Card -->
        <div class="map-card rounded-2xl shadow-lg p-5 mb-8 slide-up">
            <h3 class="text-lg font-bold text-[#b91c1c] mb-4 flex items-center gap-2">
                <i class="fas fa-map-marked-alt"></i> Interactive Map
            </h3>

            <div id="map" class="w-full"></div>
        </div>

        <!-- Hospital Cards Grid -->
        <div class="slide-up">
            <h3 class="text-2xl font-bold text-[#b91c1c] mb-6 flex items-center gap-2">
                <i class="fas fa-list-ul"></i> All Hospitals
            </h3>
            <div id="hospitalGrid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6"></div>
            <div id="noResults" class="hidden text-center py-10 text-gray-400">
                <i class="fas fa-hospital-slash text-4xl mb-3 block text-red-200"></i>
                No hospitals match your search.
            </div>
        </div>

    </div>
</div>

<!-- Footer -->
<footer class="glass-strong border-t border-gray-200/50 mt-10 relative z-10">
    <div class="container mx-auto px-6 py-8">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-[#b91c1c] rounded-full flex items-center justify-center">
                    <img src="{{ asset('gallery/character.png') }}" alt="B.A.S.I.C" class="h-6 w-6 object-contain">
                </div>
                <div>
                    <p class="font-semibold text-gray-900">B.A.S.I.C</p>
                    <p class="text-xs text-gray-600">Blood Management System</p>
                </div>
            </div>
            <div class="text-sm text-gray-600">
                This website is for <span class="text-[#b91c1c] font-semibold">thesis purposes only.</span>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <a class="text-gray-600 hover:text-[#b91c1c] transition-colors"><i class="fas fa-shield-alt mr-1"></i>Privacy</a>
                <a class="text-gray-600 hover:text-[#b91c1c] transition-colors"><i class="fas fa-file-contract mr-1"></i>Terms</a>
                <a class="text-gray-600 hover:text-[#b91c1c] transition-colors"><i class="fas fa-headset mr-1"></i>Support</a>
            </div>
        </div>
    </div>
</footer>

<!-- Toast Notification -->
<div id="toast" class="toast bg-[#b91c1c] text-white px-6 py-3 rounded-2xl shadow-xl flex items-center gap-3">
    <i class="fas fa-check-circle text-lg"></i>
    <span id="toastText">Done!</span>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
// ─── Data ───────────────────────────────────────────────────────────────────
const hospitals = [
    {
        hospital_name: 'Angono Hospital',
        latitude: 14.5266, longitude: 121.1534,
        address: 'G5G2+MV6, Jade St, Angono, 1930 Rizal',
        hours: 'Open 24 hours', phone: '0950 201 0567'
    },
    {
        hospital_name: 'Binangonan Hospital',
        latitude: 14.4650, longitude: 121.1920,
        address: 'F5QP+JHV, National Rd, Binangonan, Rizal',
        hours: 'Open 24 hours', phone: '(02) 8256 3000'
    },
    {
        hospital_name: 'Jala-Jala Hospital',
        latitude: 14.3516, longitude: 121.3227,
        address: '474 National Road, Jala-Jala, 1990 Rizal',
        hours: 'Open 24 hours', phone: '(02) 8401 4526'
    },
    {
        hospital_name: 'Antipolo Hospital',
        latitude: 14.7328, longitude: 121.1485,
        address: 'Becco Street, Rodriguez, 1860 Rizal',
        hours: 'Open 24 hours', phone: '0920 432 7079'
    },
    {
        hospital_name: 'Morong Hospital',
        latitude: 14.5131, longitude: 121.2390,
        address: 'T. Claudio, Morong, 1960 Rizal',
        hours: 'Open 24 hours', phone: '(02) 8653 1051'
    }
];

// ─── Helpers ─────────────────────────────────────────────────────────────────
function animateCounter(id, target) {
    const el = document.getElementById(id);
    if (!el) return;
    let current = 0;
    const step = Math.ceil(target / 40);
    const timer = setInterval(() => {
        current = Math.min(current + step, target);
        el.textContent = current;
        if (current >= target) clearInterval(timer);
    }, 30);
}

function showToast(msg) {
    const t = document.getElementById('toast');
    document.getElementById('toastText').textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 3000);
}

// ─── Map ─────────────────────────────────────────────────────────────────────
let map;
let leafletMarkers = [];

function initMap() {
    const coords = hospitals.map(h => [h.latitude, h.longitude]);
    map = L.map('map').fitBounds(L.latLngBounds(coords), { padding: [40, 40] });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors | B.A.S.I.C'
    }).addTo(map);

    hospitals.forEach(h => {
        const icon = L.divIcon({
            className: '',
            html: `<div style="background:#b91c1c;width:48px;height:48px;border-radius:50%;border:4px solid white;box-shadow:0 4px 12px rgba(0,0,0,0.3);display:flex;align-items:center;justify-content:center;">
                       <i class="fas fa-hospital" style="color:white;font-size:20px;"></i>
                   </div>`,
            iconSize: [48, 48],
            iconAnchor: [24, 24],
            popupAnchor: [0, -28]
        });

        const popup = `
            <div style="font-family:'Poppins',sans-serif;width:280px;padding:0;">
                <div style="background:linear-gradient(135deg,#b91c1c,#991b1b);padding:16px;border-radius:16px 16px 0 0;">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:40px;height:40px;background:rgba(255,255,255,0.2);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas fa-hospital" style="color:white;font-size:16px;"></i>
                        </div>
                        <p style="font-weight:700;font-size:15px;color:white;margin:0;">${h.hospital_name}</p>
                    </div>
                </div>
                <div style="padding:14px;">
                    <div style="display:flex;gap:8px;align-items:flex-start;margin-bottom:8px;font-size:13px;color:#374151;">
                        <i class="fas fa-map-marker-alt" style="color:#b91c1c;margin-top:2px;flex-shrink:0;"></i>
                        <span>${h.address}</span>
                    </div>
                    <div style="display:flex;gap:8px;align-items:center;margin-bottom:8px;font-size:13px;color:#374151;">
                        <i class="fas fa-phone" style="color:#b91c1c;flex-shrink:0;"></i>
                        <span>${h.phone}</span>
                    </div>
                    <div style="display:flex;gap:8px;align-items:center;font-size:13px;color:#374151;">
                        <i class="fas fa-clock" style="color:#b91c1c;flex-shrink:0;"></i>
                        <span>${h.hours}</span>
                    </div>
                </div>
            </div>
        `;

        const marker = L.marker([h.latitude, h.longitude], { icon })
            .addTo(map)
            .bindPopup(popup, { maxWidth: 300 });

        leafletMarkers.push({ marker, hospital: h });
    });
}

// ─── Hospital Cards ───────────────────────────────────────────────────────────
function renderCards(list) {
    const grid = document.getElementById('hospitalGrid');
    const noResults = document.getElementById('noResults');
    grid.innerHTML = '';

    if (list.length === 0) {
        noResults.classList.remove('hidden');
        return;
    }

    noResults.classList.add('hidden');

    list.forEach(h => {
        const card = document.createElement('div');
        card.className = 'hospital-card rounded-2xl shadow-lg p-6';
        card.innerHTML = `
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                    <i class="fas fa-hospital text-[#b91c1c] text-xl"></i>
                </div>
                <p class="font-bold text-gray-800 text-base leading-tight">${h.hospital_name}</p>
            </div>
            <div class="space-y-2 mb-5">
                <div class="flex gap-2 items-start text-sm text-gray-600">
                    <i class="fas fa-map-marker-alt text-[#b91c1c] mt-0.5 shrink-0"></i>
                    <span>${h.address}</span>
                </div>
                <div class="flex gap-2 items-center text-sm text-gray-600">
                    <i class="fas fa-phone text-[#b91c1c] shrink-0"></i>
                    <span>${h.phone}</span>
                </div>
                <div class="flex gap-2 items-center text-sm text-gray-600">
                    <i class="fas fa-clock text-[#b91c1c] shrink-0"></i>
                    <span>${h.hours}</span>
                </div>
            </div>
            <button onclick="focusOnMap(${h.latitude}, ${h.longitude})"
                class="w-full px-4 py-2 bg-gradient-to-r from-[#b91c1c] to-[#991b1b] text-white rounded-xl font-semibold text-sm hover:shadow-lg transition-all duration-300 flex items-center justify-center gap-2">
                <i class="fas fa-map-marker-alt"></i> Show on Map
            </button>
        `;
        grid.appendChild(card);
    });
}

function focusOnMap(lat, lng) {
    map.setView([lat, lng], 14);
    leafletMarkers.forEach(({ marker, hospital }) => {
        if (hospital.latitude === lat && hospital.longitude === lng) {
            marker.openPopup();
        }
    });
    window.scrollTo({ top: document.getElementById('map').getBoundingClientRect().top + window.scrollY - 100, behavior: 'smooth' });
}

// ─── Search ───────────────────────────────────────────────────────────────────
let searchQuery = '';

function applyFilters() {
    const filtered = hospitals.filter(h =>
        h.hospital_name.toLowerCase().includes(searchQuery)
    );

    leafletMarkers.forEach(({ marker, hospital }) => {
        if (hospital.hospital_name.toLowerCase().includes(searchQuery)) {
            marker.addTo(map);
        } else {
            map.removeLayer(marker);
        }
    });

    renderCards(filtered);
}

// ─── Init ─────────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    // Animations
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
    });
    document.querySelectorAll('.slide-up').forEach(el => obs.observe(el));

    // Notification bell
    const btn = document.getElementById('healthNotifBtn');
    const box = document.getElementById('healthNotifBox');
    if (btn && box) {
        btn.addEventListener('click', e => { e.stopPropagation(); box.classList.toggle('hidden'); });
        document.addEventListener('click', e => { if (!box.contains(e.target) && !btn.contains(e.target)) box.classList.add('hidden'); });
    }

    // Map
    initMap();

    // Cards
    renderCards(hospitals);

    // Search
    const searchInput = document.getElementById('searchInput');
    const searchBtn   = document.getElementById('searchBtn');

    function doSearch() {
        searchQuery = searchInput.value.toLowerCase().trim();
        applyFilters();
    }

    searchBtn.addEventListener('click', doSearch);
    searchInput.addEventListener('keydown', e => { if (e.key === 'Enter') doSearch(); });
    searchInput.addEventListener('input', doSearch);

    // Refresh
    document.getElementById('refreshBtn').addEventListener('click', function () {
        const icon = this.querySelector('i');
        icon.classList.add('fa-spin');
        this.disabled = true;
        setTimeout(() => {
            icon.classList.remove('fa-spin');
            this.disabled = false;
            showToast('Data refreshed successfully!');
        }, 1500);
    });

    // Escape key clears search
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            searchInput.value = '';
            searchQuery = '';
            applyFilters();
        }
    });

    // Resize map on window resize
    window.addEventListener('resize', () => { if (map) map.invalidateSize(); });
});
</script>
@endsection