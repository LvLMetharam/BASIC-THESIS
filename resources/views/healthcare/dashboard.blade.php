@extends('layouts.app')

@section('title', 'Healthcare Dashboard')

@push('styles')
<style>
    nav.bg-red-600 {
        display: none !important;
    }
</style>
@endpush

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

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
        0% { box-shadow: 0 0 5px rgba(185, 28, 28, 0.3); }
        50% { box-shadow: 0 0 20px rgba(185, 28, 28, 0.6), 0 0 30px rgba(185, 28, 28, 0.4); }
        100% { box-shadow: 0 0 5px rgba(185, 28, 28, 0.3); }
    }

    .slide-up {
        animation: slideUp 0.6s ease-out forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    @keyframes slideUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .nav-item {
        position: relative;
        overflow: hidden;
    }

    .nav-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }

    .nav-item:hover::before {
        left: 100%;
    }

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
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }

    .logout-btn:hover::before {
        left: 100%;
    }

    .notif-box {
        width: 420px;
        max-width: 90vw;
    }

    .stat-card {
        background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
        border-left: 5px solid #b91c1c;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 24px rgba(185, 28, 28, 0.15);
    }

    .action-card {
        background: linear-gradient(135deg, #ffffff 0%, #fff7f7 100%);
        transition: all 0.3s ease;
    }

    .action-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 24px rgba(185, 28, 28, 0.15);
    }

    .alert-card-red {
        background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%);
        border-left: 5px solid #dc2626;
    }

    .alert-card-yellow {
        background: linear-gradient(135deg, #fefce8 0%, #fef3c7 100%);
        border-left: 5px solid #d97706;
    }

    .modal-hidden {
        display: none;
    }

    .modal-flex {
        display: flex;
    }

    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.45);
        z-index: 70;
    }

    .modal-box {
        position: fixed;
        inset: 0;
        z-index: 80;
        margin: auto;
        width: min(1200px, 94vw);
        height: min(90vh, 900px);
        background: linear-gradient(135deg, #ffffff 0%, #fff7f7 100%);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 25px 60px rgba(0,0,0,0.25);
        border: 1px solid #fecaca;
    }

    .modal-header {
        background: linear-gradient(to right, #8B0000, #b91c1c, #991b1b);
        color: white;
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-close {
        width: 42px;
        height: 42px;
        border-radius: 9999px;
        background: rgba(255,255,255,0.18);
        color: white;
        border: none;
        cursor: pointer;
        transition: 0.3s ease;
    }

    .modal-close:hover {
        background: rgba(255,255,255,0.3);
        transform: rotate(90deg);
    }

    .modal-body {
        padding: 24px;
        overflow-y: auto;
        height: calc(100% - 82px);
    }

    .modal-stat {
        background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
        border-left: 5px solid #b91c1c;
        border-radius: 18px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 10px 20px rgba(185, 28, 28, 0.08);
    }

    .icon-wrap {
        width: 52px;
        height: 52px;
        border-radius: 9999px;
        background: #fee2e2;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .chart-wrap {
        background: white;
        border: 1px solid #fecaca;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 8px 18px rgba(185, 28, 28, 0.06);
    }
</style>

<div class="min-h-screen custom-cursor m-0 p-0">
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-20 h-20 bg-white opacity-10 rounded-full pulse-glow"></div>
        <div class="absolute bottom-40 right-20 w-16 h-16 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 0.5s;"></div>
        <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 1s;"></div>
        <div class="absolute bg-gradient-radial w-full h-full"></div>
    </div>

    <header class="bg-white shadow-md sticky top-0 z-50 w-screen -ml-0">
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

                @php
                    $notifCount = ($expiredCount ?? 0) + ($expiringSoonCount ?? 0);
                @endphp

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

                            @if(($expiredCount ?? 0) == 0 && ($expiringSoonCount ?? 0) == 0)
                                <div class="p-4 text-sm text-gray-500">
                                    No blood inventory alerts right now.
                                </div>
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

  <nav class="bg-[#b91c1c] shadow-2xl relative z-10 w-screen">
        <div class="w-full px-6 max-w-none">
            <div class="flex justify-center space-x-8 py-6">
                <a href="{{ route('healthcare.dashboard') }}"
                   class="nav-item px-6 py-3 bg-white text-[#b91c1c] font-semibold rounded-full transition-all duration-300 flex items-center gap-2 shadow-lg">
                    <i class="fas fa-home text-lg"></i>
                    Dashboard
                </a>

                <a href="{{ route('inventory') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-vials text-lg"></i>
                    Blood Bank Inventory
                </a>

                 <a href="{{ route('healthcare.analytics') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-vials text-lg"></i>
                    Analytics
                </a>

                <a href="{{ route('healthcare.schedules') }}"
                    class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                        <i class="fas fa-calendar-days text-lg"></i>
                       View Schedules
                </a>

                <a href="{{ route('donors.index') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-users text-lg"></i>
                    Donor List
                </a>

                <a href="{{ route('hospitals.index') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-hospital text-lg"></i>
                    Hospitals
                </a>

                <a href="{{ route('account.settings') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-cog text-lg"></i>
                    Account Settings
                </a>

                <a href="{{ route('healthcare.inbox') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-inbox text-lg"></i>
                    Inbox
                    @if(($inboxCount ?? 0) > 0)
                        <span class="ml-2 bg-white text-[#b91c1c] text-xs font-bold px-2 py-0.5 rounded-full shadow-md">
                            {{ $inboxCount }}
                        </span>
                    @endif
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-8 relative z-10">
        <div class="text-center mb-10 slide-up">
            <h2 class="text-4xl md:text-5xl font-bold text-[#b91c1c] mb-4">Healthcare Dashboard</h2>
            <p class="text-lg text-gray-700">Quick overview and shortcuts for healthcare staff.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">
            <div class="stat-card rounded-2xl shadow-lg p-6 slide-up">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total Donors</p>
                        <h3 class="text-3xl font-bold text-[#b91c1c] mt-2">{{ isset($donors) ? $donors->count() : 0 }}</h3>
                    </div>
                    <div class="w-14 h-14 rounded-full bg-red-100 flex items-center justify-center">
                        <i class="fas fa-users text-red-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card rounded-2xl shadow-lg p-6 slide-up">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Blood Types</p>
                        <h3 class="text-3xl font-bold text-[#b91c1c] mt-2">{{ isset($inventory) ? $inventory->count() : 0 }}</h3>
                    </div>
                    <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-vials text-blue-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card rounded-2xl shadow-lg p-6 slide-up">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Expired Batches</p>
                        <h3 class="text-3xl font-bold text-[#b91c1c] mt-2">{{ $expiredCount ?? 0 }}</h3>
                    </div>
                    <div class="w-14 h-14 rounded-full bg-yellow-100 flex items-center justify-center">
                        <i class="fas fa-triangle-exclamation text-yellow-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card rounded-2xl shadow-lg p-6 slide-up">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Inbox Messages</p>
                        <h3 class="text-3xl font-bold text-[#b91c1c] mt-2">{{ $inboxCount ?? 0 }}</h3>
                    </div>
                    <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center">
                        <i class="fas fa-inbox text-green-600 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
            <div class="action-card rounded-2xl shadow-lg p-8 slide-up">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-2xl font-bold text-[#b91c1c] mb-3">Analytics & Reports</h3>
                        <p class="text-gray-700 mb-6">
                            Open the analytics overview for blood collection, hospital summaries, and expiration trends.
                        </p>
                      <a href="{{ route('healthcare.analytics') }}"
   class="inline-flex items-center gap-2 px-6 py-3 bg-[#b91c1c] text-white rounded-xl font-semibold hover:bg-[#991b1b] hover:shadow-xl transition-all duration-300"
    <i class="fas fa-chart-line"></i>
    View Analytics
</a>
                    </div>
                    <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                        <i class="fas fa-chart-pie text-red-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="action-card rounded-2xl shadow-lg p-8 slide-up">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-2xl font-bold text-[#b91c1c] mb-3">Blood Inventory</h3>
                        <p class="text-gray-700 mb-6">
                            Manage available blood units, monitor stocks, and keep hospital inventories updated.
                        </p>
                        <a href="{{ route('inventory') }}"
                          class="inline-flex items-center gap-2 px-6 py-3 bg-[#b91c1c] text-white rounded-xl font-semibold hover:bg-[#991b1b] hover:shadow-xl transition-all duration-300"
                            <i class="fas fa-vials"></i>
                            Open Inventory
                        </a>
                    </div>
                    <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center shrink-0">
                        <i class="fas fa-droplet text-blue-600 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
            <div class="alert-card-red rounded-2xl shadow-lg p-6 slide-up">
                <h3 class="text-xl font-bold text-red-700 mb-4 flex items-center gap-2">
                    <i class="fas fa-triangle-exclamation"></i>
                    Expired Blood Batches
                </h3>

                @if(($expiredCount ?? 0) > 0)
                    <div class="space-y-3">
                        @foreach($expiredBatches->take(5) as $batch)
                            <div class="bg-white rounded-xl p-4 shadow-sm">
                                <p class="font-semibold text-red-700">{{ $batch->hospital_name ?? 'Hospital' }}</p>
                                <p class="text-sm text-gray-700">{{ $batch->blood_type }} • {{ $batch->quantity }} unit(s)</p>
                                <p class="text-xs text-gray-500">Expired on {{ \Carbon\Carbon::parse($batch->expiry_date)->format('M d, Y') }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-600">No expired blood batches.</p>
                @endif
            </div>

            <div class="alert-card-yellow rounded-2xl shadow-lg p-6 slide-up">
                <h3 class="text-xl font-bold text-yellow-700 mb-4 flex items-center gap-2">
                    <i class="fas fa-clock"></i>
                    Expiring Soon
                </h3>

                @if(($expiringSoonCount ?? 0) > 0)
                    <div class="space-y-3">
                        @foreach($expiringSoonBatches->take(5) as $batch)
                            <div class="bg-white rounded-xl p-4 shadow-sm">
                                <p class="font-semibold text-yellow-700">{{ $batch->hospital_name ?? 'Hospital' }}</p>
                                <p class="text-sm text-gray-700">{{ $batch->blood_type }} • {{ $batch->quantity }} unit(s)</p>
                                <p class="text-xs text-gray-500">Expires on {{ \Carbon\Carbon::parse($batch->expiry_date)->format('M d, Y') }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-600">No batches expiring soon.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div id="analyticsModal" class="modal-hidden">
    <div class="modal-backdrop" onclick="closeAnalytics()"></div>

    <div class="modal-box">
        <div class="modal-header">
            <div>
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fas fa-chart-line"></i> Analytics & Reports
                </h2>
                <p class="text-red-200 text-sm mt-0.5">Live overview of blood collection, expiration, and hospital performance</p>
            </div>
            <button class="modal-close" onclick="closeAnalytics()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="modal-body">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <div class="modal-stat">
                    <div class="icon-wrap">
                        <i class="fas fa-droplet text-[#b91c1c] text-lg"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Collected Units</p>
                        <p class="text-2xl font-bold text-[#b91c1c]">{{ $totalCollectedUnits ?? 0 }}</p>
                    </div>
                </div>

                <div class="modal-stat">
                    <div class="icon-wrap">
                        <i class="fas fa-vials text-[#b91c1c] text-lg"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Active Units</p>
                        <p class="text-2xl font-bold text-[#b91c1c]">{{ $totalActiveUnits ?? 0 }}</p>
                    </div>
                </div>

                <div class="modal-stat" style="background:linear-gradient(135deg,#fefce8,#fef3c7);border-left-color:#d97706;">
                    <div class="icon-wrap" style="background:#fef3c7;">
                        <i class="fas fa-triangle-exclamation text-yellow-600 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Expired Units</p>
                        <p class="text-2xl font-bold text-yellow-700">{{ $totalExpiredUnits ?? 0 }}</p>
                    </div>
                </div>

                <div class="modal-stat" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border-left-color:#16a34a;">
                    <div class="icon-wrap" style="background:#dcfce7;">
                        <i class="fas fa-hospital text-green-600 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Hospitals</p>
                        <p class="text-2xl font-bold text-green-700">{{ $totalHospitals ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="chart-wrap">
                    <h4 class="font-bold text-[#b91c1c] mb-4 flex items-center gap-2 text-sm">
                        <i class="fas fa-chart-column"></i> Blood Collected by Month
                    </h4>
                    <canvas id="modalMonthlyCollectedChart" height="180"></canvas>
                </div>

                <div class="chart-wrap">
                    <h4 class="font-bold text-[#b91c1c] mb-4 flex items-center gap-2 text-sm">
                        <i class="fas fa-chart-bar"></i> Blood Collected by Year
                    </h4>
                    <canvas id="modalYearlyCollectedChart" height="180"></canvas>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="chart-wrap">
                    <h4 class="font-bold text-[#b91c1c] mb-4 flex items-center gap-2 text-sm">
                        <i class="fas fa-calendar-xmark"></i> Expired Units by Month
                    </h4>
                    <canvas id="modalMonthlyExpiredChart" height="180"></canvas>
                </div>

                <div class="chart-wrap">
                    <h4 class="font-bold text-[#b91c1c] mb-4 flex items-center gap-2 text-sm">
                        <i class="fas fa-chart-line"></i> Expired Units by Year
                    </h4>
                    <canvas id="modalYearlyExpiredChart" height="180"></canvas>
                </div>
            </div>

            <div class="chart-wrap mb-8">
                <h4 class="font-bold text-[#b91c1c] mb-4 flex items-center gap-2 text-sm">
                    <i class="fas fa-hospital-user"></i> Per Hospital Overview
                </h4>
                <canvas id="modalHospitalOverviewChart" height="150"></canvas>
            </div>

            <div class="chart-wrap mb-6">
                <h4 class="font-bold text-[#b91c1c] mb-4 flex items-center gap-2 text-sm">
                    <i class="fas fa-table"></i> Hospital Summary Table
                </h4>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="bg-red-50 text-[#b91c1c]">
                                <th class="text-left px-4 py-3 font-semibold">Hospital</th>
                                <th class="text-left px-4 py-3 font-semibold">Collected</th>
                                <th class="text-left px-4 py-3 font-semibold">Active</th>
                                <th class="text-left px-4 py-3 font-semibold">Expired</th>
                                <th class="text-left px-4 py-3 font-semibold">Total Batch</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($perHospitalOverview ?? [] as $row)
                                <tr class="border-b border-red-50 hover:bg-red-50/40">
                                    <td class="px-4 py-3 font-medium text-gray-800">{{ $row->hospital_name }}</td>
                                    <td class="px-4 py-3">{{ $row->collected_units }}</td>
                                    <td class="px-4 py-3">{{ $row->active_units }}</td>
                                    <td class="px-4 py-3">{{ $row->expired_units }}</td>
                                    <td class="px-4 py-3">{{ $row->total_batch_units }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-4 text-center text-gray-500">No hospital analytics data available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mb-6">
                <h4 class="font-bold text-[#b91c1c] mb-3 flex items-center gap-2 text-sm">
                    <i class="fas fa-triangle-exclamation"></i> Expired Blood Batches
                </h4>
                @if(($expiredCount ?? 0) > 0)
                    <div class="space-y-2">
                        @foreach($expiredBatches as $batch)
                            <div class="flex items-center justify-between bg-red-50 border border-red-100 rounded-xl px-4 py-3">
                                <div>
                                    <p class="font-semibold text-red-700 text-sm">{{ $batch->hospital_name ?? 'Hospital' }}</p>
                                    <p class="text-xs text-gray-500">{{ $batch->blood_type }} • {{ $batch->quantity }} unit(s)</p>
                                </div>
                                <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($batch->expiry_date)->format('M d, Y') }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex items-center gap-2 text-sm text-gray-500 bg-gray-50 rounded-xl p-4">
                        <i class="fas fa-check-circle text-green-500"></i> No expired batches.
                    </div>
                @endif
            </div>

            <div>
                <h4 class="font-bold text-yellow-700 mb-3 flex items-center gap-2 text-sm">
                    <i class="fas fa-clock"></i> Expiring Soon
                </h4>
                @if(($expiringSoonCount ?? 0) > 0)
                    <div class="space-y-2">
                        @foreach($expiringSoonBatches as $batch)
                            <div class="flex items-center justify-between bg-yellow-50 border border-yellow-100 rounded-xl px-4 py-3">
                                <div>
                                    <p class="font-semibold text-yellow-700 text-sm">{{ $batch->hospital_name ?? 'Hospital' }}</p>
                                    <p class="text-xs text-gray-500">{{ $batch->blood_type }} • {{ $batch->quantity }} unit(s)</p>
                                </div>
                                <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($batch->expiry_date)->format('M d, Y') }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex items-center gap-2 text-sm text-gray-500 bg-gray-50 rounded-xl p-4">
                        <i class="fas fa-check-circle text-green-500"></i> No batches expiring soon.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<footer class="glass-strong border-t border-gray-200/50 mt-16 relative z-10 w-screen -ml-0">
    <div class="w-full px-6 py-8 max-w-none">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-[#b91c1c] rounded-full flex items-center justify-center">
                    <img src="{{ asset('gallery/character.png') }}" alt="B.A.S.I.C" class="h-6 w-6 object-contain">
                </div>
                <div>
                    <p class="font-semibold text-gray-900">B.A.S.I.C</p>
                    <p class="text-xs text-gray-600">Blood Management System</p>
                </div>
            </div>
            <div class="text-sm text-gray-600">© {{ date('Y') }} B.A.S.I.C · All rights reserved. <span class="text-[#b91c1c] font-semibold">Premium Healthcare Solution</span></div>
            <div class="flex items-center gap-4 text-sm">
                <a href="#" class="text-gray-600 hover:text-[#b91c1c] transition-colors"><i class="fas fa-shield-alt mr-1"></i>Privacy</a>
                <a href="#" class="text-gray-600 hover:text-[#b91c1c] transition-colors"><i class="fas fa-file-contract mr-1"></i>Terms</a>
                <a href="#" class="text-gray-600 hover:text-[#b91c1c] transition-colors"><i class="fas fa-headset mr-1"></i>Support</a>
            </div>
        </div>
    </div>
</footer>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    let analyticsChartsInitialized = false;

    document.addEventListener('DOMContentLoaded', function() {
        setupAnimations();
        setupNotif();
    });

    function setupAnimations() {
        const slideUpElements = document.querySelectorAll('.slide-up');

        const slideUpObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                    slideUpObserver.unobserve(entry.target);
                }
            });
        });

        slideUpElements.forEach(element => slideUpObserver.observe(element));
    }

    function setupNotif() {
        const btn = document.getElementById('healthNotifBtn');
        const box = document.getElementById('healthNotifBox');

        if (!btn || !box) return;

        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            box.classList.toggle('hidden');
        });

        document.addEventListener('click', function(e) {
            if (!box.contains(e.target) && !btn.contains(e.target)) {
                box.classList.add('hidden');
            }
        });
    }

    function openAnalytics() {
        const modal = document.getElementById('analyticsModal');
        modal.classList.remove('modal-hidden');
        modal.classList.add('modal-flex');

        if (!analyticsChartsInitialized) {
            setTimeout(() => {
                initModalCharts();
                analyticsChartsInitialized = true;
            }, 120);
        }
    }

    function closeAnalytics() {
        const modal = document.getElementById('analyticsModal');
        modal.classList.add('modal-hidden');
        modal.classList.remove('modal-flex');
    }

    function initModalCharts() {
        const commonBarOptions = {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            },
            plugins: {
                legend: { display: false }
            }
        };

        const monthlyCollectedCtx = document.getElementById('modalMonthlyCollectedChart');
        if (monthlyCollectedCtx) {
            new Chart(monthlyCollectedCtx, {
                type: 'bar',
                data: {
                    labels: @json($monthlyCollectedLabels ?? []),
                    datasets: [{
                        label: 'Collected Units',
                        data: @json($monthlyCollectedData ?? []),
                        backgroundColor: '#b91c1c',
                        borderRadius: 10
                    }]
                },
                options: commonBarOptions
            });
        }

        const yearlyCollectedCtx = document.getElementById('modalYearlyCollectedChart');
        if (yearlyCollectedCtx) {
            new Chart(yearlyCollectedCtx, {
                type: 'bar',
                data: {
                    labels: @json($yearlyCollectedLabels ?? []),
                    datasets: [{
                        label: 'Collected Units',
                        data: @json($yearlyCollectedData ?? []),
                        backgroundColor: '#dc2626',
                        borderRadius: 10
                    }]
                },
                options: commonBarOptions
            });
        }

        const monthlyExpiredCtx = document.getElementById('modalMonthlyExpiredChart');
        if (monthlyExpiredCtx) {
            new Chart(monthlyExpiredCtx, {
                type: 'line',
                data: {
                    labels: @json($monthlyExpiredLabels ?? []),
                    datasets: [{
                        label: 'Expired Units',
                        data: @json($monthlyExpiredData ?? []),
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245, 158, 11, 0.2)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }

        const yearlyExpiredCtx = document.getElementById('modalYearlyExpiredChart');
        if (yearlyExpiredCtx) {
            new Chart(yearlyExpiredCtx, {
                type: 'line',
                data: {
                    labels: @json($yearlyExpiredLabels ?? []),
                    datasets: [{
                        label: 'Expired Units',
                        data: @json($yearlyExpiredData ?? []),
                        borderColor: '#d97706',
                        backgroundColor: 'rgba(217, 119, 6, 0.2)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }

        const hospitalOverviewCtx = document.getElementById('modalHospitalOverviewChart');
        if (hospitalOverviewCtx) {
            new Chart(hospitalOverviewCtx, {
                type: 'bar',
                data: {
                    labels: @json($perHospitalLabels ?? []),
                    datasets: [
                        {
                            label: 'Collected',
                            data: @json($perHospitalCollectedData ?? []),
                            backgroundColor: '#b91c1c',
                            borderRadius: 8
                        },
                        {
                            label: 'Active',
                            data: @json($perHospitalActiveData ?? []),
                            backgroundColor: '#2563eb',
                            borderRadius: 8
                        },
                        {
                            label: 'Expired',
                            data: @json($perHospitalExpiredData ?? []),
                            backgroundColor: '#f59e0b',
                            borderRadius: 8
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true }
                    },
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const box = document.getElementById('healthNotifBox');
            if (box) box.classList.add('hidden');
            closeAnalytics();
        }
    });
</script>
@endsection