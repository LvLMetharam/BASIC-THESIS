@extends('layouts.app')

@section('title', 'Donor Dashboard')

@push('styles')
<style>
    /* Hide the default header from app.blade.php */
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
        background: linear-gradient(135deg, #fecaca 0%, #fee2e2 50%, #fef2f2 100%);
        min-height: 100vh;
    }
    
    .pulse-glow {
        animation: pulse-glow 2s infinite;
    }
    
    @keyframes pulse-glow {
        0% { box-shadow: 0 0 5px rgba(185, 28, 28, 0.3); }
        50% { box-shadow: 0 0 20px rgba(185, 28, 28, 0.6), 0 0 30px rgba(185, 28, 28, 0.4); }
        100% { box-shadow: 0 0 5px rgba(185, 28, 28, 0.3); }
    }
    
    .card-hover {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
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
    
    .back-btn {
        transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
    }
    
    .back-btn:hover {
        transform: translateX(-5px) scale(1.05);
    }
    
    .slideshow-container {
        position: relative;
        max-width: 100%;
        margin: auto;
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 1rem;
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
        border-radius: 0.5rem;
        margin-bottom: 1rem;
    }
    
    .slide-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(185, 28, 28, 0.8);
        color: white;
        border: none;
        padding: 0.75rem;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 10;
    }
    
    .slide-nav:hover {
        background: rgba(185, 28, 28, 1);
        transform: translateY(-50%) scale(1.1);
    }
    
    .slide-prev {
        left: 1rem;
    }
    
    .slide-next {
        right: 1rem;
    }
    
    .slide-indicators {
        text-align: center;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.9);
    }
    
    .indicator {
        display: inline-block;
        width: 12px;
        height: 12px;
        margin: 0 4px;
        background: #d1d5db;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .indicator.active {
        background: #b91c1c;
        transform: scale(1.2);
    }
    
    .bg-gradient-radial {
        background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 70%);
    }
    
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1000;
        transform: translateX(400px);
        transition: transform 0.3s ease-out;
    }
    
    .notification.show {
        transform: translateX(0);
    }
    
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,0.3);
        transform: scale(0);
        animation: ripple-animation 0.6s linear;
        pointer-events: none;
    }
    
    @keyframes ripple-animation {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    .stats-counter {
        font-size: 2.5rem;
        font-weight: bold;
        color: #b91c1c;
        transition: all 0.3s ease;
    }
    
    .donation-badge {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        animation: badgePulse 2s infinite;
    }
    
    @keyframes badgePulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
</style>

<div class="min-h-screen">
    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-20 h-20 bg-white opacity-10 rounded-full pulse-glow"></div>
        <div class="absolute bottom-40 right-20 w-16 h-16 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 0.5s;"></div>
        <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 1s;"></div>
        <div class="absolute bg-gradient-radial w-full h-full"></div>
    </div>

    <!-- Enhanced Header -->
    <header class="w-full bg-white shadow-lg sticky top-0 z-50">
        <div class="w-full px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo and Navigation -->
                <div class="flex items-center gap-4">
                    <!-- Back Button -->
                    <button onclick="goBack()" class="back-btn flex items-center gap-2 px-4 py-2 text-[#b91c1c] hover:bg-[#fee2e2] rounded-full transition-all">
                        <i class="fas fa-arrow-left text-lg"></i>
                        <span class="hidden sm:inline">Back</span>
                    </button>
                    
                    <!-- Logo -->
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-[#b91c1c] flex items-center justify-center rounded-full pulse-glow">
                            <i class="fas fa-tint text-white text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-[#b91c1c]">PulsePoint</h1>
                            <p class="text-sm text-gray-600">Donor Dashboard</p>
                        </div>
                    </div>
                </div>

                <!-- User Info and Actions -->
                <div class="flex items-center gap-4">
                    <!-- Welcome Message -->
                    <div class="hidden md:block text-right">
                        <p class="text-sm text-gray-600">Welcome back,</p>
                        <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                    </div>
                    
                    <!-- User Avatar -->
                    <div class="w-10 h-10 bg-[#fee2e2] rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-[#b91c1c]"></i>
                    </div>

                    <!-- Logout Button -->
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" 
                                class="flex items-center gap-2 px-4 py-2 bg-[#b91c1c] text-white rounded-full hover:bg-[#991b1b] transition-all duration-300 hover:shadow-lg"
                                onclick="return confirm('Are you sure you want to logout?')">
                            <i class="fas fa-sign-out-alt"></i>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-6 py-8 relative z-10">
        <!-- Page Title with Hero Section -->
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-[#b91c1c] mb-4">
                <i class="fas fa-heart mr-3"></i>
                Thank You for Being a Hero!
            </h2>
            <p class="text-xl text-gray-700 max-w-3xl mx-auto">
                Your blood donations make a real difference. Every drop counts towards saving lives in our community.
            </p>
            
            <!-- Donation Impact Stats -->
            <div class="flex justify-center gap-6 mt-8 flex-wrap">
                <div class="card-hover rounded-xl p-6 shadow-lg">
                    <div class="stats-counter" id="livesCounter">15</div>
                    <div class="text-sm text-gray-600">Lives Potentially Saved</div>
                </div>
                <div class="card-hover rounded-xl p-6 shadow-lg">
                    <div class="stats-counter text-green-600" id="donationsCounter">5</div>
                    <div class="text-sm text-gray-600">Total Donations</div>
                </div>
                <div class="card-hover rounded-xl p-6 shadow-lg">
                    <div class="stats-counter text-blue-600" id="daysCounter">90</div>
                    <div class="text-sm text-gray-600">Days Since Last</div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid (Centered two cards) -->
        <div class="flex justify-center mb-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 max-w-4xl w-full">
                <!-- Profile Card -->
                <div class="card-hover rounded-2xl shadow-lg p-6 relative">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-16 h-16 bg-gradient-to-r from-[#b91c1c] to-[#991b1b] rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">Your Profile</h3>
                            <p class="text-gray-600">Donor Information</p>
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-id-card text-[#b91c1c]"></i>
                            <div>
                                <span class="text-sm text-gray-600">Name</span>
                                <p class="font-semibold">{{ Auth::user()->name }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-envelope text-[#b91c1c]"></i>
                            <div>
                                <span class="text-sm text-gray-600">Email</span>
                                <p class="font-semibold">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-user-tag text-[#b91c1c]"></i>
                            <div>
                                <span class="text-sm text-gray-600">Role</span>
                                <span class="donation-badge px-3 py-1 text-white text-sm rounded-full">
                                    {{ ucfirst(Auth::user()->role) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <button id="editProfileBtn" 
                            class="w-full mt-6 px-4 py-3 bg-[#b91c1c] text-white rounded-xl hover:bg-[#991b1b] transition-all flex items-center justify-center gap-2 font-semibold">
                        <i class="fas fa-edit"></i>
                        Edit Profile
                    </button>
                </div>

                <!-- Donation History Card -->
                <div class="card-hover rounded-2xl shadow-lg p-6">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-history text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">Donation History</h3>
                            <p class="text-gray-600">Your contribution record</p>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-calendar-check text-green-600"></i>
                                    <div>
                                        <p class="font-semibold text-green-800">Last Donation</p>
                                        <p class="text-sm text-green-600">December 1, 2024</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-green-600">450ml</p>
                                    <p class="text-sm text-green-500">Type O+</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-trophy text-blue-600"></i>
                                    <div>
                                        <p class="font-semibold text-blue-800">Achievement</p>
                                        <p class="text-sm text-blue-600">5 Donations Milestone</p>
                                    </div>
                                </div>
                                <div class="text-3xl">🏆</div>
                            </div>
                        </div>
                    </div>
                    
                    <button id="viewHistoryBtn" 
                            class="w-full mt-4 px-4 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-all flex items-center justify-center gap-2 font-semibold">
                        <i class="fas fa-list"></i>
                        View Full History
                    </button>
                </div>
            </div>
        </div>

        <!-- Health Tips & Awareness Slideshow -->
        <div class="mb-12">
            <h3 class="text-2xl font-bold text-[#b91c1c] mb-6 text-center flex items-center justify-center gap-2">
                <i class="fas fa-lightbulb"></i>
                Health Tips & Awareness
            </h3>
            
            <div class="slideshow-container">
                <div class="slide active">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                        <div>
                            <img src="https://via.placeholder.com/400x200/fee2e2/b91c1c?text=Stay+Hydrated" alt="Stay Hydrated" class="rounded-lg">
                        </div>
                        <div class="text-left">
                            <h4 class="text-xl font-bold text-[#b91c1c] mb-3">Stay Hydrated Before Donating</h4>
                            <p class="text-gray-700 mb-4">Drink plenty of water 24-48 hours before your donation. This helps maintain good blood flow and makes the donation process easier.</p>
                            <div class="flex items-center gap-2 text-sm text-blue-600">
                                <i class="fas fa-info-circle"></i>
                                <span>Recommended: 16-20 glasses of water</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="slide">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                        <div>
                            <img src="https://via.placeholder.com/400x200/fee2e2/b91c1c?text=Eat+Iron+Rich+Foods" alt="Iron Rich Foods" class="rounded-lg">
                        </div>
                        <div class="text-left">
                            <h4 class="text-xl font-bold text-[#b91c1c] mb-3">Eat Iron-Rich Foods</h4>
                            <p class="text-gray-700 mb-4">Include spinach, red meat, beans, and fortified cereals in your diet. Iron helps your body produce healthy red blood cells.</p>
                            <div class="flex items-center gap-2 text-sm text-green-600">
                                <i class="fas fa-leaf"></i>
                                <span>Best sources: Spinach, lean beef, lentils</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="slide">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                        <div>
                            <img src="https://via.placeholder.com/400x200/fee2e2/b91c1c?text=Regular+Check-ups" alt="Regular Check-ups" class="rounded-lg">
                        </div>
                        <div class="text-left">
                            <h4 class="text-xl font-bold text-[#b91c1c] mb-3">Get Regular Health Check-ups</h4>
                            <p class="text-gray-700 mb-4">Regular health screenings ensure you're healthy enough to donate and help maintain your overall wellbeing.</p>
                            <div class="flex items-center gap-2 text-sm text-purple-600">
                                <i class="fas fa-user-md"></i>
                                <span>Schedule: Every 6 months</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <button class="slide-nav slide-prev" onclick="changeSlide(-1)">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="slide-nav slide-next" onclick="changeSlide(1)">
                    <i class="fas fa-chevron-right"></i>
                </button>

                <!-- Slide Indicators -->
                <div class="slide-indicators">
                    <span class="indicator active" onclick="currentSlide(1)"></span>
                    <span class="indicator" onclick="currentSlide(2)"></span>
                    <span class="indicator" onclick="currentSlide(3)"></span>
                </div>
            </div>
        </div>

        <!-- Impact Story Section -->
        <div class="card-hover rounded-2xl shadow-lg p-8 text-center">
            <div class="mb-6">
                <div class="w-20 h-20 bg-gradient-to-r from-[#b91c1c] to-[#991b1b] rounded-full flex items-center justify-center mx-auto mb-4 pulse-glow">
                    <i class="fas fa-heart text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-[#b91c1c] mb-4">Your Impact Story</h3>
                <p class="text-lg text-gray-700 max-w-2xl mx-auto">
                    Thanks to donors like you, we h ave saved lives this year. 
                    Every drop of blood you donate goes directly to patients in need at local hospitals.
                </p>
            </div>
            
            <div class="flex justify-center gap-4 flex-wrap">
               
            </div>
        </div>
    </div>
</div>

<!-- Notification -->
<div id="notification" class="notification bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
    <i class="fas fa-check-circle mr-2"></i>
    <span id="notificationText">Action completed successfully!</span>
</div>

<!-- FontAwesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
    let currentSlideIndex = 0;
    const slides = document.querySelectorAll('.slide');
    const indicators = document.querySelectorAll('.indicator');

    document.addEventListener('DOMContentLoaded', function() {
        setupEventListeners();
        startSlideshow();
        animateCounters();
    });

    function setupEventListeners() {
        // Back button
        window.goBack = function() {
            if (history.length > 1) {
                history.back();
            } else {
                window.location.href = '/';
            }
        };

        // Button ripple effect
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', function(e) {
                const rect = this.getBoundingClientRect();
                const ripple = document.createElement('span');
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('ripple');
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Profile edit button
        document.getElementById('editProfileBtn').addEventListener('click', function() {
            showNotification('Profile editing feature coming soon!');
        });

        // History button
        document.getElementById('viewHistoryBtn').addEventListener('click', function() {
            showNotification('Donation history details will be available soon!');
        });
    }

    function changeSlide(direction) {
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
        slides[currentSlideIndex].classList.remove('active');
        indicators[currentSlideIndex].classList.remove('active');
        
        currentSlideIndex = index - 1;
        
        slides[currentSlideIndex].classList.add('active');
        indicators[currentSlideIndex].classList.add('active');
    }

    function startSlideshow() {
        setInterval(() => {
            changeSlide(1);
        }, 8000); // Auto-advance every 8 seconds
    }

    function animateCounters() {
        const counters = document.querySelectorAll('.stats-counter');
        
        counters.forEach(counter => {
            const target = parseInt(counter.textContent);
            let current = 0;
            const increment = target / 50;
            
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    counter.textContent = target;
                    clearInterval(timer);
                } else {
                    counter.textContent = Math.ceil(current);
                }
            }, 30);
        });
    }

    function showNotification(message) {
        const notification = document.getElementById('notification');
        const notificationText = document.getElementById('notificationText');
        
        notificationText.textContent = message;
        notification.classList.add('show');
        
        setTimeout(() => {
            notification.classList.remove('show');
        }, 3000);
    }

    // Keyboard navigation for slideshow
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
            changeSlide(-1);
        } else if (e.key === 'ArrowRight') {
            changeSlide(1);
        }
    });

    // Add hover effects to cards
    document.querySelectorAll('.card-hover').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
        });
    });
</script>
@endsection