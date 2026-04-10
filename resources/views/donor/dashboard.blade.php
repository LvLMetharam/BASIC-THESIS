@extends('layouts.app')

@section('title', 'Donor Dashboard')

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
    
    .card-hover {
        background: linear-gradient(135deg, #ffffff 0%, #fee2e2 100%);
        transition: all 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        position: relative;
        overflow: hidden;
    }
    
    .card-hover::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(185, 28, 28, 0.1), transparent);
        transition: left 0.5s;
    }
    
    .card-hover:hover::before {
        left: 100%;
    }
    
    .card-hover:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px rgba(185, 28, 28, 0.2);
    }
    
    .slideshow-container {
        position: relative;
        max-width: 100%;
        margin: auto;
        background: linear-gradient(135deg, #ffffff 0%, #fee2e2 100%);
        border-radius: 1.5rem;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(185, 28, 28, 0.15);
    }
    
    .slide {
        display: none;
        position: relative;
        text-align: center;
        padding: 2rem;
        background: linear-gradient(45deg, #fee2e2, #fecaca);
    }
    
    .slide.active {
        display: block;
        animation: slideIn 0.5s ease-in-out;
    }
    
    @keyframes slideIn {
        from { opacity: 0; transform: translateX(50px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    .slide img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 1rem;
        margin-bottom: 1rem;
    }
    
    .slide-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(185, 28, 28, 0.9);
        color: white;
        border: none;
        padding: 0.75rem 1rem;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 10;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .slide-nav:hover {
        background: #b91c1c;
        transform: translateY(-50%) scale(1.15);
    }
    
    .slide-prev {
        left: 1rem;
    }
    
    .slide-next {
        right: 1rem;
    }
    
    .slide-indicators {
        text-align: center;
        padding: 1.5rem;
        background: rgba(255, 255, 255, 0.95);
    }
    
    .indicator {
        display: inline-block;
        width: 14px;
        height: 14px;
        margin: 0 6px;
        background: #d1d5db;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .indicator.active {
        background: #b91c1c;
        transform: scale(1.3);
        box-shadow: 0 0 10px rgba(185, 28, 28, 0.5);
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
    
    .hero-section {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 50%, #fee2e2 100%);
        border-radius: 2rem;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, rgba(185, 28, 28, 0.1) 0%, transparent 70%);
        animation: floatHero 6s ease-in-out infinite;
    }

    @keyframes floatHero {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        33% { transform: translate(30px, -30px) rotate(120deg); }
        66% { transform: translate(-20px, 20px) rotate(240deg); }
    }

    .notif-box {
        width: 360px;
        max-width: 90vw;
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
                    <p class="text-sm text-gray-600">Donor Dashboard</p>
                </div>
            </div>

            <div class="flex items-center gap-4 relative">
                <div class="hidden md:block text-right">
                    <p class="text-sm text-gray-600">
                        @if(Auth::check() && Auth::user()->created_at && Auth::user()->created_at->isToday())
                            Welcome to B.A.S.I.C,
                        @else
                            Welcome back,
                        @endif
                    </p>
                    <p class="font-semibold text-gray-800">{{ Auth::user()->name ?? 'Donor' }}</p>
                </div>
                
              <div class="w-10 h-10 bg-[#fee2e2] rounded-full flex items-center justify-center border-2 border-[#b91c1c] shadow-md pulse-glow">
    <i class="fas fa-user-md text-[#b91c1c] text-lg"></i>
</div>

                <!-- Notification Bell -->
                <div class="relative">
                    <button id="donorNotifBtn" type="button"
                        class="relative w-11 h-11 rounded-full bg-white border-2 border-[#b91c1c] text-[#b91c1c] flex items-center justify-center shadow-md hover:bg-red-50 transition">
                        <i class="fas fa-bell text-lg"></i>

                        @if(($criticalCount ?? 0) > 0)
                            <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold min-w-[18px] h-[18px] px-1 rounded-full flex items-center justify-center leading-none">
                                {{ $criticalCount }}
                            </span>
                        @endif
                    </button>

                    <div id="donorNotifBox"
                        class="notif-box hidden absolute right-0 top-full mt-3 bg-white rounded-2xl shadow-2xl border border-red-100 z-50 overflow-hidden">
                        
                        <div class="px-4 py-4 bg-gradient-to-r from-[#b91c1c] to-[#991b1b] text-white">
                            <h3 class="font-bold text-lg">Blood Alerts</h3>
                            <p class="text-sm text-red-600">
                                @if(!empty($donorBloodType))
                                    Compatible for your blood type: <strong>{{ $donorBloodType }}</strong>
                                @else
                                    Compatible blood alerts
                                @endif
                            </p>
                        </div>

                        <div class="max-h-[400px] overflow-y-auto">
                            @if(($criticalCount ?? 0) > 0)
                                @foreach($criticalInventories as $alert)
                                    <div class="p-4 border-b hover:bg-red-50 transition">
                                        <p class="text-red-600 font-semibold">
                                            🚨 {{ $alert->blood_type }} blood critically low
                                        </p>
                                        <p class="text-sm text-gray-700 mt-1">
                                            {{ $alert->hospital_name }}
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            Available units: {{ $alert->units_available }}
                                        </p>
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

    <nav class="bg-[#b91c1c] shadow-2xl relative z-10 w-screen -ml-0">
        <div class="w-full px-6 max-w-none">
            <div class="flex justify-center space-x-8 py-6">
                <a href="{{ route('donor.dashboard') }}"
                   class="nav-item px-6 py-3 bg-white text-[#b91c1c] font-semibold rounded-full transition-all duration-300 flex items-center gap-2 shadow-lg">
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
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-user-circle text-lg"></i>
                    Profile
                </a>
                <a href="{{ route('donor.inbox') }}" 
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2 relative">
                    <i class="fas fa-inbox text-lg"></i>
                    Inbox
                    <span class="absolute -top-2 -right-2 bg-yellow-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">!</span>
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-8 relative z-10">

        <div class="mb-12 slide-up" style="animation-delay: 0.1s;">
            <h3 class="text-3xl font-bold text-[#b91c1c] mb-6 text-center flex items-center justify-center gap-3">
                <i class="fas fa-lightbulb"></i>
                Health Tips & Awareness
            </h3>
            
            <div class="slideshow-container">
                <div class="slide active">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                        <div>
                            <img src="{{ asset('gallery/poster1.png') }}" alt="Stay Hydrated" class="rounded-2xl shadow-lg">
                        </div>
                        <div class="text-left">
                            <h4 class="text-2xl font-bold text-[#b91c1c] mb-4 flex items-center gap-2">
                                <i class="fas fa-glass-water"></i>
                                Stay Hydrated Before Donating
                            </h4>
                            <p class="text-gray-700 mb-6 text-lg leading-relaxed">
                                Drink plenty of water 24-48 hours before your donation. This helps maintain good blood flow and makes the donation process easier.
                            </p>
                            <div class="flex items-center gap-3 text-sm bg-blue-50 text-blue-700 px-4 py-3 rounded-xl">
                                <i class="fas fa-info-circle text-xl"></i>
                                <span class="font-semibold">Recommended: 16-20 glasses of water</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="slide">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                        <div>
                            <img src="{{ asset('gallery/poster2.png') }}" alt="Iron Rich Foods" class="rounded-2xl shadow-lg">
                        </div>
                        <div class="text-left">
                            <h4 class="text-2xl font-bold text-[#b91c1c] mb-4 flex items-center gap-2">
                                <i class="fas fa-apple-alt"></i>
                                Eat Iron-Rich Foods
                            </h4>
                            <p class="text-gray-700 mb-6 text-lg leading-relaxed">
                                Include spinach, red meat, beans, and fortified cereals in your diet. Iron helps your body produce healthy red blood cells.
                            </p>
                            <div class="flex items-center gap-3 text-sm bg-green-50 text-green-700 px-4 py-3 rounded-xl">
                                <i class="fas fa-leaf text-xl"></i>
                                <span class="font-semibold">Best sources: Spinach, lean beef, lentils</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="slide">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                        <div>
                            <img src="{{ asset('gallery/poster3.png') }}" alt="Regular Check-ups" class="rounded-2xl shadow-lg">
                        </div>
                        <div class="text-left">
                            <h4 class="text-2xl font-bold text-[#b91c1c] mb-4 flex items-center gap-2">
                                <i class="fas fa-user-md"></i>
                                Get Regular Health Check-ups
                            </h4>
                            <p class="text-gray-700 mb-6 text-lg leading-relaxed">
                                Regular health screenings ensure you're healthy enough to donate and help maintain your overall wellbeing.
                            </p>
                            <div class="flex items-center gap-3 text-sm bg-purple-50 text-purple-700 px-4 py-3 rounded-xl">
                                <i class="fas fa-stethoscope text-xl"></i>
                                <span class="font-semibold">Schedule: Every 6 months</span>
                            </div>
                        </div>
                    </div>
                </div>

                <button class="slide-nav slide-prev" onclick="changeSlide(-1)">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="slide-nav slide-next" onclick="changeSlide(1)">
                    <i class="fas fa-chevron-right"></i>
                </button>

                <div class="slide-indicators">
                    <span class="indicator active" onclick="currentSlide(1)"></span>
                    <span class="indicator" onclick="currentSlide(2)"></span>
                    <span class="indicator" onclick="currentSlide(3)"></span>
                </div>
            </div>
        </div>

        <div class="card-hover glass-strong rounded-3xl shadow-2xl p-10 text-center slide-up hover-scale" style="animation-delay: 0.2s;">
            <div class="mb-8">
                <div class="w-24 h-24 bg-gradient-to-r from-[#b91c1c] to-[#991b1b] rounded-full flex items-center justify-center mx-auto mb-6 pulse-glow">
                    <i class="fas fa-heart text-[#ff6b6b] text-4xl"></i>
                </div>
                <h3 class="text-3xl font-bold text-[#b91c1c] mb-6">Your Impact Story</h3>
                <p class="text-lg text-gray-700 max-w-3xl mx-auto leading-relaxed">
                    Thanks to donors like you, we have saved countless lives this year. 
                    Every drop of blood you donate goes directly to patients in need at local hospitals.
                </p>
            </div>
            
            <div class="flex justify-center gap-6 flex-wrap mt-8">
                <a href="{{ route('donor.history') }}" 
                   class="inline-flex items-center gap-3 px-8 py-4 bg-white border-2 border-[#b91c1c] text-[#b91c1c] rounded-full font-semibold hover:bg-[#b91c1c] hover:text-white transition-all duration-300 hover-scale">
                    <i class="fas fa-history"></i>
                    View Your History
                </a>
                <a href="{{ route('donor.rewards') }}" 
                   class="inline-flex items-center gap-3 px-8 py-4 bg-white border-2 border-[#b91c1c] text-[#b91c1c] rounded-full font-semibold hover:bg-[#b91c1c] hover:text-white transition-all duration-300 hover-scale">
                    <i class="fas fa-gift"></i>
                    Check Rewards
                </a>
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
    let currentSlideIndex = 0;
    let slides = [];
    let indicators = [];

    document.addEventListener('DOMContentLoaded', function() {
        slides = document.querySelectorAll('.slide');
        indicators = document.querySelectorAll('.indicator');

        startSlideshow();
        setupAnimations();
        setupDonorNotif();
    });

    function changeSlide(direction) {
        if (!slides.length || !indicators.length) return;

        slides[currentSlideIndex].classList.remove('active');
        indicators[currentSlideIndex].classList.remove('active');
        
        currentSlideIndex += direction;
        
        if (currentSlideIndex >= slides.length) {
            currentSlideIndex = 0;
        } else if (currentSlideIndex < 0) {
            currentSlideIndex = slides.length - 1;
        }
        
        slides[currentSlideIndex].classList.add('active');
        indicators[currentSlideIndex].classList.add('active');
    }

    function currentSlide(index) {
        if (!slides.length || !indicators.length) return;

        slides[currentSlideIndex].classList.remove('active');
        indicators[currentSlideIndex].classList.remove('active');
        
        currentSlideIndex = index - 1;
        
        slides[currentSlideIndex].classList.add('active');
        indicators[currentSlideIndex].classList.add('active');
    }

    function startSlideshow() {
        setInterval(() => {
            changeSlide(1);
        }, 8000);
    }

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

        const navLinks = document.querySelectorAll('.nav-item');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (!this.classList.contains('bg-white')) {
                    const loader = document.createElement('div');
                    loader.className = 'fixed inset-0 bg-black/20 backdrop-blur-sm z-50 flex items-center justify-center';
                    loader.innerHTML = '<div class="glass-strong rounded-2xl p-8"><i class="fas fa-spinner fa-spin text-4xl text-[#b91c1c]"></i></div>';
                    document.body.appendChild(loader);
                }
            });
        });
    }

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

    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
            changeSlide(-1);
        } else if (e.key === 'ArrowRight') {
            changeSlide(1);
        } else if (e.key === 'Escape') {
            const box = document.getElementById('donorNotifBox');
            if (box) box.classList.add('hidden');
        }
    });

    console.log('✅ Donor Dashboard initialized successfully!');
</script>
@endsection