@extends('layouts.app')

@section('title', 'Healthcare Analytics')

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

    .chart-card {
        background: linear-gradient(135deg, #ffffff 0%, #fff7f7 100%);
        transition: all 0.3s ease;
    }

    .chart-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(185, 28, 28, 0.12);
    }

    .alert-card-red {
        background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%);
        border-left: 5px solid #dc2626;
    }

    .alert-card-yellow {
        background: linear-gradient(135deg, #fefce8 0%, #fef3c7 100%);
        border-left: 5px solid #d97706;
    }

    .table-card {
        background: linear-gradient(135deg, #ffffff 0%, #fff7f7 100%);
        border: 1px solid #fecaca;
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
                    <p class="text-sm text-gray-600">Healthcare Analytics</p>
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
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-home text-lg"></i>
                    Dashboard
                </a>

                <a href="{{ route('healthcare.analytics') }}"
                   class="nav-item px-6 py-3 bg-white text-[#b91c1c] font-semibold rounded-full transition-all duration-300 flex items-center gap-2 shadow-lg">
                    <i class="fas fa-chart-line text-lg"></i>
                    Analytics
                </a>

                <a href="{{ route('inventory') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-vials text-lg"></i>
                    Blood Bank Inventory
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
        <div class="mb-10 slide-up" style="animation-delay: 0.05s;">
            <h3 class="text-3xl font-bold text-[#b91c1c] mb-3 text-center flex items-center justify-center gap-3">
                <i class="fas fa-chart-line"></i>
                Healthcare Analytics Overview
            </h3>
            <p class="text-center text-gray-600">Monitor total blood collection, expired units, and hospital-level inventory performance.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
            <div class="stat-card rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total Collected Units</p>
                        <h3 class="text-3xl font-bold text-[#b91c1c] mt-2">{{ $totalCollectedUnits ?? 0 }}</h3>
                    </div>
                    <div class="w-14 h-14 rounded-full bg-red-100 flex items-center justify-center">
                        <i class="fas fa-droplet text-red-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total Active Units</p>
                        <h3 class="text-3xl font-bold text-[#b91c1c] mt-2">{{ $totalActiveUnits ?? 0 }}</h3>
                    </div>
                    <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-vials text-blue-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total Expired Units</p>
                        <h3 class="text-3xl font-bold text-[#b91c1c] mt-2">{{ $totalExpiredUnits ?? 0 }}</h3>
                    </div>
                    <div class="w-14 h-14 rounded-full bg-yellow-100 flex items-center justify-center">
                        <i class="fas fa-triangle-exclamation text-yellow-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Hospitals Covered</p>
                        <h3 class="text-3xl font-bold text-[#b91c1c] mt-2">{{ $totalHospitals ?? 0 }}</h3>
                    </div>
                    <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center">
                        <i class="fas fa-hospital text-green-600 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 mb-8">
            <div class="chart-card rounded-2xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-[#b91c1c] mb-4 flex items-center gap-2">
                    <i class="fas fa-chart-column"></i>
                    Collected Units by Month
                </h3>
                <canvas id="monthlyCollectedChart" height="120"></canvas>
            </div>

            <div class="chart-card rounded-2xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-[#b91c1c] mb-4 flex items-center gap-2">
                    <i class="fas fa-chart-bar"></i>
                    Collected Units by Year
                </h3>
                <canvas id="yearlyCollectedChart" height="120"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 mb-8">
            <div class="chart-card rounded-2xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-[#b91c1c] mb-4 flex items-center gap-2">
                    <i class="fas fa-calendar-xmark"></i>
                    Expired Units by Month
                </h3>
                <canvas id="monthlyExpiredChart" height="120"></canvas>
            </div>

            <div class="chart-card rounded-2xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-[#b91c1c] mb-4 flex items-center gap-2">
                    <i class="fas fa-chart-line"></i>
                    Expired Units by Year
                </h3>
                <canvas id="yearlyExpiredChart" height="120"></canvas>
            </div>
        </div>

        <div class="chart-card rounded-2xl shadow-lg p-6 mb-8">
            <h3 class="text-xl font-bold text-[#b91c1c] mb-4 flex items-center gap-2">
                <i class="fas fa-hospital-user"></i>
                Per Hospital Overview
            </h3>
            <canvas id="hospitalOverviewChart" height="110"></canvas>
        </div>

        <div class="table-card rounded-2xl shadow-lg p-6 mb-10">
            <h3 class="text-xl font-bold text-[#b91c1c] mb-4 flex items-center gap-2">
                <i class="fas fa-table"></i>
                Hospital Summary Table
            </h3>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-red-50 text-[#b91c1c]">
                            <th class="text-left px-4 py-3 font-semibold">Hospital</th>
                            <th class="text-left px-4 py-3 font-semibold">Collected Units</th>
                            <th class="text-left px-4 py-3 font-semibold">Active Units</th>
                            <th class="text-left px-4 py-3 font-semibold">Expired Units</th>
                            <th class="text-left px-4 py-3 font-semibold">Total Batch Units</th>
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

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 mb-10">
            <div class="alert-card-red rounded-2xl shadow-lg p-6 slide-up" style="animation-delay: 0.10s;">
                <h3 class="text-xl font-bold text-red-700 mb-4 flex items-center gap-2">
                    <i class="fas fa-triangle-exclamation"></i>
                    Expired Blood Batches
                </h3>

                @if(($expiredCount ?? 0) > 0)
                    <div class="space-y-3">
                        @foreach($expiredBatches as $batch)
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

            <div class="alert-card-yellow rounded-2xl shadow-lg p-6 slide-up" style="animation-delay: 0.15s;">
                <h3 class="text-xl font-bold text-yellow-700 mb-4 flex items-center gap-2">
                    <i class="fas fa-clock"></i>
                    Expiring Soon
                </h3>

                @if(($expiringSoonCount ?? 0) > 0)
                    <div class="space-y-3">
                        @foreach($expiringSoonBatches as $batch)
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
            <div class="text-sm text-gray-600">
                © {{ date('Y') }} B.A.S.I.C · All rights reserved. <span class="text-[#b91c1c] font-semibold">Premium Healthcare Solution</span>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <a href="#" class="text-gray-600 hover:text-[#b91c1c] transition-colors">
                    <i class="fas fa-shield-alt mr-1"></i>Privacy
                </a>
                <a href="#" class="text-gray-600 hover:text-[#b91c1c] transition-colors">
                    <i class="fas fa-file-contract mr-1"></i>Terms
                </a>
                <a href="#" class="text-gray-600 hover:text-[#b91c1c] transition-colors">
                    <i class="fas fa-headset mr-1"></i>Support
                </a>
            </div>
        </div>
    </div>
</footer>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        setupAnimations();
        setupNotif();
        setupCharts();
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

    function setupCharts() {
        const commonBarOptions = {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            },
            plugins: {
                legend: { display: false }
            }
        };

        const monthlyCollectedCtx = document.getElementById('monthlyCollectedChart');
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

        const yearlyCollectedCtx = document.getElementById('yearlyCollectedChart');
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

        const monthlyExpiredCtx = document.getElementById('monthlyExpiredChart');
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

        const yearlyExpiredCtx = document.getElementById('yearlyExpiredChart');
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

        const hospitalOverviewCtx = document.getElementById('hospitalOverviewChart');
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
        }
    });
</script>
@endsection