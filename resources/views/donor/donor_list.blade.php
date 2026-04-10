@extends('layouts.app')

@section('title', 'Donor List')

@push('styles')
<style>
    nav.bg-red-600 { display: none !important; }
</style>
@endpush

@section('content')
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

    /* ── Donor List specific ─────────────────────────────────────── */

    .table-card {
        background: linear-gradient(135deg, #ffffff 0%, #fff7f7 100%);
        border: 1px solid #fecaca;
    }

    .table-row {
        border-bottom: 1px solid #fff1f2;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .table-row:hover {
        background: #fff1f2;
        transform: translateX(3px);
    }
    .table-row:last-child { border-bottom: none; }

    .blood-badge {
        background: linear-gradient(135deg, #fff1f2, #ffe4e6);
        color: #b91c1c;
        font-weight: 700;
        border: 1px solid #fca5a5;
        transition: all 0.2s ease;
    }
    .blood-badge:hover { transform: scale(1.08); box-shadow: 0 0 10px rgba(185,28,28,0.2); }

    .donor-avatar {
        width: 36px; height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        font-weight: 700;
        font-size: 14px;
        color: #b91c1c;
        border: 2px solid #fca5a5;
    }

    /* Modal */
    .modal-box {
        background: white;
        border-radius: 20px;
        box-shadow: 0 30px 60px rgba(0,0,0,0.2);
        animation: modalIn 0.3s ease-out;
    }
    @keyframes modalIn {
        from { opacity: 0; transform: scale(0.94) translateY(16px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }

    .modal-header { background: linear-gradient(135deg, #b91c1c, #991b1b); }

    .detail-row {
        display: flex; align-items: center; gap: 14px;
        padding: 12px 0;
        border-bottom: 1px solid #fff1f2;
    }
    .detail-row:last-child { border-bottom: none; }

    .detail-icon {
        width: 40px; height: 40px;
        border-radius: 50%;
        background: #fee2e2;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    [x-cloak] { display: none !important; }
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
                   class="nav-item nav-active px-6 py-3 font-semibold rounded-full transition-all duration-300 flex items-center gap-2">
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
    <div class="max-w-5xl mx-auto px-6 py-10 relative z-10">

        <!-- Page Title -->
        <div class="text-center mb-10 slide-up">
            <h2 class="text-4xl font-bold text-[#b91c1c] mb-2">
                <i class="fas fa-users mr-2"></i>Donor List
            </h2>
            <p class="text-gray-600">Manage and view all blood donors in the system.</p>
        </div>

        <!-- Donor count badge -->
        <div class="flex justify-end mb-4 slide-up">
            <div class="flex items-center gap-2 bg-white border border-red-100 rounded-full px-4 py-2 shadow-sm text-sm">
                <i class="fas fa-users text-[#b91c1c]"></i>
                <span class="font-semibold text-gray-700">{{ $donors->count() }} donor{{ $donors->count() !== 1 ? 's' : '' }} registered</span>
            </div>
        </div>

        <!-- Table Card -->
        <div class="table-card rounded-2xl shadow-lg overflow-hidden slide-up">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr style="background: linear-gradient(to right, #b91c1c, #991b1b); color: white;">
                            <th class="px-6 py-4 font-semibold text-left w-[40%]">
                                <div class="flex items-center gap-2"><i class="fas fa-user"></i> Name</div>
                            </th>
                            <th class="px-6 py-4 font-semibold text-left w-[20%]">
                                <div class="flex items-center gap-2"><i class="fas fa-tint"></i> Blood Type</div>
                            </th>
                            <th class="px-6 py-4 font-semibold text-left w-[40%]">
                                <div class="flex items-center gap-2"><i class="fas fa-phone"></i> Contact</div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donors as $donor)
                            <tr class="table-row"
                                x-data
                                @click="$dispatch('open-modal', {
                                    id: '{{ $donor->id }}',
                                    name: '{{ addslashes($donor->name) }}',
                                    donor_id: '{{ $donor->donor_id }}',
                                    blood_type: '{{ $donor->blood_type }}',
                                    contact: '{{ $donor->contact_number }}',
                                    email: '{{ $donor->email }}',
                                    last_donated: '{{ $donor->last_donated }}'
                                })">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="donor-avatar">
                                            {{ mb_strtoupper(mb_substr($donor->name, 0, 1)) }}
                                        </div>
                                        <span class="font-semibold text-[#b91c1c] hover:underline">{{ $donor->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="blood-badge px-3 py-1 rounded-full text-sm">
                                        {{ $donor->blood_type }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $donor->contact_number }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center text-gray-400">
                                    <i class="fas fa-users-slash text-4xl mb-3 block text-red-200"></i>
                                    No donors registered yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- MODAL — untouched functionality, restyled -->
<div x-data="{ open: false, donor: {} }"
     @open-modal.window="open = true; donor = $event.detail"
     x-show="open"
     x-cloak
     class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">

    <div class="modal-box w-full max-w-md relative overflow-hidden">

        <!-- Modal header -->
        <div class="modal-header px-6 py-5 flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-white/20 flex items-center justify-center shrink-0">
                <i class="fas fa-user-tie text-white text-2xl"></i>
            </div>
            <div class="flex-1 min-w-0">
                <h2 class="text-xl font-bold text-white truncate" x-text="donor.name"></h2>
                <p class="text-red-200 text-sm">Donor ID: <span x-text="donor.donor_id"></span></p>
            </div>
            <button @click="open = false"
                class="w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center text-white transition ml-2 shrink-0">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>

        <!-- Modal body -->
        <div class="px-6 py-5">
            <div class="detail-row">
                <div class="detail-icon">
                    <i class="fas fa-tint text-[#b91c1c]"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-0.5">Blood Type</p>
                    <p class="font-bold text-gray-800" x-text="donor.blood_type"></p>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">
                    <i class="fas fa-phone text-[#b91c1c]"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-0.5">Contact Number</p>
                    <p class="font-semibold text-gray-800" x-text="donor.contact"></p>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">
                    <i class="fas fa-envelope text-[#b91c1c]"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-0.5">Email Address</p>
                    <p class="font-semibold text-gray-800" x-text="donor.email"></p>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">
                    <i class="fas fa-calendar text-[#b91c1c]"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-0.5">Last Donation</p>
                    <p class="font-semibold text-gray-800" x-text="donor.last_donated ? donor.last_donated : 'Never'"></p>
                </div>
            </div>
        </div>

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
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Notification bell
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
                }, i * 100);
                obs.unobserve(entry.target);
            }
        });
    });
    document.querySelectorAll('.slide-up').forEach(el => obs.observe(el));

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') document.getElementById('healthNotifBox')?.classList.add('hidden');
    });
});
</script>
@endsection