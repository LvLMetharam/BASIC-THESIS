<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to B.A.S.I.C - Blood Donation Community</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

        * { box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom, #fecaca, #fee2e2, #fef2f2);
            min-height: 100vh;
            margin: 0;
            cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="%23b91c1c" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>') 12 12, auto;
        }

        /* ── Shared animations ──────────────────────────────────────── */
        .pulse-glow { animation: pulse-glow 2s infinite; }
        @keyframes pulse-glow {
            0%   { box-shadow: 0 0 5px rgba(185,28,28,0.3); }
            50%  { box-shadow: 0 0 20px rgba(185,28,28,0.6), 0 0 30px rgba(185,28,28,0.4); }
            100% { box-shadow: 0 0 5px rgba(185,28,28,0.3); }
        }

        .slide-up { animation: slideUp 0.7s ease-out forwards; opacity: 0; transform: translateY(30px); }
        @keyframes slideUp { to { opacity: 1; transform: translateY(0); } }

        .float { animation: float 6s ease-in-out infinite; }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-14px); }
        }

        .bg-gradient-radial { background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 70%); }

        /* ── Nav ────────────────────────────────────────────────────── */
        .nav-item { position: relative; overflow: hidden; }
        .nav-item::before {
            content: ''; position: absolute; top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.5s;
        }
        .nav-item:hover::before { left: 100%; }

        /* ── Hero ───────────────────────────────────────────────────── */
        .hero-section {
            background: linear-gradient(145deg, #7f1d1d 0%, #b91c1c 45%, #dc2626 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(ellipse at 70% 50%, rgba(255,255,255,0.07) 0%, transparent 60%);
        }

        .stat-card {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 16px;
            backdrop-filter: blur(8px);
            padding: 16px 24px;
            text-align: center;
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-4px);
        }

        /* ── 3D Cube ─────────────────────────────────────────────────── */
        .scene {
            width: 260px; height: 260px;
            perspective: 900px;
            margin: 0 auto;
        }

        .cube {
            width: 100%; height: 100%;
            position: relative;
            transform-style: preserve-3d;
            transform: translateZ(-130px);
            transition: transform 0.9s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .cube-face {
            position: absolute;
            width: 260px; height: 260px;
            border: 3px solid rgba(255,255,255,0.4);
            border-radius: 16px;
            overflow: hidden;
            background: white;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            cursor: pointer;
        }

        .cube-face img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; }
        .cube-face:hover img { transform: scale(1.06); }

        .cube-face-front  { transform: rotateY(0deg)    translateZ(130px); }
        .cube-face-right  { transform: rotateY(90deg)   translateZ(130px); }
        .cube-face-back   { transform: rotateY(180deg)  translateZ(130px); }
        .cube-face-left   { transform: rotateY(-90deg)  translateZ(130px); }

        .cube-face-number {
            position: absolute; top: 10px; right: 10px;
            background: #b91c1c; color: white;
            width: 26px; height: 26px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        }

        .cube-title {
            position: absolute; bottom: 0; left: 0; right: 0;
            background: linear-gradient(to top, rgba(185,28,28,0.9), transparent);
            color: white; padding: 20px 12px 10px;
            text-align: center; font-size: 13px; font-weight: 600;
            transform: translateY(100%);
            transition: transform 0.3s;
        }
        .cube-face:hover .cube-title { transform: translateY(0); }

        .cube-btn {
            width: 44px; height: 44px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            border: 1.5px solid rgba(255,255,255,0.3);
            color: white;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            backdrop-filter: blur(4px);
        }
        .cube-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }

        /* ── Feature cards ───────────────────────────────────────────── */
        .feature-card {
            background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
            border-left: 4px solid #b91c1c;
            border-radius: 20px;
            padding: 28px 24px;
            box-shadow: 0 8px 24px rgba(185,28,28,0.08);
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 36px rgba(185,28,28,0.15);
        }

        .feature-icon {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 16px;
        }

        /* ── CTA section ─────────────────────────────────────────────── */
        .cta-section {
            background: linear-gradient(135deg, #b91c1c 0%, #7f1d1d 100%);
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(circle at 30% 50%, rgba(255,255,255,0.08) 0%, transparent 60%);
        }

        /* ── Footer ──────────────────────────────────────────────────── */
        .footer-link { transition: color 0.2s; }
        .footer-link:hover { color: white; }

        .social-btn {
            width: 38px; height: 38px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s ease;
        }
        .social-btn:hover { background: #b91c1c; transform: translateY(-2px); }

        /* ── Modal ───────────────────────────────────────────────────── */
        .modal {
            display: none;
            position: fixed; z-index: 999; inset: 0;
            background: rgba(0,0,0,0.88);
            align-items: center; justify-content: center;
        }
        .modal-content {
            max-width: 88vw; max-height: 88vh;
            border-radius: 16px;
            border: 3px solid #b91c1c;
            box-shadow: 0 0 40px rgba(185,28,28,0.5);
            animation: zoomIn 0.3s ease-out;
        }
        @keyframes zoomIn { from { transform: scale(0.85); opacity: 0; } to { transform: scale(1); opacity: 1; } }

        .modal-close {
            position: absolute; top: 20px; right: 28px;
            color: white; font-size: 36px;
            cursor: pointer; transition: color 0.2s;
            line-height: 1;
        }
        .modal-close:hover { color: #fca5a5; }

        /* btn helpers */
        .btn-white {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px;
            background: white; color: #b91c1c;
            font-weight: 700; font-size: 14px;
            border-radius: 999px;
            transition: all 0.3s ease;
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(0,0,0,0.15);
        }
        .btn-white:hover { background: #fecaca; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.2); }

        .btn-outline-white {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 28px;
            background: transparent; color: white;
            font-weight: 600; font-size: 14px;
            border: 2px solid rgba(255,255,255,0.7);
            border-radius: 999px;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .btn-outline-white:hover { background: white; color: #b91c1c; transform: translateY(-2px); }
    </style>
</head>
<body>

    <!-- ══ HEADER ════════════════════════════════════════════════════ -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">

            <!-- Logo -->
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 bg-[#b91c1c] flex items-center justify-center rounded-full pulse-glow">
                    <img src="{{ asset('gallery/character.png') }}" class="h-7 w-7 object-contain">
                </div>
                <div>
                    <span class="font-bold text-xl text-[#b91c1c] leading-none block">B.A.S.I.C</span>
                    <span class="text-xs text-gray-400 leading-none">Blood Availability System with Integrated Controls</span>
                </div>
            </div>

            <!-- Nav -->
            <nav class="hidden md:flex items-center gap-2">
                <a href="{{ url('/') }}"
                   class="nav-item px-4 py-2 bg-[#b91c1c] text-white font-semibold rounded-full text-sm flex items-center gap-2 shadow-md">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="{{ route('hospitals.centers') }}"
                   class="nav-item px-4 py-2 text-gray-700 hover:text-[#b91c1c] font-medium rounded-full text-sm flex items-center gap-2 hover:bg-red-50 transition-all">
                    <i class="fas fa-map-marker-alt"></i> Locations
                </a>
                <a href="{{ route('contact') }}"
                   class="nav-item px-4 py-2 text-gray-700 hover:text-[#b91c1c] font-medium rounded-full text-sm flex items-center gap-2 hover:bg-red-50 transition-all">
                    <i class="fas fa-envelope"></i> Contact
                </a>
            </nav>

            <!-- Auth buttons -->
            <div class="flex items-center gap-2">
                <a href="/login"
                   class="px-5 py-2 text-sm font-bold text-white bg-[#b91c1c] rounded-full hover:bg-[#991b1b] transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="{{ route('signup.form') }}"
                   class="px-5 py-2 text-sm font-bold border-2 border-[#b91c1c] text-[#b91c1c] rounded-full hover:bg-[#b91c1c] hover:text-white transition-all flex items-center gap-2">
                    <i class="fas fa-user-plus"></i> Sign Up
                </a>
            </div>
        </div>
    </header>

    <!-- ══ HERO ═══════════════════════════════════════════════════════ -->
    <section class="hero-section py-20 md:py-0 md:min-h-screen flex items-center">
        <!-- BG orbs -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-16 left-8 w-20 h-20 bg-white opacity-10 rounded-full pulse-glow"></div>
            <div class="absolute bottom-32 right-16 w-16 h-16 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay:0.5s"></div>
            <div class="absolute top-1/3 right-1/3 w-24 h-24 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay:1s"></div>
            <div class="absolute bg-gradient-radial w-full h-full"></div>
        </div>

        <div class="container mx-auto px-6 py-12 flex flex-col md:flex-row items-center justify-between relative z-10 gap-12">

            <!-- Left — text -->
            <div class="w-full md:w-1/2 slide-up">
                <span style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);color:white;font-size:12px;font-weight:600;padding:5px 14px;border-radius:999px;letter-spacing:1px;text-transform:uppercase;margin-bottom:20px;">
                    <i class="fas fa-tint" style="color:#fca5a5;"></i> Blood Management Platform
                </span>

                <h1 class="text-5xl md:text-6xl font-extrabold text-white leading-tight mb-5 drop-shadow-lg">
                    SAVE LIVES<br>
                    <span style="color:#fecaca;">WITH B.A.S.I.C</span>
                </h1>

                <p class="text-white/75 text-base leading-relaxed mb-8 max-w-lg">
                    Join our community of blood donors and make a difference today. Every donation can save up to three lives.
                    B.A.S.I.C ensures blood is available, timely, and effective — optimizing inventory and enhancing coordination for better patient outcomes.
                </p>

                <div class="flex flex-wrap gap-3 mb-12">
                    <a href="{{ route('signup.form') }}" class="btn-white">
                        <i class="fas fa-tint"></i> Become a Donor
                    </a>
                    <a href="{{ route('hospitals.centers') }}" class="btn-outline-white">
                        <i class="fas fa-search"></i> Find a Center
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 max-w-md">
                    <div class="stat-card slide-up" style="animation-delay:0.2s">
                        <div class="text-2xl font-extrabold text-white">{{ number_format($activeDonors) }}</div>
                        <div class="text-xs text-white/60 mt-1">Active Donors</div>
                    </div>
                    <div class="stat-card slide-up" style="animation-delay:0.35s">
                        <div class="text-2xl font-extrabold text-white">{{ number_format($livesSaved) }}</div>
                        <div class="text-xs text-white/60 mt-1">Lives Saved</div>
                    </div>
                    
                </div>
            </div>

            <!-- Right — 3D cube -->
            <div class="w-full md:w-1/2 flex flex-col items-center slide-up" style="animation-delay:0.15s">
                <p style="font-size:11px;letter-spacing:3px;text-transform:uppercase;color:rgba(255,255,255,0.5);margin-bottom:10px;">Blood Donation Facts</p>
                <h3 class="text-2xl font-bold text-white text-center mb-6">Did You Know?</h3>

                <div class="scene">
                    <div class="cube" id="cube">
                        <div class="cube-face cube-face-front">
                            <div class="cube-face-number">1</div>
                            <img src="{{ asset('gallery/img1.png') }}" alt="Fact 1">
                            <div class="cube-title">Did you know that?</div>
                        </div>
                        <div class="cube-face cube-face-back">
                            <div class="cube-face-number">2</div>
                            <img src="{{ asset('gallery/img2.png') }}" alt="Fact 2">
                            <div class="cube-title">Did you know that?</div>
                        </div>
                        <div class="cube-face cube-face-right">
                            <div class="cube-face-number">3</div>
                            <img src="{{ asset('gallery/img3.png') }}" alt="Fact 3">
                            <div class="cube-title">Did you know that?</div>
                        </div>
                        <div class="cube-face cube-face-left">
                            <div class="cube-face-number">4</div>
                            <img src="{{ asset('gallery/rarest_blood.png') }}" alt="Fact 4">
                            <div class="cube-title">Did you know that?</div>
                        </div>
                    </div>
                </div>

                <div style="display:flex;gap:12px;margin-top:24px;">
                    <div class="cube-btn" id="prevBtn" title="Previous"><i class="fas fa-arrow-left text-sm"></i></div>
                    <div class="cube-btn" id="nextBtn" title="Next"><i class="fas fa-arrow-right text-sm"></i></div>
                    <div class="cube-btn" id="spinBtn" title="Auto-spin"><i class="fas fa-sync-alt text-sm"></i></div>
                </div>
                <p style="color:rgba(255,255,255,0.45);font-size:12px;margin-top:12px;">
                    <i class="fas fa-hand-pointer mr-1"></i> Click image to zoom
                </p>
            </div>
        </div>
    </section>

    <!-- ══ WHY DONATE ════════════════════════════════════════════════ -->
    <section class="py-20 relative z-10">
        <div class="container mx-auto px-6">

            <div class="text-center mb-14 slide-up">
                <p style="font-size:12px;letter-spacing:3px;text-transform:uppercase;color:#b91c1c;font-weight:600;margin-bottom:8px;">Make a Difference</p>
                <h2 class="text-4xl font-extrabold text-[#b91c1c] mb-3">Why Donate Blood?</h2>
                <p class="text-gray-600 max-w-xl mx-auto text-sm leading-relaxed">Your donation can make a significant impact in someone's life. Here's why you should consider becoming a donor.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                <div class="feature-card slide-up" style="animation-delay:0.1s">
                    <div class="feature-icon">
                        <i class="fas fa-heartbeat text-2xl text-[#b91c1c]"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Save Lives</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">A single donation can save up to three lives. Your contribution matters more than you know.</p>
                </div>

                <div class="feature-card slide-up" style="animation-delay:0.2s">
                    <div class="feature-icon">
                        <i class="fas fa-stethoscope text-2xl text-[#b91c1c]"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Health Benefits</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Donating blood can help reduce iron overload and improve your cardiovascular health.</p>
                </div>

                <div class="feature-card slide-up" style="animation-delay:0.3s">
                    <div class="feature-icon">
                        <i class="fas fa-users text-2xl text-[#b91c1c]"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Community Support</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Join a growing community of donors making a tangible difference in people's lives every day.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ══ CTA ════════════════════════════════════════════════════════ -->
    <section class="cta-section py-20 relative z-10">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-8 left-12 w-16 h-16 bg-white opacity-10 rounded-full pulse-glow"></div>
            <div class="absolute bottom-8 right-16 w-12 h-12 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay:0.8s"></div>
        </div>
        <div class="container mx-auto px-6 text-center relative z-10 slide-up">
            <p style="font-size:11px;letter-spacing:3px;text-transform:uppercase;color:rgba(255,255,255,0.5);margin-bottom:10px;">Join Us Today</p>
            <h2 class="text-4xl font-extrabold text-white mb-4">Ready to Make a Difference?</h2>
            <p class="text-white/70 text-base mb-10 max-w-xl mx-auto leading-relaxed">
                Join thousands of donors who are saving lives every day. Register now and be part of something bigger.
            </p>
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="{{ route('signup.form') }}" class="btn-white">
                    <i class="fas fa-tint"></i> Register as a Donor
                </a>
                <a href="/login" class="btn-outline-white">
                    <i class="fas fa-sign-in-alt"></i> Log In
                </a>
            </div>
        </div>
    </section>

    <!-- ══ FOOTER ════════════════════════════════════════════════════ -->
    <footer class="bg-gray-900 text-white py-14">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-10">

                <!-- Brand -->
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-[#b91c1c] rounded-full flex items-center justify-center pulse-glow">
                            <img src="{{ asset('gallery/character.png') }}" class="h-6 w-6 object-contain">
                        </div>
                        <div>
                            <p class="font-bold text-lg text-white leading-none">B.A.S.I.C</p>
                            <p class="text-xs text-gray-500">Blood Availability System with Integrated Controls</p>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">Connecting blood donors with those in need. Together, we can save lives and build healthier communities.</p>
                    <p class="text-xs text-gray-600 mt-3">For thesis purposes only.</p>
                </div>

                <!-- Quick links -->
                <div>
                    <h4 class="text-base font-bold mb-5 text-white">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/') }}" class="footer-link text-gray-400 text-sm flex items-center gap-2"><i class="fas fa-home text-[#b91c1c] text-xs"></i> Home</a></li>
                        <li><a href="{{ route('hospitals.centers') }}" class="footer-link text-gray-400 text-sm flex items-center gap-2"><i class="fas fa-map-marker-alt text-[#b91c1c] text-xs"></i> Find a Center</a></li>
                        <li><a href="{{ route('contact') }}" class="footer-link text-gray-400 text-sm flex items-center gap-2"><i class="fas fa-envelope text-[#b91c1c] text-xs"></i> Contact Us</a></li>
                        <li><a href="/login" class="footer-link text-gray-400 text-sm flex items-center gap-2"><i class="fas fa-sign-in-alt text-[#b91c1c] text-xs"></i> Login</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-base font-bold mb-5 text-white">Contact Us</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3 text-sm text-gray-400">
                            <i class="fas fa-map-marker-alt text-[#b91c1c] mt-0.5 shrink-0"></i>
                            San Juan Ilog Pugad Rizal Ave, Taytay, 1920 Rizal
                        </li>
                        <li class="flex items-center gap-3 text-sm text-gray-400">
                            <i class="fas fa-phone text-[#b91c1c] shrink-0"></i>
                            8286-2928 / 8658-6992
                        </li>
                        <li class="flex items-center gap-3 text-sm text-gray-400">
                            <i class="fas fa-envelope text-[#b91c1c] shrink-0"></i>
                            inquirenow@basicph.site
                        </li>
                    </ul>

                    <div class="flex gap-3 mt-5">
                        <div class="social-btn"><i class="fab fa-facebook-f text-sm"></i></div>
                        <div class="social-btn"><i class="fab fa-twitter text-sm"></i></div>
                        <div class="social-btn"><i class="fab fa-instagram text-sm"></i></div>
                        <div class="social-btn"><i class="fab fa-linkedin-in text-sm"></i></div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-6 text-center text-gray-500 text-sm">
                &copy; 2025 B.A.S.I.C. All rights reserved. &nbsp;·&nbsp;
                <span class="text-[#b91c1c]">Thesis Project</span>
            </div>
        </div>
    </footer>

    <!-- ══ IMAGE MODAL ═══════════════════════════════════════════════ -->
    <div id="imageModal" class="modal">
        <span class="modal-close" onclick="closeModal()">&times;</span>
        <img class="modal-content" id="modalImage" src="" alt="Enlarged view">
    </div>

    @include('partials.chat')

    <script>
    // ── 3D Cube (all original logic preserved) ──────────────────────
    const cube     = document.getElementById('cube');
    const prevBtn  = document.getElementById('prevBtn');
    const nextBtn  = document.getElementById('nextBtn');
    const spinBtn  = document.getElementById('spinBtn');
    const cubeFaces = document.querySelectorAll('.cube-face');
    const modal     = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');

    let currentRotation = 0;
    let isSpinning = false;

    updateCubeRotation();

    prevBtn.addEventListener('click', () => { currentRotation -= 90; updateCubeRotation(); });
    nextBtn.addEventListener('click', () => { currentRotation += 90; updateCubeRotation(); });

    spinBtn.addEventListener('click', () => {
        if (!isSpinning) {
            isSpinning = true;
            spinBtn.innerHTML = '<i class="fas fa-stop text-sm"></i>';
            const si = setInterval(() => { currentRotation += 90; updateCubeRotation(); }, 800);
            setTimeout(() => {
                clearInterval(si); isSpinning = false;
                spinBtn.innerHTML = '<i class="fas fa-sync-alt text-sm"></i>';
            }, 4000);
        }
    });

    function updateCubeRotation() {
        cube.style.transform = `translateZ(-130px) rotateY(${currentRotation}deg)`;
    }

    cubeFaces.forEach(face => {
        face.addEventListener('click', () => {
            modalImage.src = face.querySelector('img').src;
            modal.style.display = 'flex';
        });
    });

    function closeModal() { modal.style.display = 'none'; }
    window.onclick = e => { if (e.target === modal) closeModal(); };

    setInterval(() => {
        if (!isSpinning) { currentRotation += 90; updateCubeRotation(); }
    }, 10000);

    // ── Slide-up on scroll ──────────────────────────────────────────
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
    }, { threshold: 0.1 });

    document.querySelectorAll('.slide-up').forEach(el => obs.observe(el));
    </script>

</body>
</html>