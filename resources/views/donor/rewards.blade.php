@extends('layouts.app')

@section('title', 'Rewards')

@push('styles')
<style>
    /* Hide the default header from app.blade.php */
    nav.bg-red-600 {
        display: none !important;
    }
    
    /* Ensure proper body spacing */
    body {
        margin: 0;
        padding: 0;
        overflow-x: hidden;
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

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(2deg); }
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

    .notif-box {
        width: 360px;
        max-width: 90vw;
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

    .mascot-bounce {
        animation: mascotBounce 2s ease-in-out infinite;
    }

    @keyframes mascotBounce {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-15px) scale(1.05); }
    }

    .feature-card {
        background: linear-gradient(135deg, #ffffff 0%, #fee2e2 100%);
        transition: all 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);
    }

    .feature-card:hover {
        transform: translateY(-10px) rotateY(5deg);
        box-shadow: 0 20px 40px rgba(185, 28, 28, 0.3);
    }

    .badge-icon {
        animation: rotatePulse 3s ease-in-out infinite;
    }

    @keyframes rotatePulse {
        0%, 100% { transform: rotate(0deg) scale(1); }
        25% { transform: rotate(-5deg) scale(1.1); }
        75% { transform: rotate(5deg) scale(1.1); }
    }

    .hero-gradient {
        background: linear-gradient(135deg, #8B0000 0%, #b91c1c 25%, #ef4444 50%, #b91c1c 75%, #8B0000 100%);
        background-size: 200% 200%;
        animation: gradientShift 8s ease infinite;
    }

    @keyframes gradientShift {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    .shimmer {
        position: relative;
        overflow: hidden;
    }

    .shimmer::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        animation: shimmerEffect 3s infinite;
    }

    @keyframes shimmerEffect {
        0% { left: -100%; }
        100% { left: 100%; }
    }

    /* Fix for full-width sections */
    .full-width {
        width: 100vw;
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
    }

    /* Ensure content stays within bounds */
    .content-container {
        max-width: 100%;
        overflow-x: hidden;
    }
</style>

<div class="min-h-screen custom-cursor content-container">
    <!-- Custom Header -->
    <header class="bg-white shadow-md sticky top-0 z-50 full-width">
        <div class="w-full px-6 py-4 flex justify-between items-center">
            <!-- Logo Section -->
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-[#b91c1c] flex items-center justify-center rounded-full pulse-glow">
                    <img src="{{ asset('gallery/character.png') }}" alt="B.A.S.I.C Logo" class="h-8 w-8 object-contain">
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-[#b91c1c]">B.A.S.I.C</h1>
                    <p class="text-sm text-gray-600">Blood Management System</p>
                </div>
            </div>

            <!-- User Info and Logout -->
            <div class="flex items-center gap-4">
                <!-- Welcome Message -->
                <div class="hidden md:block text-right">
                    <p class="text-sm text-gray-600">Welcome back,</p>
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
                        <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold min-w-[18px] h-[18px] px-1 rounded-full flex items-center justify-center leading-none"></span>
                    </button>

                    <div id="donorNotifBox"
                        class="notif-box hidden absolute right-0 top-full mt-3 bg-white rounded-2xl shadow-2xl border border-red-100 z-50 overflow-hidden" style="width: 360px; max-width: 90vw;">
                        
                        <div class="px-4 py-4 bg-red-700 text-white">
                            <h3 class="font-bold text-lg text-white">Blood Alerts</h3>
                            <p class="text-sm text-red-100">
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

                                <div class="p-4 bg-red-50">
                                    <a href="{{ route('hospitals.centers') }}"
                                       class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-red-600 text-white rounded-xl font-bold hover:bg-red-700 hover:shadow-xl transition-all duration-300">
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

                <!-- Logout Button -->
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

    <!-- Animated Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute top-20 left-10 w-20 h-20 bg-white opacity-10 rounded-full pulse-glow"></div>
        <div class="absolute bottom-40 right-20 w-16 h-16 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 0.5s;"></div>
        <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 1s;"></div>
        <div class="absolute bg-gradient-radial w-full h-full"></div>
    </div>

    <!-- Enhanced Top Navigation Menu -->
    <nav class="bg-[#b91c1c] shadow-2xl relative z-10 full-width">
        <div class="w-full px-6">
            <div class="flex justify-center space-x-8 py-6">
                <a href="{{ route('donor.dashboard') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-tachometer-alt text-lg"></i>
                    Dashboard
                </a>
                <a href="{{ route('donor.rewards') }}"
                   class="nav-item px-6 py-3 bg-white text-[#b91c1c] font-semibold rounded-full transition-all duration-300 flex items-center gap-2 shadow-lg">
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

    <!-- Hero Section -->
    <section class="relative full-width overflow-hidden">
        <div class="absolute inset-0 hero-gradient"></div>
        <div class="absolute inset-0 bg-black/10"></div>

        <div class="relative max-w-7xl mx-auto px-6 py-16 md:py-24">
            <div class="flex flex-col md:flex-row items-center gap-10">
                <!-- Text Content -->
                <div class="text-white md:flex-1 text-center md:text-left slide-up">
                    <p class="uppercase tracking-widest text-white/80 text-xs md:text-sm font-semibold mb-3">
                        <i class="fas fa-award mr-2"></i>Rewards Program
                    </p>
                    <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mt-2 mb-4">
                        I'm Bloopy! <br> 
                        <span class="text-white/90">Come Save Lives</span> <br>
                        <span class="relative inline-block">
                            & Earn Rewards
                            <span class="absolute bottom-0 left-0 w-full h-3 bg-white/30 -z-10"></span>
                        </span>
                    </h1>
                    <p class="text-white/90 text-lg mt-6 md:max-w-xl leading-relaxed">
                        Meet Bloopy, your virtual pet! <br>
                        Donate blood, collect badges, and unlock exclusive rewards. Turn every drop into a milestone.
                    </p>

                   
                </div>

                <!-- Mascot Visual -->
                <div class="md:flex-1 flex justify-center slide-up" style="animation-delay: 0.2s;">
                    <div class="glass-strong rounded-3xl p-8 md:p-12 shadow-2xl hover-scale">
                        <img src="{{ asset('gallery/icneutral.gif') }}" 
                             alt="Bloopy the Blood Drop" 
                             class="w-48 md:w-64 drop-shadow-2xl mascot-bounce">
                        <p class="text-center mt-4 font-bold text-[#b91c1c] text-xl">Meet Bloopy!</p>
                    </div>
                </div>
            </div>
        </div>


    </section>

    <!-- Feature Highlights -->
    <section class="relative z-10 py-16">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12 slide-up">
                <h2 class="text-4xl font-bold text-[#b91c1c] mb-3">
                    <i class="fas fa-star mr-3"></i>How It Works
                </h2>
                <p class="text-gray-700 text-lg">Three simple steps to start earning rewards</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="feature-card glass-strong rounded-3xl shadow-2xl p-8 border-2 border-[#b91c1c]/20 slide-up" style="animation-delay: 0.1s;">
                    <div class="text-6xl mb-4 badge-icon">🏆</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <i class="fas fa-medal text-[#b91c1c]"></i>
                        Collect Badges
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Earn achievement badges for your 1st, 5th, 10th donations and beyond. Show off your dedication to saving lives!
                    </p>
                    <div class="mt-6 flex gap-2">
        
                    </div>
                </div>

                <div class="feature-card glass-strong rounded-3xl shadow-2xl p-8 border-2 border-[#b91c1c]/20 slide-up" style="animation-delay: 0.2s;">
                    <div class="text-6xl mb-4 badge-icon" style="animation-delay: 0.5s;">🎁</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <i class="fas fa-gift text-[#b91c1c]"></i>
                        Redeem Perks
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Exchange your points for exclusive partner goodies, merchandise, and special privileges. Your donations have value!
                    </p>
                   
                </div>

                <div class="feature-card glass-strong rounded-3xl shadow-2xl p-8 border-2 border-[#b91c1c]/20 slide-up" style="animation-delay: 0.3s;">
                    <div class="text-6xl mb-4 badge-icon" style="animation-delay: 1s;">🏅</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <i class="fas fa-trophy text-[#b91c1c]"></i>
                        Community Challenges
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Join blood drives with friends, complete challenges together!
                    </p>
                    
                </div>
            </div>
        </div>
    </section>

    <!-- Download App Banner -->
    <section class="relative z-10 full-width overflow-hidden">
        <div class="hero-gradient text-white relative">
            <div class="max-w-7xl mx-auto px-6 py-20 text-center">
                <div class="slide-up">
                    <div class="inline-block mb-6">
                        <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center mx-auto">
                            <i class="fas fa-mobile-alt text-6xl"></i>
                        </div>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-extrabold mb-6">
                        Download the App Version to Get Rewards
                    </h2>
                    <p class="text-white/90 text-lg mb-10 max-w-3xl mx-auto leading-relaxed">
                        Track your donations, unlock badges, and connect with other donors anywhere you go. Join thousands of life-savers on the go!
                    </p>
                    <a href="{{ asset('downloads/BASIC_app.apk') }}" download
                   class="shimmer inline-flex items-center gap-3 bg-white text-[#b91c1c] px-12 py-4 rounded-full font-bold text-lg shadow-2xl hover:bg-red-50 transition-all duration-300 hover-scale">
                    <i class="fas fa-download text-2xl"></i>
                    Download App Version Now
                </a>
                </div>
            </div>
        </div>
    </section>

   <!-- ===== FOOTER (unchanged) ===== -->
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

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Slide-up animation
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

        // Feature card 3D tilt effect
        const featureCards = document.querySelectorAll('.feature-card');
        featureCards.forEach(card => {
            card.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 10;
                const rotateY = (centerX - x) / 10;
                
                this.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-10px)`;
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = '';
            });
        });

        // Mascot interaction
        const mascot = document.querySelector('.mascot-bounce');
        if (mascot) {
            mascot.addEventListener('click', function() {
                this.style.animation = 'none';
                setTimeout(() => {
                    this.style.animation = '';
                    showNotification('Bloopy says: Thank you for saving lives! 💖', 'success');
                }, 100);
            });
        }

        // Badge icon rotation on hover
        const badgeIcons = document.querySelectorAll('.badge-icon');
        badgeIcons.forEach(icon => {
            icon.addEventListener('mouseenter', function() {
                this.style.animation = 'rotatePulse 0.5s ease-in-out';
            });
            
            icon.addEventListener('mouseleave', function() {
                this.style.animation = 'rotatePulse 3s ease-in-out infinite';
            });
        });

        // Download button interactions
        const downloadButtons = document.querySelectorAll('a[href*="rewards"], a[href="#"]');
        downloadButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.href.includes('#')) {
                    e.preventDefault();
                    showNotification('App coming soon! Stay tuned for updates! 🚀', 'info');
                }
                
                // Ripple effect
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.cssText = `
                    position: absolute;
                    width: ${size}px;
                    height: ${size}px;
                    left: ${x}px;
                    top: ${y}px;
                    background: rgba(255, 255, 255, 0.5);
                    border-radius: 50%;
                    transform: scale(0);
                    animation: ripple-effect 0.6s ease-out;
                    pointer-events: none;
                `;
                
                this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);
                setTimeout(() => ripple.remove(), 600);
            });
        });

        // Hover effects on feature cards
        const hoverScaleElements = document.querySelectorAll('.hover-scale');
        hoverScaleElements.forEach(element => {
            element.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.03)';
            });
            
            element.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Show notification helper
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            let bgColor = 'bg-green-500';
            let icon = 'fa-check-circle';
            
            if (type === 'info') {
                bgColor = 'bg-blue-500';
                icon = 'fa-info-circle';
            } else if (type === 'error') {
                bgColor = 'bg-red-500';
                icon = 'fa-exclamation-circle';
            }
            
            notification.className = `fixed top-20 right-6 ${bgColor} text-white px-6 py-3 rounded-xl shadow-2xl z-50 slide-up`;
            notification.innerHTML = `<i class="fas ${icon} mr-2"></i>${message}`;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateY(-20px)';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Scroll to top button
        const scrollToTop = document.createElement('button');
        scrollToTop.innerHTML = '<i class="fas fa-arrow-up"></i>';
        scrollToTop.className = 'fixed bottom-8 right-8 w-12 h-12 bg-[#b91c1c] text-white rounded-full shadow-2xl hover:bg-[#991b1b] transition-all duration-300 z-40 hidden pulse-glow';
        scrollToTop.style.transform = 'scale(0)';
        document.body.appendChild(scrollToTop);

        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                scrollToTop.classList.remove('hidden');
                scrollToTop.style.transform = 'scale(1)';
            } else {
                scrollToTop.style.transform = 'scale(0)';
                setTimeout(() => scrollToTop.classList.add('hidden'), 300);
            }
        });

        scrollToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Tag animations
        const tags = document.querySelectorAll('.rounded-full.text-xs');
        tags.forEach((tag, index) => {
            tag.style.opacity = '0';
            tag.style.transform = 'translateY(10px)';
            
            setTimeout(() => {
                tag.style.transition = 'all 0.4s ease-out';
                tag.style.opacity = '1';
                tag.style.transform = 'translateY(0)';
            }, 1000 + (index * 100));
        });

        // Easter egg: Konami code for special animation
        let konamiCode = [];
        const konamiSequence = [38, 38, 40, 40, 37, 39, 37, 39, 66, 65]; // ↑↑↓↓←→←→BA
        
        document.addEventListener('keydown', function(e) {
            konamiCode.push(e.keyCode);
            if (konamiCode.length > 10) konamiCode.shift();
            
            if (konamiCode.join(',') === konamiSequence.join(',')) {
                const mascot = document.querySelector('.mascot-bounce');
                if (mascot) {
                    mascot.style.animation = 'none';
                    mascot.style.transform = 'scale(2) rotate(360deg)';
                    showNotification('🎉 You found the secret! Bloopy is dancing!', 'success');
                    
                    setTimeout(() => {
                        mascot.style.transform = '';
                        mascot.style.animation = 'mascotBounce 2s ease-in-out infinite';
                    }, 2000);
                }
                konamiCode = [];
            }
        });

        // Setup notification button functionality
        setupDonorNotif();

        console.log('✅ Rewards page initialized successfully!');
        console.log('🩸 Bloopy is ready to help you save lives!');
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

    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes ripple-effect {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
    </script>
</div>

@endsection