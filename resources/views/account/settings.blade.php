@extends('layouts.app')

@section('title', 'Account Settings')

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
    .settings-card { background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%); border-left: 5px solid #b91c1c; }
    .settings-card-plain { background: linear-gradient(135deg, #ffffff 0%, #fff7f7 100%); border: 1px solid #fecaca; }
    .input-field { border: 1px solid #fca5a5; transition: all 0.3s ease; background: white; }
    .input-field:focus { outline: none; border-color: #b91c1c; box-shadow: 0 0 0 3px rgba(185,28,28,0.15); }
    .tab-btn { position: relative; transition: all 0.3s ease; border-bottom: 3px solid transparent; color: #6b7280; }
    .tab-btn.active { color: #b91c1c; border-bottom-color: #b91c1c; }
    .btn-save { background: linear-gradient(to right, #b91c1c, #991b1b); transition: all 0.3s ease; position: relative; overflow: hidden; }
    .btn-save::before {
        content: ''; position: absolute; top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }
    .btn-save:hover::before { left: 100%; }
    .btn-save:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(185,28,28,0.35); }
</style>

@php
    $freshUser = Auth::user()->fresh();
@endphp

<div class="min-h-screen m-0 p-0">

    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-20 h-20 bg-white opacity-10 rounded-full pulse-glow"></div>
        <div class="absolute bottom-40 right-20 w-16 h-16 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay:0.5s"></div>
        <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay:1s"></div>
        <div class="absolute bg-gradient-radial w-full h-full"></div>
    </div>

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
                    <p class="font-semibold text-gray-800">{{ $freshUser->name }}</p>
                </div>

                <div id="headerAvatar"
                     class="w-10 h-10 bg-[#fee2e2] rounded-full flex items-center justify-center border-2 border-[#b91c1c] shadow-md pulse-glow">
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
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-hospital text-lg"></i> Hospitals
                </a>
                <a href="{{ route('account.settings') }}"
                   class="nav-item nav-active px-6 py-3 font-semibold rounded-full transition-all duration-300 flex items-center gap-2">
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

    <div class="max-w-4xl mx-auto px-6 py-10 relative z-10">

        <div class="text-center mb-10 slide-up">
            <h2 class="text-4xl font-bold text-[#b91c1c] mb-2"><i class="fas fa-user-cog mr-2"></i>Account Settings</h2>
            <p class="text-gray-600">Manage your profile and security preferences.</p>
        </div>

        <div class="settings-card rounded-2xl shadow-lg p-8 mb-8 slide-up">
            <div class="flex flex-col md:flex-row items-center gap-8">
                <div class="w-28 h-28 bg-[#fee2e2] rounded-full flex items-center justify-center border-4 border-[#b91c1c] shadow-lg pulse-glow">
                    <i class="fas fa-user-md text-[#b91c1c] text-4xl"></i>
                </div>
                <div class="text-center md:text-left">
                    <h3 class="text-2xl font-bold text-gray-800 mb-1">{{ $freshUser->name }}</h3>
                    <p class="text-gray-500 flex items-center justify-center md:justify-start gap-2 mb-2">
                        <i class="fas fa-envelope text-[#b91c1c]"></i> {{ $freshUser->email }}
                    </p>
                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-gradient-to-r from-[#b91c1c] to-[#991b1b] text-white rounded-full text-sm font-semibold">
                        <i class="fas fa-shield-alt"></i> {{ ucfirst($freshUser->role) }}
                    </span>
                    <p class="text-xs text-gray-400 mt-3">
                        <i class="fas fa-info-circle mr-1"></i> Member since {{ $freshUser->created_at->format('F Y') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="flex border-b border-red-100 mb-8 slide-up">
            <button id="tabProfile" onclick="switchTab('profile')"
                class="tab-btn active px-6 py-3 text-base font-semibold flex items-center gap-2">
                <i class="fas fa-user-edit"></i> Profile Information
            </button>
            <button id="tabPassword" onclick="switchTab('password')"
                class="tab-btn px-6 py-3 text-base font-semibold flex items-center gap-2">
                <i class="fas fa-lock"></i> Change Password
            </button>
        </div>

        <div id="sectionProfile" class="settings-card-plain rounded-2xl shadow-lg p-8 mb-8 slide-up">
            <h3 class="text-lg font-bold text-[#b91c1c] mb-6 flex items-center gap-2">
                <i class="fas fa-user-edit"></i> Edit Profile Information
            </h3>

            @if(session('success'))
                <div class="bg-green-100 border border-green-300 text-green-800 rounded-xl p-4 mb-6 flex items-center gap-2">
                    <i class="fas fa-check-circle text-green-500 text-lg"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6">
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('account.update') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                            <i class="fas fa-signature text-[#b91c1c]"></i> Full Name
                        </label>
                        <input type="text" name="name" value="{{ old('name', $freshUser->name) }}"
                            class="w-full input-field rounded-xl px-4 py-3 text-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                            <i class="fas fa-envelope text-[#b91c1c]"></i> Email Address
                        </label>
                        <input type="email" name="email" value="{{ old('email', $freshUser->email) }}"
                            class="w-full input-field rounded-xl px-4 py-3 text-sm" required>
                    </div>
                </div>

                <button type="submit" class="btn-save text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 shadow-md">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </form>
        </div>

        <div id="sectionPassword" class="settings-card-plain rounded-2xl shadow-lg p-8 mb-8 hidden slide-up">
            <h3 class="text-lg font-bold text-[#b91c1c] mb-6 flex items-center gap-2">
                <i class="fas fa-lock"></i> Change Password
            </h3>

            @if(session('password_success'))
                <div class="bg-green-100 border border-green-300 text-green-800 rounded-xl p-4 mb-6 flex items-center gap-2">
                    <i class="fas fa-check-circle text-green-500 text-lg"></i> {{ session('password_success') }}
                </div>
            @endif

            <form action="{{ route('account.password') }}" method="POST">
                @csrf
                <div class="space-y-5">
                    @foreach([
                        ['current_password', 'Current Password', 'fas fa-key'],
                        ['new_password', 'New Password', 'fas fa-lock'],
                        ['new_password_confirmation', 'Confirm New Password', 'fas fa-lock'],
                    ] as [$fieldName, $label, $icon])
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                            <i class="{{ $icon }} text-[#b91c1c]"></i> {{ $label }}
                        </label>
                        <div class="relative">
                            <input type="password" name="{{ $fieldName }}"
                                class="w-full input-field rounded-xl px-4 py-3 pr-12 text-sm" required>
                            <button type="button"
                                class="toggle-pw absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#b91c1c] transition">
                                <i class="fas fa-eye-slash"></i>
                            </button>
                        </div>
                    </div>
                    @endforeach
                    <div class="pt-2">
                        <button type="submit" class="btn-save text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 shadow-md">
                            <i class="fas fa-sync-alt"></i> Update Password
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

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

<script>
function switchTab(tab) {
    const isProfile = tab === 'profile';
    document.getElementById('sectionProfile').classList.toggle('hidden', !isProfile);
    document.getElementById('sectionPassword').classList.toggle('hidden', isProfile);
    document.getElementById('tabProfile').classList.toggle('active', isProfile);
    document.getElementById('tabPassword').classList.toggle('active', !isProfile);
}

document.querySelectorAll('.toggle-pw').forEach(btn => {
    btn.addEventListener('click', function () {
        const input = this.previousElementSibling;
        const icon  = this.querySelector('i');
        input.type = input.type === 'password' ? 'text' : 'password';
        icon.classList.toggle('fa-eye-slash', input.type === 'password');
        icon.classList.toggle('fa-eye', input.type === 'text');
    });
});

document.addEventListener('DOMContentLoaded', function () {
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

    const btn = document.getElementById('healthNotifBtn');
    const box = document.getElementById('healthNotifBox');
    if (btn && box) {
        btn.addEventListener('click', e => { e.stopPropagation(); box.classList.toggle('hidden'); });
        document.addEventListener('click', e => {
            if (!box.contains(e.target) && !btn.contains(e.target)) box.classList.add('hidden');
        });
    }

    @if(session('password_success') || $errors->has('current_password') || $errors->has('new_password'))
        switchTab('password');
    @endif

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') document.getElementById('healthNotifBox')?.classList.add('hidden');
    });
});
</script>
@endsection