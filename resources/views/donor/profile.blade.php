@extends('layouts.app')

@section('title', 'My Profile')

@push('styles')
<style>
    nav.bg-red-600 {
        display: none !important;
    }
</style>
@endpush

@section('content')
@php
  $user = Auth::user();
  $donor = \App\Models\Donor::where('user_id', $user->id)->first()
      ?? \App\Models\Donor::where('email', $user->email)->first();
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(to bottom, #fecaca, #fee2e2, #fef2f2);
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

    .hover-scale {
        transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
    }
    
    .hover-scale:hover {
        transform: translateY(-5px) scale(1.02);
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

    .glass {
        background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.7) 100%);
        backdrop-filter: saturate(160%) blur(12px);
        -webkit-backdrop-filter: saturate(160%) blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.5);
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

    .input-field {
        transition: all 0.3s ease;
    }

    .input-field:focus {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(185, 28, 28, 0.15);
    }

    .btn-primary {
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .btn-primary::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .btn-primary:active::after {
        width: 300px;
        height: 300px;
    }

    .notif-box {
        width: 360px;
        max-width: 90vw;
    }

    .profile-card {
        background: linear-gradient(135deg, #fff 0%, #fee2e2 100%);
        transition: all 0.3s ease;
    }

    .profile-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(185, 28, 28, 0.2);
    }

    .avatar-container {
        position: relative;
    }

    .avatar-container::after {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        background: linear-gradient(45deg, #b91c1c, #991b1b, #b91c1c);
        z-index: -1;
        animation: rotateBorder 3s linear infinite;
    }

    @keyframes rotateBorder {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .badge-glow {
        animation: badgePulse 2s infinite;
    }

    @keyframes badgePulse {
        0%, 100% { box-shadow: 0 0 5px rgba(185, 28, 28, 0.5); }
        50% { box-shadow: 0 0 20px rgba(185, 28, 28, 0.8); }
    }
</style>

<div class="min-h-screen custom-cursor">
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-[#b91c1c] flex items-center justify-center rounded-full pulse-glow">
                    <img src="{{ asset('gallery/character.png') }}" alt="B.A.S.I.C Logo" class="h-8 w-8 object-contain">
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-[#b91c1c]">B.A.S.I.C</h1>
                    <p class="text-sm text-gray-600">Blood Management System</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="hidden md:block text-right">
                    <p class="text-sm text-gray-600">Welcome back,</p>
                    <p class="font-semibold text-gray-800">{{ $user->name ?? 'Donor' }}</p>
                </div>
                
                <div class="w-10 h-10 bg-[#fee2e2] rounded-full flex items-center justify-center border-2 border-[#b91c1c] shadow-md pulse-glow">
                    <i class="fas fa-user-md text-[#b91c1c] text-lg"></i>
                </div>

                <div class="relative">
                    <button id="donorNotifBtn" type="button"
                        class="relative w-11 h-11 rounded-full bg-white border-2 border-[#b91c1c] text-[#b91c1c] flex items-center justify-center shadow-md hover:bg-red-50 transition">
                        <i class="fas fa-bell text-lg"></i>
                        @if(($criticalCount ?? 0) > 0)
                            <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold min-w-[18px] h-[18px] px-1 rounded-full flex items-center justify-center leading-none">{{ $criticalCount }}</span>
                        @endif
                    </button>

                    <div id="donorNotifBox"
                        class="notif-box hidden absolute right-0 top-full mt-3 bg-white rounded-2xl shadow-2xl border border-red-100 z-50 overflow-hidden" style="width: 360px; max-width: 90vw;">
                        
                        <div class="px-4 py-4 bg-gradient-to-r from-[#b91c1c] to-[#991b1b] text-white">
                            <h3 class="font-bold text-lg">Blood Alerts</h3>
                            <p class="text-sm text-red-100">@if(!empty($donorBloodType))Compatible for your blood type: <strong>{{ $donorBloodType }}</strong>@else Compatible blood alerts @endif</p>
                        </div>

                        <div class="max-h-[400px] overflow-y-auto">
                            @if(($criticalCount ?? 0) > 0)
                                @foreach($criticalInventories as $alert)
                                    <div class="p-4 border-b hover:bg-red-50 transition">
                                        <p class="text-red-600 font-semibold">🚨 {{ $alert->blood_type }} blood critically low</p>
                                        <p class="text-sm text-gray-700 mt-1">{{ $alert->hospital_name }}</p>
                                        <p class="text-xs text-gray-500 mt-1">Available units: {{ $alert->units_available }}</p>
                                    </div>
                                @endforeach
                                <div class="p-4 bg-gray-50">
                                    <a href="{{ route('hospitals.centers') }}"
                                       class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-gradient-to-r from-[#b91c1c] to-[#991b1b] text-white rounded-xl font-semibold hover:shadow-xl transition-all duration-300">
                                        <i class="fas fa-location-dot"></i>
                                        Find Donation Center
                                    </a>
                                </div>
                            @else
                                <div class="p-4 text-sm text-gray-500">
                                    No compatible critical blood alerts right now.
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

    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-20 h-20 bg-white opacity-10 rounded-full pulse-glow"></div>
        <div class="absolute bottom-40 right-20 w-16 h-16 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 0.5s;"></div>
        <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 1s;"></div>
        <div class="absolute bg-gradient-radial w-full h-full"></div>
    </div>

    <nav class="bg-[#b91c1c] shadow-2xl relative z-10">
        <div class="px-6">
            <div class="flex justify-center space-x-8 py-6">
                <a href="{{ route('donor.dashboard') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-tachometer-alt text-lg"></i>
                    Dashboard
                </a>
                <a href="{{ route('donor.rewards') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-gift text-lg"></i>
                    Rewards
                </a>
                <a href="{{ route('donor.history') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-history text-lg"></i>
                    History
                </a>
                <a href="{{ route('donor.schedule') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-calendar-plus text-lg"></i>
                    Donation Schedule
                </a>
                <a href="{{ route('donor.profile') }}"
                   class="nav-item px-6 py-3 bg-white text-[#b91c1c] font-semibold rounded-full transition-all duration-300 flex items-center gap-2 shadow-lg">
                    <i class="fas fa-user-circle text-lg"></i>
                    Profile
                </a>
                <a href="{{ route('donor.inbox') }}" 
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2 relative">
                    <i class="fas fa-inbox text-lg"></i>
                    Inbox
                    @if(($inboxCount ?? 0) > 0)
                        <span class="absolute -top-2 -right-2 bg-yellow-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">!</span>
                    @endif
                </a>
            </div>
        </div>
    </nav>

    <div class="relative z-10 w-full">
        <div class="px-6 pt-4 slide-up">
            <div class="flex items-center gap-2 text-sm text-gray-600">
                <a href="{{ route('donor.dashboard') }}" class="hover:text-[#b91c1c] transition-colors">
                    <i class="fas fa-home"></i> Home
                </a>
                <span>›</span>
                <span class="text-gray-900 font-medium">Profile Settings</span>
            </div>
        </div>

        <div class="text-center mb-6 slide-up px-6" style="animation-delay: 0.1s;">
            <h1 class="text-4xl md:text-5xl font-bold text-[#b91c1c] mb-3 drop-shadow-lg flex items-center justify-center gap-3">
                <i class="fas fa-user-gear"></i> Account Settings
            </h1>
            <p class="text-lg text-gray-700">Manage your profile and security preferences</p>
        </div>

        <section class="mb-4 profile-card glass-strong shadow-2xl border p-4 md:p-6 slide-up" style="animation-delay: 0.2s;">
            <div class="flex flex-col md:flex-row items-center gap-4">
                <div class="avatar-container">
                    <div class="w-20 h-20 md:w-24 md:h-24 rounded-full overflow-hidden ring-4 ring-[#b91c1c] shadow-xl bg-white flex items-center justify-center">
                        <i class="fas fa-user-md text-[#b91c1c] text-4xl"></i>
                    </div>
                </div>
                <div class="flex-1 text-center md:text-left">
                    <div class="flex items-center justify-center md:justify-start gap-2 flex-wrap mb-1">
                        <h2 class="text-xl md:text-2xl font-bold text-[#b91c1c]">{{ $user->name }}</h2>
                        <span class="badge-glow inline-flex items-center px-4 py-2 text-xs font-bold rounded-full text-white bg-red-600 shadow-lg">
                            <i class="fas fa-id-badge mr-1.5 text-lg"></i> Verified Member
                        </span>
                    </div>
                    <div class="flex flex-col md:flex-row items-center justify-center md:justify-start gap-2 text-xs md:text-sm text-[#333333]">
                        <span class="inline-flex items-center gap-1 bg-white/80 px-3 py-1 rounded-full shadow-sm">
                            <i class="far fa-envelope text-[#b91c1c]"></i> 
                            <span class="font-medium hidden sm:inline">{{ $user->email }}</span>
                        </span>
                        <span class="inline-flex items-center gap-1 bg-white/80 px-3 py-1 rounded-full shadow-sm">
                            <i class="fas fa-check-circle text-green-600"></i> 
                            <span class="font-medium">Active</span>
                        </span>
                    </div>
                </div>
            </div>
        </section>

        @if(session('success'))
            <div class="px-6 mb-4">
                <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-xl">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="px-6 mb-4">
                <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-xl">
                    <ul class="list-disc ml-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="glass-strong shadow-2xl border p-4 md:p-6 slide-up hover-scale" style="animation-delay: 0.4s;">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-user-pen text-[#b91c1c]"></i> Edit Profile
                </h3>
                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">
                    <i class="fas fa-shield-alt mr-1"></i> Secure
                </span>
            </div>

            <form action="{{ route('account.update') }}" method="POST" id="profileForm" class="profile-update-form">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="slide-up" style="animation-delay: 0.5s;">
                        <label class="block text-xs font-semibold text-[#333333] mb-1 flex items-center gap-2">
                            <i class="fas fa-user text-[#b91c1c]"></i> Full Name
                        </label>
                        <input type="text" 
                               name="name"
                               value="{{ old('name', $user->name ?? '') }}" 
                               class="input-field w-full border border-gray-300 rounded-lg p-2 text-sm focus:ring-2 focus:ring-[#b91c1c] focus:border-[#b91c1c] bg-white shadow-sm"
                               required>
                    </div>

                    <div class="slide-up" style="animation-delay: 0.6s;">
                        <label class="block text-xs font-semibold text-[#333333] mb-1 flex items-center gap-2">
                            <i class="fas fa-envelope text-[#b91c1c]"></i> Email Address
                        </label>
                        <input type="email" 
                               name="email"
                               value="{{ old('email', $user->email ?? '') }}" 
                               class="input-field w-full border border-gray-300 rounded-lg p-2 text-sm focus:ring-2 focus:ring-[#b91c1c] focus:border-[#b91c1c] bg-white shadow-sm"
                               required>
                    </div>

                    <div class="slide-up" style="animation-delay: 0.7s;">
                        <label class="block text-xs font-semibold text-[#333333] mb-1 flex items-center gap-2">
                            <i class="fas fa-tint text-[#b91c1c]"></i> Blood Type
                        </label>
                        <input type="text"
                               value="{{ $donor->blood_type ?? '' }}"
                               disabled
                               class="input-field w-full border border-gray-300 rounded-lg p-2 text-sm bg-gray-100 shadow-sm">
                    </div>

                    <div class="slide-up" style="animation-delay: 0.8s;">
                        <label class="block text-xs font-semibold text-[#333333] mb-1 flex items-center gap-2">
                            <i class="fas fa-phone text-[#b91c1c]"></i> Contact Number
                        </label>
                        <input type="text" 
                               value="{{ $donor->contact_number ?? '' }}"
                               disabled
                               class="input-field w-full border border-gray-300 rounded-lg p-2 text-sm bg-gray-100 shadow-sm">
                    </div>

                    <div class="md:col-span-2 slide-up" style="animation-delay: 0.9s;">
                        <label class="block text-xs font-semibold text-[#333333] mb-1 flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-[#b91c1c]"></i> Address
                        </label>
                        <textarea rows="2"
                                  disabled
                                  class="input-field w-full border border-gray-300 rounded-lg p-2 text-sm bg-gray-100 shadow-sm resize-none">{{ $donor->address ?? '' }}</textarea>
                    </div>
                </div>

                <div class="mt-4 flex flex-col sm:flex-row items-center justify-end gap-2 slide-up" style="animation-delay: 1.1s;">
                    <a href="{{ route('donor.dashboard') }}"
                       class="w-full sm:w-auto px-6 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-300 font-semibold inline-flex items-center justify-center gap-2">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" 
                            class="btn-primary w-full sm:w-auto px-6 py-2 text-sm bg-[#b91c1c] text-white rounded-lg hover:shadow-2xl transition-all duration-300 font-semibold inline-flex items-center justify-center gap-2">
                        <i class="fas fa-save"></i> Update
                    </button>
                </div>
            </form>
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
      <div class="text-sm text-gray-600">This website is for <span class="text-[#b91c1c] font-semibold"></span>thesis purposes only.</div>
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
document.addEventListener('DOMContentLoaded', function() {
    const slideUpElements = document.querySelectorAll('.slide-up');
    
    const slideUpObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, index * 50);
                slideUpObserver.unobserve(entry.target);
            }
        });
    });
    
    slideUpElements.forEach(element => slideUpObserver.observe(element));

    const profileForm = document.querySelector('.profile-update-form');
    
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            const name = this.querySelector('input[name="name"]').value.trim();
            const email = this.querySelector('input[name="email"]').value.trim();
            
            if (!name || !email) {
                e.preventDefault();
                alert('Please fill in all required fields');
                return false;
            }
        });
    }

    setupDonorNotif();
});

function setupDonorNotif() {
    const btn = document.getElementById('donorNotifBtn');
    const box = document.getElementById('donorNotifBox');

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
</script>

@endsection