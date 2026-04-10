@extends('layouts.app')

@section('title', 'Blood Bank Inventory')

@push('styles')
<style>
    nav.bg-red-600 { display: none !important; }
</style>
@endpush

@section('content')

@php
    use Carbon\Carbon;
    use Illuminate\Support\Str;
    $grouped = $bloods->groupBy('hospital_name');
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(to bottom, #fecaca, #fee2e2, #fef2f2);
        min-height: 100vh;
        margin: 0; padding: 0;
        cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="%23b91c1c" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>') 12 12, auto;
    }

    .pulse-glow { animation: pulse-glow 2s infinite; }
    @keyframes pulse-glow {
        0%   { box-shadow: 0 0 5px rgba(185,28,28,0.3); }
        50%  { box-shadow: 0 0 20px rgba(185,28,28,0.6), 0 0 30px rgba(185,28,28,0.4); }
        100% { box-shadow: 0 0 5px rgba(185,28,28,0.3); }
    }
    .slide-up { animation: slideUp 0.6s ease-out forwards; opacity: 0; transform: translateY(30px); }
    @keyframes slideUp { to { opacity: 1; transform: translateY(0); } }

    .nav-item { position: relative; overflow: hidden; }
    .nav-item::before {
        content: ''; position: absolute; top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }
    .nav-item:hover::before { left: 100%; }

    .glass-strong {
        background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.85) 100%);
        backdrop-filter: saturate(180%) blur(16px);
        border: 1px solid rgba(255,255,255,0.6);
    }
    .bg-gradient-radial { background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 70%); }

    .logout-btn { position: relative; overflow: hidden; }
    .logout-btn::before {
        content: ''; position: absolute; top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }
    .logout-btn:hover::before { left: 100%; }

    .notif-box { width: 420px; max-width: 90vw; }
    .nav-active { background: white; color: #b91c1c; box-shadow: 0 4px 14px rgba(0,0,0,0.1); }

    /* ── Inventory-specific ───────────────────────────────────────── */

    /* Stat mini-cards */
    .stat-mini {
        background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
        border-left: 4px solid #b91c1c;
        transition: all 0.3s ease;
    }
    .stat-mini:hover { transform: translateY(-4px); box-shadow: 0 10px 20px rgba(185,28,28,0.12); }

    /* Section card wrapping each hospital */
    .hospital-section {
        background: linear-gradient(135deg, #ffffff 0%, #fff7f7 100%);
        border: 1px solid #fecaca;
        border-radius: 1.5rem;
        padding: 28px;
        margin-bottom: 32px;
        box-shadow: 0 8px 24px rgba(185,28,28,0.07);
    }

    /* Blood drop card */
    .blood-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #e5e7eb;
        transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        position: relative;
        overflow: hidden;
    }
    .blood-card::before {
        content: ''; position: absolute; top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(185,28,28,0.07), transparent);
        transition: left 0.5s;
    }
    .blood-card:hover::before { left: 100%; }
    .blood-card:hover { transform: translateY(-6px); box-shadow: 0 16px 32px rgba(185,28,28,0.15); border-color: #fca5a5; }

    .stats-badge {
        position: absolute; top: 10px; right: 10px;
        font-size: 11px; padding: 3px 8px;
        border-radius: 20px; font-weight: 700;
        text-transform: uppercase; z-index: 3;
    }

    /* Request form card */
    .form-card {
        background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
        border-left: 5px solid #b91c1c;
    }

    /* Inputs */
    .form-input {
        border: 1px solid #fca5a5;
        transition: all 0.2s ease;
        background: white;
    }
    .form-input:focus { outline: none; border-color: #b91c1c; box-shadow: 0 0 0 3px rgba(185,28,28,0.12); }

    /* Red button */
    .btn-red {
        background: #b91c1c;
        color: white; font-weight: 700;
        border-radius: 12px;
        transition: all 0.2s ease;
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
    .btn-red:disabled { opacity: 0.45; cursor: not-allowed; transform: none; box-shadow: none; }

    /* Stats panel */
    .stats-panel {
        background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
        border-left: 5px solid #b91c1c;
    }

    /* Scanner modal */
    .scanner-modal-box {
        background: white;
        border-radius: 20px;
        box-shadow: 0 30px 60px rgba(0,0,0,0.25);
        animation: modalIn 0.3s ease-out;
    }
    @keyframes modalIn {
        from { opacity: 0; transform: scale(0.94) translateY(16px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }
</style>

<div class="min-h-screen m-0 p-0">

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
                    <p class="text-sm text-gray-600">Blood Bank Inventory</p>
                </div>
            </div>

            <div class="flex items-center gap-4 relative">
                <div class="hidden md:block text-right">
                    <p class="text-sm text-gray-600">Welcome back,</p>
                    <p class="font-semibold text-gray-800">{{ Auth::user()->name ?? 'Healthcare Worker' }}</p>
                </div>

                @if(Auth::check() && Auth::user()->profile_picture)
                    <img src="{{ asset('storage/'.Auth::user()->profile_picture) }}?v={{ time() }}"
                         alt="Profile"
                         class="w-10 h-10 rounded-full object-cover border-2 border-[#b91c1c] shadow-md pulse-glow">
                @else
                    <div class="w-10 h-10 bg-[#fee2e2] rounded-full flex items-center justify-center border-2 border-[#b91c1c] shadow-md pulse-glow">
                        <i class="fas fa-user-md text-[#b91c1c] text-lg"></i>
                    </div>
                @endif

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
                                    @foreach($expiredBatches ?? [] as $batch)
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
                                    @foreach($expiringSoonBatches ?? [] as $batch)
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
                   class="nav-item nav-active px-6 py-3 font-semibold rounded-full transition-all duration-300 flex items-center gap-2">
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
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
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
                <i class="fas fa-vials mr-2"></i>Blood Bank Inventory
            </h2>
            <p class="text-gray-600">Monitor and manage blood supply levels in real-time.</p>
        </div>

        <!-- Stat mini-cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 slide-up">
            <div class="stat-mini rounded-2xl shadow-lg p-5 flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                    <i class="fas fa-tint text-[#b91c1c] text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Units</p>
                    <p class="text-3xl font-bold text-[#b91c1c]">{{ $bloods->sum('units_available') }}</p>
                </div>
            </div>
            <div class="stat-mini rounded-2xl shadow-lg p-5 flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center shrink-0">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Blood Types Tracked</p>
                    <p class="text-3xl font-bold text-green-600">{{ $bloods->count() }}</p>
                </div>
            </div>
            <div class="stat-mini rounded-2xl shadow-lg p-5 flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-orange-100 flex items-center justify-center shrink-0">
                    <i class="fas fa-exclamation-triangle text-orange-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Low Stock</p>
                    <p class="text-3xl font-bold text-orange-500">{{ $bloods->where('units_available', '<', 10)->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Alerts -->
        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-5 py-4 rounded-2xl shadow flex items-center gap-2 slide-up">
                <i class="fas fa-check-circle text-green-500"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 bg-red-100 border border-red-300 text-red-800 px-5 py-4 rounded-2xl shadow flex items-center gap-2 slide-up">
                <i class="fas fa-exclamation-circle text-red-500"></i> {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl shadow slide-up">
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <!-- Request Blood Form -->
        <div class="form-card rounded-2xl shadow-lg p-8 mb-8 slide-up">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-[#b91c1c] flex items-center gap-2">
                    <i class="fas fa-hand-holding-medical"></i> Request Blood
                </h3>
                <div class="flex gap-3">
                    <button onclick="openScanner()" class="btn-red px-5 py-2 text-sm flex items-center gap-2">
                        <i class="fas fa-qrcode"></i> Add Inventory
                    </button>
                    <button id="statsBtn" class="px-5 py-2 text-sm font-bold border-2 border-[#b91c1c] text-[#b91c1c] rounded-xl hover:bg-red-50 transition flex items-center gap-2">
                        <i class="fas fa-chart-bar"></i> Stats
                    </button>
                    <button id="refreshBtn" class="px-5 py-2 text-sm font-bold border-2 border-gray-300 text-gray-600 rounded-xl hover:bg-gray-50 transition flex items-center gap-2">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>

            <p class="text-sm text-gray-500 mb-5">Deducts from available batches using <strong>FEFO</strong> (First Expire, First Out), then <strong>FIFO</strong>.</p>

            <form action="{{ route('blood.inventory.request') }}" method="POST"
                  class="grid grid-cols-1 md:grid-cols-4 gap-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Hospital</label>
                    <select name="hospital_name" class="w-full form-input rounded-xl px-4 py-3 text-sm" required>
                        <option value="">Select hospital</option>
                        @foreach($grouped as $hospital => $hospitalBloods)
                            <option value="{{ $hospital }}">{{ $hospital }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Blood Type</label>
                    <select name="blood_type" class="w-full form-input rounded-xl px-4 py-3 text-sm" required>
                        <option value="">Select blood type</option>
                        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                            <option value="{{ $bt }}">{{ $bt }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Units Needed</label>
                    <input type="number" name="units_needed" min="1"
                        class="w-full form-input rounded-xl px-4 py-3 text-sm" placeholder="Enter units" required>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="btn-red w-full px-5 py-3 text-sm">
                        <i class="fas fa-paper-plane mr-1"></i> Request Blood
                    </button>
                </div>
            </form>
        </div>

        <!-- Stats Panel (toggleable) -->
        <div id="statsPanel" class="hidden stats-panel rounded-2xl shadow-lg p-8 mb-8 slide-up">
            <h3 class="text-xl font-bold text-[#b91c1c] mb-6 flex items-center gap-2">
                <i class="fas fa-chart-line"></i> Inventory Statistics
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center p-5 bg-green-50 rounded-2xl border border-green-100">
                    <i class="fas fa-check-circle text-4xl text-green-500 mb-2 block"></i>
                    <div class="text-3xl font-bold text-green-600">{{ $bloods->where('units_available', '>=', 11)->count() }}</div>
                    <div class="text-sm text-green-700 font-medium mt-1">Well Stocked (≥11 units)</div>
                </div>
                <div class="text-center p-5 bg-yellow-50 rounded-2xl border border-yellow-100">
                    <i class="fas fa-exclamation-triangle text-4xl text-yellow-500 mb-2 block"></i>
                    <div class="text-3xl font-bold text-yellow-600">{{ $bloods->whereBetween('units_available', [5, 10])->count() }}</div>
                    <div class="text-sm text-yellow-700 font-medium mt-1">Low Stock (5–10 units)</div>
                </div>
                <div class="text-center p-5 bg-red-50 rounded-2xl border border-red-100">
                    <i class="fas fa-times-circle text-4xl text-red-500 mb-2 block"></i>
                    <div class="text-3xl font-bold text-red-600">{{ $bloods->where('units_available', '<', 5)->count() }}</div>
                    <div class="text-sm text-red-700 font-medium mt-1">Critical (&lt;5 units)</div>
                </div>
            </div>
        </div>

        <!-- Inventory grouped by hospital -->
        @foreach($grouped as $hospital => $hospitalBloods)
            <div id="{{ Str::slug($hospital) }}" class="hospital-section slide-up scroll-mt-24">
                <h2 class="text-xl font-bold text-[#b91c1c] mb-6 flex items-center gap-2 pb-3 border-b border-red-100">
                    <i class="fas fa-hospital text-lg"></i> {{ $hospital }}
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($hospitalBloods as $blood)
                        @php
                            $stockLevel  = $blood->units_available;
                            $expiry      = $blood->expiry_date ? Carbon::parse($blood->expiry_date) : null;
                            $isExpired   = $expiry ? $expiry->isPast() : false;
                            $isExpiringSoon = $expiry ? (!$isExpired && now()->diffInDays($expiry, false) <= 3) : false;

                            if ($isExpired) {
                                $statusClass = 'bg-gray-200 text-gray-600';
                                $statusText  = 'Expired';
                            } elseif ($isExpiringSoon) {
                                $statusClass = 'bg-purple-100 text-purple-700';
                                $statusText  = 'Expiring Soon';
                            } else {
                                $statusClass = $stockLevel >= 11 ? 'bg-green-100 text-green-700'
                                    : ($stockLevel >= 5 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700');
                                $statusText  = $stockLevel >= 11 ? 'Good' : ($stockLevel >= 5 ? 'Low' : 'Critical');
                            }

                            $maxUnits    = 30;
                            $fillPercent = min(100, ($blood->units_available / $maxUnits) * 100);
                            $fillFromBottom = 135 * (1 - $fillPercent / 100);
                            $saturation  = min(95, max(40, ($blood->units_available / $maxUnits) * 95));
                            $lightness   = max(35, 55 - ($saturation * 0.2));
                            $topColor    = $stockLevel >= 11 ? "hsl(0, {$saturation}%, " . ($lightness + 10) . "%)" : "#e88b91";
                            $bottomColor = $stockLevel >= 11 ? "hsl(0, " . min(100, $saturation + 10) . "%, {$lightness}%)" : "#e88b91";
                        @endphp

                        <div class="blood-card rounded-2xl p-5 text-center relative">
                            <div class="stats-badge {{ $statusClass }}">{{ $statusText }}</div>

                            <!-- Blood drop SVG -->
                            <div class="relative w-28 h-36 mx-auto mb-4">
                                <svg viewBox="0 0 120 160" xmlns="http://www.w3.org/2000/svg" class="w-full h-full drop-shadow-sm">
                                    <defs>
                                        <linearGradient id="bg{{ $loop->parent->index }}{{ $loop->index }}" x1="0%" y1="0%" x2="0%" y2="100%">
                                            <stop offset="0%" style="stop-color:#f8fafc;stop-opacity:1" />
                                            <stop offset="100%" style="stop-color:#e2e8f0;stop-opacity:1" />
                                        </linearGradient>
                                        <linearGradient id="fill{{ $loop->parent->index }}{{ $loop->index }}" x1="0%" y1="0%" x2="0%" y2="100%">
                                            <stop offset="0%" style="stop-color:{{ $topColor }};stop-opacity:1" />
                                            <stop offset="100%" style="stop-color:{{ $bottomColor }};stop-opacity:1" />
                                        </linearGradient>
                                        <mask id="mask{{ $loop->parent->index }}{{ $loop->index }}">
                                            <rect width="120" height="160" fill="black"/>
                                            <rect x="0" y="{{ $fillFromBottom }}" width="120" height="{{ 135 - $fillFromBottom }}" fill="white"/>
                                        </mask>
                                    </defs>
                                    <path d="M40.95,0c2.64,11.28,5.67,20.29,9.04,26.98c3.37,6.69,8.53,13.94,15.45,21.76l2.98,3.32
                                        c9.04,10.06,13.55,20.15,13.55,30.21c0,11.14-4.02,20.69-12.07,28.65c-8.08,7.96-17.71,11.96-28.93,11.96
                                        c-11.19,0-20.8-4-28.88-11.96C4.03,102.96,0,93.41,0,82.27c0-10.06,4.51-20.15,13.55-30.21l2.98-3.32
                                        c6.91-7.82,12.07-15.07,15.45-21.76C35.34,20.29,38.35,11.28,40.95,0z"
                                        fill="url(#bg{{ $loop->parent->index }}{{ $loop->index }})" stroke="#e5e7eb" stroke-width="2"/>
                                    <path d="M40.95,0c2.64,11.28,5.67,20.29,9.04,26.98c3.37,6.69,8.53,13.94,15.45,21.76l2.98,3.32
                                        c9.04,10.06,13.55,20.15,13.55,30.21c0,11.14-4.02,20.69-12.07,28.65c-8.08,7.96-17.71,11.96-28.93,11.96
                                        c-11.19,0-20.8-4-28.88-11.96C4.03,102.96,0,93.41,0,82.27c0-10.06,4.51-20.15,13.55-30.21l2.98-3.32
                                        c6.91-7.82,12.07-15.07,15.45-21.76C35.34,20.29,38.35,11.28,40.95,0z"
                                        fill="url(#fill{{ $loop->parent->index }}{{ $loop->index }})"
                                        mask="url(#mask{{ $loop->parent->index }}{{ $loop->index }})"/>
                                </svg>
                                <div class="absolute top-8 left-1/2 -translate-x-1/2 bg-white text-[#b91c1c] font-bold px-2 py-0.5 rounded-lg border border-gray-200 shadow-sm text-sm">
                                    {{ $blood->blood_type }}
                                </div>
                            </div>

                            <!-- Units + progress bar -->
                            <div class="mb-3">
                                <div class="flex items-center justify-center gap-1 mb-2">
                                    <i class="fas fa-vial text-[#b91c1c] text-sm"></i>
                                    <span class="text-2xl font-bold text-gray-800">{{ $blood->units_available }}</span>
                                    <span class="text-gray-500 text-sm">units</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-2.5">
                                    <div class="bg-gradient-to-r from-red-400 to-[#b91c1c] h-2.5 rounded-full transition-all duration-500"
                                         style="width: {{ min(100, ($blood->units_available / 30) * 100) }}%"></div>
                                </div>
                            </div>

                            <!-- Expiry -->
                            <div class="text-xs mb-4 {{ $isExpired ? 'text-gray-400' : ($isExpiringSoon ? 'text-purple-600 font-semibold' : 'text-gray-400') }}">
                                <i class="fas fa-hourglass-half mr-1"></i>
                                {{ $blood->expiry_date ? Carbon::parse($blood->expiry_date)->format('M d, Y') : 'No expiry date' }}
                            </div>

                            <!-- Per-card request form -->
                            <form action="{{ route('blood.inventory.request') }}" method="POST">
                                @csrf
                                <input type="hidden" name="hospital_name" value="{{ $blood->hospital_name }}">
                                <input type="hidden" name="blood_type" value="{{ $blood->blood_type }}">
                                <div class="flex gap-2">
                                    <input type="number" name="units_needed" min="1"
                                           max="{{ max(0, $blood->units_available) }}"
                                           placeholder="Units"
                                           class="flex-1 form-input rounded-lg px-3 py-2 text-sm"
                                           {{ ($isExpired || $blood->units_available <= 0) ? 'disabled' : '' }}
                                           required>
                                    <button type="submit"
                                        class="btn-red px-3 py-2 text-sm rounded-lg {{ ($isExpired || $blood->units_available <= 0) ? 'opacity-50 cursor-not-allowed' : '' }}"
                                        {{ ($isExpired || $blood->units_available <= 0) ? 'disabled' : '' }}>
                                        Request
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

    </div>
</div>

<!-- SCANNER MODAL (unchanged functionality) -->
<div id="scannerModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center hidden z-50">
    <div class="scanner-modal-box w-[400px] p-8 relative">
        <div class="text-center mb-6">
            <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-qrcode text-[#b91c1c] text-2xl"></i>
            </div>
            <h2 class="text-xl font-bold text-[#b91c1c]">Scan Donor QR Code</h2>
            <p class="text-sm text-gray-500 mt-1">Point camera at a donor QR code to add inventory</p>
        </div>

        <div id="reader" style="width:100%;height:280px;" class="border-2 border-red-200 rounded-2xl overflow-hidden mb-4"></div>
        <p id="scan-result" class="text-center text-sm text-gray-700 font-medium mb-4"></p>

        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Or upload a QR image</label>
            <input type="file" id="qr-file" accept="image/*"
                class="block w-full text-sm text-gray-700 border border-red-200 rounded-xl p-2 cursor-pointer hover:border-[#b91c1c] transition">
        </div>

        <button onclick="closeScanner()"
            class="absolute top-4 right-4 w-8 h-8 rounded-full bg-red-50 text-[#b91c1c] hover:bg-red-100 flex items-center justify-center transition text-sm font-bold">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>

<!-- FOOTER -->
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

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
let html5QrCode;
let lastScanned = null;

// ── Notification bell ────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('healthNotifBtn');
    const box = document.getElementById('healthNotifBox');
    if (btn && box) {
        btn.addEventListener('click', e => { e.stopPropagation(); box.classList.toggle('hidden'); });
        document.addEventListener('click', e => {
            if (!box.contains(e.target) && !btn.contains(e.target)) box.classList.add('hidden');
        });
    }

    // Slide-up animations
    const obs = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, i * 80);
                obs.unobserve(entry.target);
            }
        });
    });
    document.querySelectorAll('.slide-up').forEach(el => obs.observe(el));

    // Stats toggle
    document.getElementById('statsBtn').addEventListener('click', function () {
        const panel = document.getElementById('statsPanel');
        panel.classList.toggle('hidden');
    });

    // Refresh
    document.getElementById('refreshBtn').addEventListener('click', function () {
        const icon = this.querySelector('i');
        icon.classList.add('fa-spin');
        this.disabled = true;
        setTimeout(() => location.reload(), 1000);
    });

    // QR file upload
    const fileInput = document.getElementById('qr-file');
    if (fileInput) fileInput.addEventListener('change', handleFileUpload);

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            document.getElementById('healthNotifBox')?.classList.add('hidden');
            closeScanner();
        }
    });
});

// ── QR Scanner ──────────────────────────────────────────────────────────
function openScanner() {
    document.getElementById('scannerModal').classList.remove('hidden');
    if (!html5QrCode) html5QrCode = new Html5Qrcode('reader');
    html5QrCode.start(
        { facingMode: 'environment' },
        { fps: 10, qrbox: { width: 250, height: 250 } },
        onScanSuccess,
        () => {}
    ).catch(() => {
        document.getElementById('scan-result').innerText = '❌ Cannot access camera.';
    });
}

function closeScanner() {
    document.getElementById('scannerModal').classList.add('hidden');
    lastScanned = null;
    if (html5QrCode) {
        html5QrCode.stop().then(() => {
            document.getElementById('reader').innerHTML = '';
        }).catch(() => {});
    }
}

function onScanSuccess(decodedText) {
    if (lastScanned === decodedText) return;
    lastScanned = decodedText;
    document.getElementById('scan-result').innerText = 'Scanned: ' + decodedText;
    fetch('{{ route("scan.blood") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ qr_data: decodedText })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.getElementById('scan-result').innerText = '✅ Inventory updated!';
            setTimeout(() => { closeScanner(); location.reload(); }, 1000);
        } else {
            document.getElementById('scan-result').innerText = '⚠ ' + data.message;
        }
    });
}

function handleFileUpload(e) {
    const file = e.target.files[0];
    if (!file) return;
    if (!html5QrCode) html5QrCode = new Html5Qrcode('reader');
    html5QrCode.scanFileV2(file, true)
        .then(result => onScanSuccess(result.decodedText))
        .catch(() => { document.getElementById('scan-result').innerText = '❌ Cannot read QR from file.'; });
}
</script>
@endsection