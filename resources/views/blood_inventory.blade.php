@extends('layouts.app')

@section('title', 'Blood Bank Inventory')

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
    
    .blood-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        transition: all 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        position: relative;
        overflow: hidden;
    }
    
    .blood-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(185, 28, 28, 0.1), transparent);
        transition: left 0.5s;
    }
    
    .blood-card:hover::before {
        left: 100%;
    }
    
    .blood-card:hover {
        transform: translateY(-15px) rotateY(5deg);
        box-shadow: 0 20px 40px rgba(185, 28, 28, 0.3);
    }
    
    .back-btn {
        transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
    }
    
    .back-btn:hover {
        transform: translateX(-5px) scale(1.05);
    }
    
    .add-btn {
        background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%);
        transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
    }
    
    .add-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(185, 28, 28, 0.4);
    }
    
    .scanner-modal {
        backdrop-filter: blur(10px);
        background: rgba(0, 0, 0, 0.7);
    }
    
    .scanner-content {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        animation: modalZoom 0.3s ease-out;
    }
    
    @keyframes modalZoom {
        from { transform: scale(0.5); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    
    .blood-drop {
        filter: drop-shadow(0 4px 8px rgba(185, 28, 28, 0.3));
        transition: all 0.3s ease;
    }
    
    .blood-drop:hover {
        filter: drop-shadow(0 8px 16px rgba(185, 28, 28, 0.4));
        transform: scale(1.05);
    }
    
    .info-tooltip {
        position: absolute;
        top: -100px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0, 0, 0, 0.9);
        color: white;
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 14px;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 10;
    }
    
    .info-tooltip::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 8px solid transparent;
        border-top-color: rgba(0, 0, 0, 0.9);
    }
    
   
    
    .stats-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 12px;
        padding: 4px 8px;
        border-radius: 12px;
        font-weight: 600;
        text-transform: uppercase;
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
    
    .loading-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.9);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 1rem;
    }
    
    .spinner {
        border: 4px solid #fee2e2;
        border-top: 4px solid #b91c1c;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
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
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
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
                            <img src="{{ asset('gallery/character.png') }}" alt="PulsePoint Logo" class="w-8 h-8">
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-[#b91c1c]">PulsePoint</h1>
                            <p class="text-sm text-gray-600">Blood Bank Inventory</p>
                        </div>
                    </div>
                </div>

                <!-- Controls -->
                <div class="flex items-center gap-4">
                    <!-- Refresh Button -->
                    <button id="refreshBtn" class="flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-full hover:bg-gray-200 transition-colors">
                        <i class="fas fa-sync-alt"></i>
                        <span class="hidden sm:inline">Refresh</span>
                    </button>
                    
                    <!-- Statistics Toggle -->
                    <button id="statsBtn" class="flex items-center gap-2 px-4 py-2 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition-colors">
                        <i class="fas fa-chart-bar"></i>
                        <span class="hidden sm:inline">Stats</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-6xl mx-auto p-6 relative z-10">
        <!-- Enhanced Page Title -->
        <div class="text-center mb-10">
            <h2 class="text-4xl font-bold text-[#b91c1c] mb-4">
                <i class="fas fa-vials mr-3"></i>
                Blood Bank Inventory Management
            </h2>
            <p class="text-xl text-gray-700">Monitor and manage blood supply levels in real-time</p>
            
            <!-- Quick Stats -->
            <div class="flex justify-center gap-6 mt-8 flex-wrap">
                <div class="bg-white rounded-xl p-4 shadow-lg">
                    <div class="text-2xl font-bold text-[#b91c1c]" id="totalUnits">{{ $bloods->sum('units_available') }}</div>
                    <div class="text-sm text-gray-600">Total Units</div>
                </div>
                <div class="bg-white rounded-xl p-4 shadow-lg">
                    <div class="text-2xl font-bold text-green-600" id="bloodTypes">{{ $bloods->count() }}</div>
                    <div class="text-sm text-gray-600">Blood Types</div>
                </div>
                <div class="bg-white rounded-xl p-4 shadow-lg">
                    <div class="text-2xl font-bold text-orange-600" id="lowStock">{{ $bloods->where('units_available', '<', 10)->count() }}</div>
                    <div class="text-sm text-gray-600">Low Stock</div>
                </div>
            </div>
        </div>

        <!-- Add Inventory Button -->
        <div class="text-center mb-6">
            <button onclick="openScanner()" 
                class="bg-[#b91c1c] text-white px-6 py-2 rounded-lg shadow hover:bg-red-700 transition">
                ➕ Add Inventory
            </button>
        </div>

        <!-- QR Scanner Modal -->
        <div id="scannerModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
            <div class="bg-white p-6 rounded-xl shadow-xl w-[380px] relative">
                <h2 class="text-xl font-bold text-red-600 mb-4 text-center">📷 Scan Donor QR Code</h2>
                
                <!-- Webcam Scanner -->
                <div id="reader" style="width: 320px; height: 320px; margin: auto;" class="border-2 border-red-400 rounded-lg"></div>

                <p id="scan-result" class="mt-3 text-gray-700 font-medium text-center"></p>

                <!-- Upload File Option -->
                <div class="mt-4 text-center">
                    <label class="block text-sm text-gray-600 mb-1">Or upload QR image</label>
                    <input type="file" id="qr-file" accept="image/*"
                        class="block w-full text-sm text-gray-700 border rounded p-2 cursor-pointer">
                </div>

                <!-- Close Button -->
                <button onclick="closeScanner()" 
                    class="absolute top-2 right-2 text-gray-500 hover:text-red-600 text-xl">✖</button>
            </div>
        </div>



        
        <!-- Enhanced Blood Types Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    @foreach($bloods as $blood)
        <div class="blood-card rounded-2xl shadow-lg p-6 text-center relative">
            <!-- Status Badge -->
            @php
                $stockLevel = $blood->units_available;
                $statusClass = $stockLevel >= 11 ? 'bg-green-100 text-green-800' : 
                              ($stockLevel >= 5 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800');
                $statusText = $stockLevel >= 11 ? 'Good' : ($stockLevel >= 5 ? 'Low' : 'Critical');
                
                // Add text color classes
                $textColorClass = $stockLevel >= 11 ? 'text-green-600' : 
                                 ($stockLevel >= 5 ? 'text-yellow-600' : 'text-red-600');
            @endphp
            <div class="stats-badge {{ $statusClass }}">
                {{ $statusText }}
            </div>

                    <!-- Enhanced Blood Drop SVG (🩸 emoji shape - upside down) -->
                    <div class="relative w-32 h-40 mx-auto mb-4 blood-drop">
                        <svg viewBox="0 0 120 160" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                           <defs>
    @php
        // Calculate saturation based on stock level (more units = more saturated)
        $maxUnits = 30; // Assume max for full saturation
        $saturation = min(95, max(40, ($blood->units_available / $maxUnits) * 95)); // 40-95% saturation
        $lightness = max(35, 55 - ($saturation * 0.2)); // Darker red as more saturated
        
        // Create gradient based on saturation - USE CUSTOM COLOR FOR CRITICAL/LOW
        $topColor = $stockLevel >= 11 ? "hsl(0, {$saturation}%, " . ($lightness + 10) . "%)" : "#e88b91";
        $bottomColor = $stockLevel >= 11 ? "hsl(0, " . min(100, $saturation + 10) . "%, {$lightness}%)" : "#e88b91";
    @endphp
    
    <linearGradient id="bloodGrad{{ $loop->index }}" x1="0%" y1="0%" x2="0%" y2="100%">
        <stop offset="0%" style="stop-color:{{ $topColor }};stop-opacity:1" />
        <stop offset="100%" style="stop-color:{{ $bottomColor }};stop-opacity:1" />
    </linearGradient>
    
    <!-- Gradient for empty container -->
    <linearGradient id="emptyGrad{{ $loop->index }}" x1="0%" y1="0%" x2="0%" y2="100%">
        <stop offset="0%" style="stop-color:#f8fafc;stop-opacity:1" />
        <stop offset="100%" style="stop-color:#e2e8f0;stop-opacity:1" />
    </linearGradient>
    
    <filter id="glow{{ $loop->index }}">
        <feGaussianBlur stdDeviation="2" result="coloredBlur"/>
        <feMerge> 
            <feMergeNode in="coloredBlur"/>
            <feMergeNode in="SourceGraphic"/>
        </feMerge>
    </filter>
    
    <!-- Mask for the fill level -->
    <mask id="fillMask{{ $loop->index }}">
        <rect width="120" height="160" fill="black"/>
        @php
            // Calculate fill percentage (0-100%)
            $fillPercent = min(100, ($blood->units_available / $maxUnits) * 100);
            $fillFromBottom = 135 * (1 - $fillPercent / 100); // Start fill from bottom
        @endphp
        <rect x="0" y="{{ $fillFromBottom }}" width="120" height="{{ 135 - $fillFromBottom }}" fill="white"/>
    </mask>
</defs>
                            
                            <!-- Blood drop shape (upside down - pointy at top, wider at bottom like 🩸) -->
                            <path id="bloodShape{{ $loop->index }}" 
                                  d="M40.95,0c2.64,11.28,5.67,20.29,9.04,26.98c3.37,6.69,8.53,13.94,15.45,21.76l2.98,3.32 c9.04,10.06,13.55,20.15,13.55,30.21c0,11.14-4.02,20.69-12.07,28.65c-8.08,7.96-17.71,11.96-28.93,11.96 c-11.19,0-20.8-4-28.88-11.96C4.03,102.96,0,93.41,0,82.27c0-10.06,4.51-20.15,13.55-30.21l2.98-3.32 c6.91-7.82,12.07-15.07,15.45-21.76C35.34,20.29,38.35,11.28,40.95,0L40.95,0z M13.81,76.29c-0.21-2.28,1.48-4.3,3.76-4.51 c2.29-0.21,4.31,1.48,4.51,3.76c0.52,5.52,1.73,10.61,4.04,15c2.23,4.24,5.55,7.89,10.35,10.7c1.98,1.16,2.64,3.71,1.48,5.68 c-1.16,1.98-3.71,2.64-5.68,1.48c-6.25-3.66-10.58-8.42-13.51-13.99C15.91,88.99,14.43,82.86,13.81,76.29L13.81,76.29L13.81,76.29z" 
                                  fill="url(#emptyGrad{{ $loop->index }})" 
                                  stroke="#cbd5e1" 
                                  stroke-width="2"/>
                            
                            <!-- Blood fill (shows actual amount) -->
                            <path d="M40.95,0c2.64,11.28,5.67,20.29,9.04,26.98c3.37,6.69,8.53,13.94,15.45,21.76l2.98,3.32 c9.04,10.06,13.55,20.15,13.55,30.21c0,11.14-4.02,20.69-12.07,28.65c-8.08,7.96-17.71,11.96-28.93,11.96 c-11.19,0-20.8-4-28.88-11.96C4.03,102.96,0,93.41,0,82.27c0-10.06,4.51-20.15,13.55-30.21l2.98-3.32 c6.91-7.82,12.07-15.07,15.45-21.76C35.34,20.29,38.35,11.28,40.95,0L40.95,0z M13.81,76.29c-0.21-2.28,1.48-4.3,3.76-4.51 c2.29-0.21,4.31,1.48,4.51,3.76c0.52,5.52,1.73,10.61,4.04,15c2.23,4.24,5.55,7.89,10.35,10.7c1.98,1.16,2.64,3.71,1.48,5.68 c-1.16,1.98-3.71,2.64-5.68,1.48c-6.25-3.66-10.58-8.42-13.51-13.99C15.91,88.99,14.43,82.86,13.81,76.29L13.81,76.29L13.81,76.29z"
                                  fill="url(#bloodGrad{{ $loop->index }})" 
                                  mask="url(#fillMask{{ $loop->index }})"
                                  filter="url(#glow{{ $loop->index }})"/>
                            
                            <!-- Surface line to show blood level -->
                            @if($blood->units_available > 0)
                                @php
                                    $fillPercent = min(100, ($blood->units_available / $maxUnits) * 100);
                                    $surfaceY = 130 - (110 * $fillPercent / 100);
                                    $surfaceWidth = 15 + (25 * $fillPercent / 100); // Wider surface as it fills up
                                @endphp
                                <ellipse cx="60" cy="{{ $surfaceY }}" rx="{{ $surfaceWidth }}" ry="2" 
                                         fill="rgba(255,255,255,0.3)" opacity="0.8"/>
                            @endif
                            
                            <!-- Shine effect -->
                            <ellipse cx="52" cy="40" rx="4" ry="8" fill="rgba(255,255,255,0.4)" transform="rotate(-15 52 40)"/>
                            
                            <!-- Bubbles for high stock levels -->
                            @if($blood->units_available > 11)
                                <circle cx="52" cy="90" r="1.5" fill="rgba(255,255,255,0.5)">
                                    <animate attributeName="cy" values="90;50;90" dur="4s" repeatCount="indefinite"/>
                                    <animate attributeName="opacity" values="0.3;0.7;0.3" dur="4s" repeatCount="indefinite"/>
                                </circle>
                                <circle cx="68" cy="100" r="1" fill="rgba(255,255,255,0.4)">
                                    <animate attributeName="cy" values="100;60;100" dur="5s" repeatCount="indefinite"/>
                                    <animate attributeName="opacity" values="0.2;0.6;0.2" dur="5s" repeatCount="indefinite"/>
                                </circle>
                            @endif
                            
                            <!-- Overflow effect for very high stock -->
                            @if($blood->units_available > 25)
                                <path d="M50 25 Q55 22, 60 25 Q65 27, 70 25" 
                                      stroke="url(#bloodGrad{{ $loop->index }})" 
                                      stroke-width="2" 
                                      fill="none" 
                                      opacity="0.8">
                                    <animate attributeName="opacity" values="0.3;0.8;0.3" dur="2s" repeatCount="indefinite"/>
                                </path>
                            @endif
                        </svg>

                        <!-- Blood Type Label (on the bag) -->
                        <div class="absolute top-8 left-1/2 transform -translate-x-1/2 
                                     bg-white text-[#b91c1c] font-bold px-2 py-1 
                                     rounded border border-gray-300 shadow-sm text-sm">
                            {{ $blood->blood_type }}
                        </div>
                    </div>

                    <!-- Enhanced Info Display -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-center gap-2">
                            <i class="fas fa-vial text-[#b91c1c]"></i>
                            <span class="text-2xl font-bold text-gray-800">{{ $blood->units_available }}</span>
                            <span class="text-gray-600">Units</span>
                        </div>
                        
                        <!-- Progress Bar -->
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-gradient-to-r from-red-400 to-red-600 h-3 rounded-full transition-all duration-500" 
                                 style="width: {{ min(100, ($blood->units_available / 30) * 100) }}%"></div>
                        </div>
                        
                        <!-- Additional Info -->
                        <div class="text-sm text-gray-600 flex justify-between">
                            <span><i class="fas fa-calendar mr-1"></i>Updated Today</span>
                            <span><i class="fas fa-thermometer-half mr-1"></i>4°C</span>
                        </div>
                    </div>

                    <!-- Hover Tooltip -->
                    <div class="info-tooltip">
                        <div class="font-semibold">{{ $blood->blood_type }} Blood Type</div>
                        <div class="text-sm mt-1">
                            Stock Level: {{ $statusText }}<br>
                            Compatibility: {{ $blood->blood_type === 'O' ? 'Universal Donor' : ($blood->blood_type === 'AB' ? 'Universal Receiver' : 'Compatible with ' . $blood->blood_type) }}<br>
                            Last Updated: Just now
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Statistics Panel (Hidden by default) -->
        <div id="statsPanel" class="hidden mt-12 bg-white rounded-2xl shadow-lg p-8">
            <h3 class="text-2xl font-bold text-[#b91c1c] mb-6 flex items-center gap-2">
                <i class="fas fa-chart-line"></i>
                Inventory Statistics
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="text-center p-4 bg-green-50 rounded-xl">
        <i class="fas fa-check-circle text-4xl text-green-500 mb-2"></i>
        <div class="text-2xl font-bold text-green-600">{{ $bloods->where('units_available', '>=', 11)->count() }}</div>
        <div class="text-green-700">Well Stocked</div>
    </div>
    
    <div class="text-center p-4 bg-yellow-50 rounded-xl">
        <i class="fas fa-exclamation-triangle text-4xl text-yellow-500 mb-2"></i>
        <div class="text-2xl font-bold text-yellow-600">{{ $bloods->whereBetween('units_available', [5, 10])->count() }}</div>
        <div class="text-yellow-700">Low Stock</div>
    </div>
    
    <div class="text-center p-4 bg-red-50 rounded-xl">
        <i class="fas fa-times-circle text-4xl text-red-500 mb-2"></i>
        <div class="text-2xl font-bold text-red-600">{{ $bloods->where('units_available', '<', 5)->count() }}</div>
        <div class="text-red-700">Critical Level</div>
    </div>
            </div>
        </div>
    </div>
</div>

<!-- Notification -->
<div id="notification" class="notification bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
    <i class="fas fa-check-circle mr-2"></i>
    <span id="notificationText">Inventory updated successfully!</span>
</div>

<!-- FontAwesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    let html5QrCode;
    let lastScanned = null;

    document.addEventListener('DOMContentLoaded', function() {
        setupEventListeners();
        initializeAnimations();
    });

    function setupEventListeners() {
        // Back button
        window.goBack = function() {
            if (history.length > 1) {
                history.back();
            } else {
                window.location.href = '/dashboard';
            }
        };

        // Refresh button
        document.getElementById('refreshBtn').addEventListener('click', function() {
            const icon = this.querySelector('i');
            icon.classList.add('fa-spin');
            
            setTimeout(() => {
                icon.classList.remove('fa-spin');
                showNotification('Inventory refreshed successfully!');
                location.reload();
            }, 1500);
        });

        // Statistics toggle
        document.getElementById('statsBtn').addEventListener('click', function() {
            const panel = document.getElementById('statsPanel');
            panel.classList.toggle('hidden');
            
            const icon = this.querySelector('i');
            if (panel.classList.contains('hidden')) {
                icon.classList.remove('fa-chart-line');
                icon.classList.add('fa-chart-bar');
            } else {
                icon.classList.remove('fa-chart-bar');
                icon.classList.add('fa-chart-line');
            }
        });

        const fileInput = document.getElementById('qr-file');
        if (fileInput) {
            fileInput.addEventListener('change', handleFileUpload);
        }
    }

    function initializeAnimations() {
        // Stagger animation for cards
        const cards = document.querySelectorAll('.blood-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            
            setTimeout(() => {
                card.style.transition = 'all 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    }

    function openScanner() {
document.querySelector('header').classList.add('hidden');

        document.getElementById("scannerModal").classList.remove("hidden");

        if (!html5QrCode) {
            html5QrCode = new Html5Qrcode("reader");
        }

        startScanner();
    }

    function startScanner() {
        const config = { fps: 10, qrbox: { width: 250, height: 250 } };

        html5QrCode.start(
            { facingMode: "environment" }, // back camera
            config,
            onScanSuccess,
            (errorMessage) => {
                console.log("Scanning error:", errorMessage);
            }
        ).catch(err => {
            console.error("Camera start error:", err);
            document.getElementById("scan-result").innerText = "❌ Cannot access camera.";
        });
    }

    function closeScanner() {
document.querySelector('header').classList.remove('hidden');

        document.getElementById("scannerModal").classList.add("hidden");
        lastScanned = null; // reset on close
        if (html5QrCode) {
            html5QrCode.stop().then(() => {
                document.getElementById("reader").innerHTML = "";
            }).catch(err => console.error("Stop failed:", err));
        }
    }

    function onScanSuccess(decodedText) {
        // Ignore if it's the same QR as last time
        if (lastScanned === decodedText) {
            return;
        }
        lastScanned = decodedText;

        document.getElementById("scan-result").innerText = "Scanned: " + decodedText;

        fetch("{{ route('scan.blood') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ qr_data: decodedText })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.getElementById("scan-result").innerText = "✅ Inventory updated!";
                setTimeout(() => {
                    closeScanner();
                    location.reload();
                }, 1000);
            } else {
                document.getElementById("scan-result").innerText = "⚠ " + data.message;
            }
        });
    }

    function handleFileUpload(e) {
        const file = e.target.files[0];
        if (!file) return;

        if (!html5QrCode) {
            html5QrCode = new Html5Qrcode("reader");
        }

        html5QrCode.scanFileV2(file, true)
            .then(result => {
                onScanSuccess(result.decodedText);
            })
            .catch(err => {
                console.error("File scan error:", err);
                document.getElementById("scan-result").innerText = "❌ Cannot read QR from file.";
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

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (!document.getElementById('scannerModal').classList.contains('hidden')) {
                closeScanner();
            }
        }
        
        if (e.ctrlKey && e.key === 'r') {
            e.preventDefault();
            document.getElementById('refreshBtn').click();
        }
        
        if (e.ctrlKey && e.key === 's') {
            e.preventDefault();
            document.getElementById('statsBtn').click();
        }
    });

    // Auto-refresh every 5 minutes
    setInterval(() => {
        fetch(window.location.href)
            .then(() => {
                // Update timestamp indicators
                document.querySelectorAll('.blood-card').forEach(card => {
                    const timeElement = card.querySelector('[class*="fa-calendar"]').parentElement;
                    timeElement.innerHTML = '<i class="fas fa-calendar mr-1"></i>Updated Just Now';
                });
            })
            .catch(err => console.log('Auto-refresh failed:', err));
    }, 300000);

    // Add smooth scrolling for better UX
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

   

    // Add click sound effect simulation through visual feedback
    document.querySelectorAll('.blood-card').forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });

    // Initialize tooltips with better positioning
    document.querySelectorAll('.blood-card').forEach(card => {
        const tooltip = card.querySelector('.info-tooltip');
        
        card.addEventListener('mouseenter', function() {
            const rect = this.getBoundingClientRect();
            const tooltipRect = tooltip.getBoundingClientRect();
            
            // Adjust tooltip position if it goes off screen
            if (rect.left + tooltipRect.width / 2 > window.innerWidth) {
                tooltip.style.left = 'auto';
                tooltip.style.right = '10px';
                tooltip.style.transform = 'translateX(0)';
            } else if (rect.left - tooltipRect.width / 2 < 0) {
                tooltip.style.left = '10px';
                tooltip.style.right = 'auto';
                tooltip.style.transform = 'translateX(0)';
            }
        });
    });

    // Add loading state for better perceived performance
    window.addEventListener('beforeunload', function() {
        document.body.style.opacity = '0.7';
        document.body.style.pointerEvents = 'none';
    });

    // Error handling for missing elements
    function safeElementOperation(elementId, operation) {
        const element = document.getElementById(elementId);
        if (element) {
            operation(element);
        } else {
            console.warn(`Element with ID '${elementId}' not found`);
        }
    }

    // Enhanced accessibility
    document.addEventListener('keydown', function(e) {
        // Tab navigation enhancement
        if (e.key === 'Tab') {
            document.body.classList.add('keyboard-nav');
        }
    });

    document.addEventListener('mousedown', function() {
        document.body.classList.remove('keyboard-nav');
    });

    // Add focus styles for keyboard navigation
    const focusStyle = document.createElement('style');
    focusStyle.textContent = `
        .keyboard-nav *:focus {
            outline: 2px solid #b91c1c !important;
            outline-offset: 2px !important;
        }
    `;
    document.head.appendChild(focusStyle);
</script>
@endsection