@extends('layouts.app')
@section('title', 'Healthcare Dashboard')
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
        background: linear-gradient(to bottom, #fecaca, #fee2e2, #fef2f2);
        min-height: 100vh;
    }
    
    @keyframes float {
        0% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(2deg); }
        100% { transform: translateY(0px) rotate(0deg); }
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
        transform: translateY(-10px) scale(1.02);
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
    
    .stats-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border-left: 4px solid #b91c1c;
    }
    
    .poster-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        backdrop-filter: blur(10px);
        transition: all 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);
    }
    
    .poster-card:hover {
        transform: translateY(-15px) rotateY(5deg);
        box-shadow: 0 20px 40px rgba(185, 28, 28, 0.3);
    }
    
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        backdrop-filter: blur(5px);
    }
    
    .modal-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        max-width: 90%;
        max-height: 90%;
        border-radius: 15px;
        overflow: hidden;
        animation: modalZoom 0.3s ease-out;
    }
    
    @keyframes modalZoom {
        from { transform: translate(-50%, -50%) scale(0.5); opacity: 0; }
        to { transform: translate(-50%, -50%) scale(1); opacity: 1; }
    }
    
    .close-modal {
        position: absolute;
        top: 20px;
        right: 30px;
        color: white;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
        z-index: 1001;
        transition: color 0.3s;
    }
    
    .close-modal:hover {
        color: #b91c1c;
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
</style>

<div class="min-h-screen">
    <!-- Custom Header with Logo and Logout -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo Section -->
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-[#b91c1c] flex items-center justify-center rounded-full pulse-glow">
                    <img src="{{ asset('gallery/character.png') }}" alt="PulsePoint Logo" class="h-8 w-8 object-contain">
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-[#b91c1c]">PulsePoint</h1>
                    <p class="text-sm text-gray-600">Healthcare Dashboard</p>
                </div>
            </div>

            <!-- User Info and Logout -->
            <div class="flex items-center gap-4">
                <!-- Welcome Message -->
                <div class="hidden md:block text-right">
                    <p class="text-sm text-gray-600">Welcome back,</p>
                    <p class="font-semibold text-gray-800">{{ Auth::user()->name ?? 'Healthcare Admin' }}</p>
                </div>
                
                <!-- User Avatar -->
                <div class="w-10 h-10 bg-[#fee2e2] rounded-full flex items-center justify-center">
                    <i class="fas fa-user-md text-[#b91c1c]"></i>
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
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-20 h-20 bg-white opacity-10 rounded-full pulse-glow"></div>
        <div class="absolute bottom-40 right-20 w-16 h-16 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 0.5s;"></div>
        <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 1s;"></div>
        <div class="absolute bg-gradient-radial w-full h-full"></div>
    </div>

    <!-- Enhanced Top Navigation Menu -->
    <nav class="bg-gradient-to-r from-[#8B0000] via-[#b91c1c] to-[#991b1b] shadow-2xl relative z-10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-center space-x-8 py-6">
                <a href="{{ route('inventory') }}" 
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-vials text-lg"></i>
                    Blood Bank Inventory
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
            </div>
        </div>
    </nav>

    <!-- Enhanced Page Header -->
    <header class="text-center py-16 relative z-10">
        <div class="floating">
            <h1 class="text-5xl md:text-6xl font-bold text-[#b91c1c] mb-4 drop-shadow-lg">
                Healthcare Information Center
            </h1>
            <p class="text-xl text-gray-700 max-w-3xl mx-auto px-4">
                Healthcare Worker's Dashboard
            </p>      
    </header>

    <!-- Enhanced Posters / Designs Grid -->
    <main class="max-w-7xl mx-auto px-6 pb-16 relative z-10">
        <!-- Search and Filter Bar -->
        <div class="mb-12 flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="relative flex-1 max-w-md">
                <input type="text" id="searchInput" placeholder="Search posters..." 
                       class="w-full px-6 py-3 pl-12 border border-gray-300 rounded-full focus:ring-2 focus:ring-[#b91c1c] focus:border-transparent outline-none transition-all">
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>
            
            <div class="flex gap-3">
                <button class="filter-btn active px-6 py-3 bg-[#b91c1c] text-white rounded-full font-medium hover:bg-[#991b1b] transition-colors" data-filter="all">
                    <i class="fas fa-th mr-2"></i> All
                </button>
                <button class="filter-btn px-6 py-3 bg-white text-[#b91c1c] border border-[#b91c1c] rounded-full font-medium hover:bg-[#b91c1c] hover:text-white transition-colors" data-filter="awareness">
                    <i class="fas fa-bullhorn mr-2"></i> Awareness
                </button>
                <button class="filter-btn px-6 py-3 bg-white text-[#b91c1c] border border-[#b91c1c] rounded-full font-medium hover:bg-[#b91c1c] hover:text-white transition-colors" data-filter="health">
                    <i class="fas fa-heartbeat mr-2"></i> Health
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8" id="postersGrid">
            <!-- Poster 1 -->
            <div class="poster-card rounded-2xl shadow-lg overflow-hidden slide-up hover-scale" 
                 data-category="awareness" style="animation-delay: 0.1s;">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('gallery/poster1.png') }}" alt="Blood Donation Awareness" 
                         class="w-full h-64 object-cover transition-transform duration-500 hover:scale-110 cursor-pointer poster-image">
                    <div class="absolute top-4 right-4 bg-[#b91c1c] text-white px-3 py-1 rounded-full text-sm font-medium">
                        <i class="fas fa-bullhorn mr-1"></i> Awareness
                    </div>
                    <div class="absolute bottom-4 left-4 bg-black bg-opacity-50 text-white px-3 py-1 rounded-full text-sm backdrop-blur-sm">
                        <i class="fas fa-eye mr-1"></i> Click to view
                    </div>
                </div>
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2 flex items-center gap-2">
                        <i class="fas fa-tint text-[#b91c1c]"></i>
                        Blood Donation Awareness
                    </h2>
                    <p class="text-gray-600 mb-4">Encouraging healthy individuals to donate and save lives through community engagement.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">
                            <i class="fas fa-calendar mr-1"></i> Updated: Jan 2024
                        </span>
                        <button class="share-btn text-[#b91c1c] hover:text-[#991b1b] transition-colors" data-title="Blood Donation Awareness">
                            <i class="fas fa-share-alt"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Poster 2 -->
            <div class="poster-card rounded-2xl shadow-lg overflow-hidden slide-up hover-scale" 
                 data-category="awareness" style="animation-delay: 0.2s;">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('gallery/poster3.png') }}" alt="Donor Recognition" 
                         class="w-full h-64 object-cover transition-transform duration-500 hover:scale-110 cursor-pointer poster-image">
                    <div class="absolute top-4 right-4 bg-[#b91c1c] text-white px-3 py-1 rounded-full text-sm font-medium">
                        <i class="fas fa-award mr-1"></i> Recognition
                    </div>
                    <div class="absolute bottom-4 left-4 bg-black bg-opacity-50 text-white px-3 py-1 rounded-full text-sm backdrop-blur-sm">
                        <i class="fas fa-eye mr-1"></i> Click to view
                    </div>
                </div>
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2 flex items-center gap-2">
                        <i class="fas fa-medal text-[#b91c1c]"></i>
                        Donor Recognition
                    </h2>
                    <p class="text-gray-600 mb-4">Celebrating our dedicated blood donors for their generosity and life-saving contributions.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">
                            <i class="fas fa-calendar mr-1"></i> Updated: Jan 2024
                        </span>
                        <button class="share-btn text-[#b91c1c] hover:text-[#991b1b] transition-colors" data-title="Donor Recognition">
                            <i class="fas fa-share-alt"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Poster 3 -->
            <div class="poster-card rounded-2xl shadow-lg overflow-hidden slide-up hover-scale" 
                 data-category="health" style="animation-delay: 0.3s;">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('gallery/poster2.png') }}" alt="Health Tips" 
                         class="w-full h-64 object-cover transition-transform duration-500 hover:scale-110 cursor-pointer poster-image">
                    <div class="absolute top-4 right-4 bg-[#b91c1c] text-white px-3 py-1 rounded-full text-sm font-medium">
                        <i class="fas fa-heartbeat mr-1"></i> Health
                    </div>
                    <div class="absolute bottom-4 left-4 bg-black bg-opacity-50 text-white px-3 py-1 rounded-full text-sm backdrop-blur-sm">
                        <i class="fas fa-eye mr-1"></i> Click to view
                    </div>
                </div>
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2 flex items-center gap-2">
                        <i class="fas fa-stethoscope text-[#b91c1c]"></i>
                        Health Tips for Donors
                    </h2>
                    <p class="text-gray-600 mb-4">Essential health guidelines: stay hydrated, eat healthy, and get regular checkups.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">
                            <i class="fas fa-calendar mr-1"></i> Updated: Jan 2024
                        </span>
                        <button class="share-btn text-[#b91c1c] hover:text-[#991b1b] transition-colors" data-title="Health Tips for Donors">
                            <i class="fas fa-share-alt"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Additional Poster Examples -->
            <div class="poster-card rounded-2xl shadow-lg overflow-hidden slide-up hover-scale" 
                 data-category="awareness" style="animation-delay: 0.4s;">
                <div class="relative overflow-hidden">
                    <div class="w-full h-64 bg-gradient-to-br from-[#fee2e2] to-[#fecaca] flex items-center justify-center">
                        <div class="text-center p-6">
                            <i class="fas fa-calendar-alt text-6xl text-[#b91c1c] mb-4"></i>
                            <h3 class="text-xl font-bold text-[#b91c1c]">Blood Drive Campaign</h3>
                        </div>
                    </div>
                    <div class="absolute top-4 right-4 bg-[#b91c1c] text-white px-3 py-1 rounded-full text-sm font-medium">
                        <i class="fas fa-calendar-check mr-1"></i> Event
                    </div>
                </div>
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2 flex items-center gap-2">
                        <i class="fas fa-calendar-alt text-[#b91c1c]"></i>
                        Monthly Blood Drive
                    </h2>
                    <p class="text-gray-600 mb-4">Join our monthly blood drive campaign and help save lives in your community.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">
                            <i class="fas fa-calendar mr-1"></i> Updated: Jan 2024
                        </span>
                        <button class="share-btn text-[#b91c1c] hover:text-[#991b1b] transition-colors" data-title="Monthly Blood Drive">
                            <i class="fas fa-share-alt"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="poster-card rounded-2xl shadow-lg overflow-hidden slide-up hover-scale" 
                 data-category="health" style="animation-delay: 0.5s;">
                <div class="relative overflow-hidden">
                    <div class="w-full h-64 bg-gradient-to-br from-[#fee2e2] to-[#fecaca] flex items-center justify-center">
                        <div class="text-center p-6">
                            <i class="fas fa-apple-alt text-6xl text-[#b91c1c] mb-4"></i>
                            <h3 class="text-xl font-bold text-[#b91c1c]">Nutrition Guidelines</h3>
                        </div>
                    </div>
                    <div class="absolute top-4 right-4 bg-[#b91c1c] text-white px-3 py-1 rounded-full text-sm font-medium">
                        <i class="fas fa-leaf mr-1"></i> Nutrition
                    </div>
                </div>
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2 flex items-center gap-2">
                        <i class="fas fa-apple-alt text-[#b91c1c]"></i>
                        Pre-Donation Nutrition
                    </h2>
                    <p class="text-gray-600 mb-4">Learn what to eat before donating blood to ensure a smooth and safe donation process.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">
                            <i class="fas fa-calendar mr-1"></i> Updated: Jan 2024
                        </span>
                        <button class="share-btn text-[#b91c1c] hover:text-[#991b1b] transition-colors" data-title="Pre-Donation Nutrition">
                            <i class="fas fa-share-alt"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="poster-card rounded-2xl shadow-lg overflow-hidden slide-up hover-scale" 
                 data-category="awareness" style="animation-delay: 0.6s;">
                <div class="relative overflow-hidden">
                    <div class="w-full h-64 bg-gradient-to-br from-[#fee2e2] to-[#fecaca] flex items-center justify-center">
                        <div class="text-center p-6">
                            <i class="fas fa-users text-6xl text-[#b91c1c] mb-4"></i>
                            <h3 class="text-xl font-bold text-[#b91c1c]">Community Impact</h3>
                        </div>
                    </div>
                    <div class="absolute top-4 right-4 bg-[#b91c1c] text-white px-3 py-1 rounded-full text-sm font-medium">
                        <i class="fas fa-heart mr-1"></i> Impact
                    </div>
                </div>
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2 flex items-center gap-2">
                        <i class="fas fa-users text-[#b91c1c]"></i>
                        Community Impact Stories
                    </h2>
                    <p class="text-gray-600 mb-4">Read inspiring stories of how blood donations have made a difference in our community.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">
                            <i class="fas fa-calendar mr-1"></i> Updated: Jan 2024
                        </span>
                        <button class="share-btn text-[#b91c1c] hover:text-[#991b1b] transition-colors" data-title="Community Impact Stories">
                            <i class="fas fa-share-alt"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modal for full-size image view -->
<div id="imageModal" class="modal">
    <span class="close-modal">&times;</span>
    <img class="modal-content" id="modalImage" src="" alt="Enlarged poster view">
</div>

<!-- Notification -->
<div id="notification" class="notification bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
    <i class="fas fa-check-circle mr-2"></i>
    <span id="notificationText">Action completed successfully!</span>
</div>

<!-- FontAwesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Counter Animation
    const counters = document.querySelectorAll('.counter');
    
    const animateCounter = (counter) => {
        const target = parseInt(counter.dataset.count);
        const increment = target / 100;
        let current = 0;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                counter.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                counter.textContent = Math.ceil(current).toLocaleString();
            }
        }, 20);
    };
    
    // Intersection Observer for counter animation
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                counterObserver.unobserve(entry.target);
            }
        });
    });
    
    counters.forEach(counter => counterObserver.observe(counter));
    
    // Slide-up animation for cards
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
    
    // Modal functionality
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    const closeModal = document.querySelector('.close-modal');
    const posterImages = document.querySelectorAll('.poster-image');
    
    posterImages.forEach(img => {
        img.addEventListener('click', function() {
            modal.style.display = 'flex';
            modalImg.src = this.src;
        });
    });
    
    const hideModal = () => {
        modal.style.display = 'none';
    };
    
    closeModal.addEventListener('click', hideModal);
    modal.addEventListener('click', function(e) {
        if (e.target === modal) hideModal();
    });
    
    // Filter functionality
    const filterBtns = document.querySelectorAll('.filter-btn');
    const posterCards = document.querySelectorAll('.poster-card');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.dataset.filter;
            
            // Update active button
            filterBtns.forEach(b => b.classList.remove('active', 'bg-[#b91c1c]', 'text-white'));
            filterBtns.forEach(b => b.classList.add('bg-white', 'text-[#b91c1c]', 'border', 'border-[#b91c1c]'));
            
            this.classList.add('active', 'bg-[#b91c1c]', 'text-white');
            this.classList.remove('bg-white', 'text-[#b91c1c]', 'border', 'border-[#b91c1c]');
            
            // Filter cards
            posterCards.forEach(card => {
                if (filter === 'all' || card.dataset.category === filter) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0) scale(1)';
                    }, 100);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px) scale(0.95)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        posterCards.forEach(card => {
            const title = card.querySelector('h2').textContent.toLowerCase();
            const description = card.querySelector('p').textContent.toLowerCase();
            
            if (title.includes(searchTerm) || description.includes(searchTerm)) {
                card.style.display = 'block';
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0) scale(1)';
                }, 100);
            } else {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px) scale(0.95)';
                setTimeout(() => {
                    card.style.display = 'none';
                }, 300);
            }
        });
    });
    
    // Share functionality
    const shareBtns = document.querySelectorAll('.share-btn');
    const notification = document.getElementById('notification');
    const notificationText = document.getElementById('notificationText');
    
    const showNotification = (message) => {
        notificationText.textContent = message;
        notification.classList.add('show');
        setTimeout(() => {
            notification.classList.remove('show');
        }, 3000);
    };
    
    shareBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const title = this.dataset.title;
            
            if (navigator.share) {
                navigator.share({
                    title: title,
                    text: `Check out this healthcare poster: ${title}`,
                    url: window.location.href
                });
            } else {
                // Fallback - copy to clipboard
                navigator.clipboard.writeText(`Check out this healthcare poster: ${title} - ${window.location.href}`)
                    .then(() => {
                        showNotification('Link copied to clipboard!');
                    })
                    .catch(() => {
                        showNotification('Unable to copy link');
                    });
            }
        });
    });
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.style.display === 'flex') {
            hideModal();
        }
    });
    
    // Add loading animation for images
    const images = document.querySelectorAll('img[src*="poster"]');
    images.forEach(img => {
        const placeholder = document.createElement('div');
        placeholder.className = 'w-full h-64 bg-gray-200 flex items-center justify-center';
        placeholder.innerHTML = '<i class="fas fa-image text-4xl text-gray-400"></i>';
        
        img.addEventListener('load', function() {
            this.style.opacity = '1';
        });
        
        img.addEventListener('error', function() {
            this.parentNode.insertBefore(placeholder, this);
            this.remove();
        });
    });
    
    // Smooth scroll behavior for navigation
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    

    
    // Add hover sound effect (optional)
    const hoverElements = document.querySelectorAll('.hover-scale, .nav-item, .filter-btn');
    
    hoverElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            // Add a subtle scale animation on hover
            this.style.transform = 'scale(1.05)';
        });
        
        element.addEventListener('mouseleave', function() {
            // Reset transform on mouse leave
            this.style.transform = 'scale(1)';
        });
    });
    
    // Auto-refresh stats every 30 seconds (simulated)
    setInterval(() => {
        counters.forEach(counter => {
            const currentValue = parseInt(counter.textContent.replace(/,/g, ''));
            const newValue = currentValue + Math.floor(Math.random() * 5);
            counter.textContent = newValue.toLocaleString();
            
            // Add a brief glow effect
            counter.parentElement.style.boxShadow = '0 0 20px rgba(185, 28, 28, 0.3)';
            setTimeout(() => {
                counter.parentElement.style.boxShadow = '';
            }, 1000);
        });
    }, 30000);
    
    // Add logout button animation
    const logoutBtn = document.querySelector('.logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        logoutBtn.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    }
    
    // Initialize tooltips
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'absolute bg-gray-800 text-white px-3 py-1 rounded-lg text-sm z-50 -top-10 left-1/2 transform -translate-x-1/2';
            tooltip.textContent = this.dataset.tooltip;
            this.style.position = 'relative';
            this.appendChild(tooltip);
        });
        
        element.addEventListener('mouseleave', function() {
            const tooltip = this.querySelector('.absolute');
            if (tooltip) tooltip.remove();
        });
    });
});
</script>

</body>
</html> 