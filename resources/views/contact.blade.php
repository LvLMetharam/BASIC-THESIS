@extends('layouts.app')

@section('title', 'Contact Us')

@push('styles')
<style>
    nav.bg-red-600 { display: none !important; }
</style>
@endpush

@section('content')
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

    .pulse-glow { animation: pulse-glow 2s infinite; }
    @keyframes pulse-glow {
        0%   { box-shadow: 0 0 5px rgba(185,28,28,0.3); }
        50%  { box-shadow: 0 0 20px rgba(185,28,28,0.6), 0 0 30px rgba(185,28,28,0.4); }
        100% { box-shadow: 0 0 5px rgba(185,28,28,0.3); }
    }

    .slide-up { animation: slideUp 0.6s ease-out forwards; opacity: 0; transform: translateY(30px); }
    @keyframes slideUp { to { opacity: 1; transform: translateY(0); } }

    .bg-gradient-radial { background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 70%); }

    .nav-item { position: relative; overflow: hidden; }
    .nav-item::before {
        content: ''; position: absolute; top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
        transition: left 0.5s;
    }
    .nav-item:hover::before { left: 100%; }

    .glass-strong {
        background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.85) 100%);
        backdrop-filter: saturate(180%) blur(16px);
        border: 1px solid rgba(255,255,255,0.6);
    }

    /* Contact card */
    .contact-card {
        background: linear-gradient(135deg, #ffffff 0%, #fff7f7 100%);
        border-left: 5px solid #b91c1c;
        border-radius: 24px;
        box-shadow: 0 20px 50px rgba(185,28,28,0.1);
    }

    /* Info cards */
    .info-card {
        background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
        border-left: 4px solid #b91c1c;
        border-radius: 16px;
        transition: all 0.3s ease;
    }
    .info-card:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(185,28,28,0.12); }

    /* Input */
    .input-field {
        width: 100%;
        padding: 12px 14px 12px 42px;
        border: 1px solid #fca5a5;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        background: white;
        color: #374151;
        transition: all 0.3s ease;
    }
    .input-field:focus {
        outline: none;
        border-color: #b91c1c;
        box-shadow: 0 0 0 3px rgba(185,28,28,0.12);
    }

    .textarea-field {
        width: 100%;
        padding: 12px 14px 12px 42px;
        border: 1px solid #fca5a5;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        background: white;
        color: #374151;
        resize: none;
        transition: all 0.3s ease;
    }
    .textarea-field:focus {
        outline: none;
        border-color: #b91c1c;
        box-shadow: 0 0 0 3px rgba(185,28,28,0.12);
    }

    .input-wrapper { position: relative; }
    .input-icon {
        position: absolute; left: 14px; top: 14px;
        color: #b91c1c; font-size: 13px;
        pointer-events: none;
    }
    .input-icon-centered {
        position: absolute; left: 14px; top: 50%;
        transform: translateY(-50%);
        color: #b91c1c; font-size: 13px;
        pointer-events: none;
    }

    /* Submit button */
    .btn-send {
        width: 100%;
        padding: 13px;
        background: linear-gradient(to right, #8B0000, #b91c1c, #991b1b);
        color: white;
        font-family: 'Poppins', sans-serif;
        font-size: 14px; font-weight: 700;
        border: none; border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(185,28,28,0.35);
        display: flex; align-items: center; justify-content: center; gap: 8px;
        position: relative; overflow: hidden;
    }
    .btn-send::before {
        content: ''; position: absolute; top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
        transition: left 0.5s;
    }
    .btn-send:hover::before { left: 100%; }
    .btn-send:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(185,28,28,0.45); }

    .logout-btn { position: relative; overflow: hidden; }
    .logout-btn::before {
        content: ''; position: absolute; top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }
    .logout-btn:hover::before { left: 100%; }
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
    <header class="bg-white shadow-md sticky top-0 z-50 w-full">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">

            <!-- Logo -->
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 bg-[#b91c1c] flex items-center justify-center rounded-full pulse-glow">
                    <img src="{{ asset('gallery/character.png') }}" alt="B.A.S.I.C Logo" class="h-7 w-7 object-contain">
                </div>
                <div>
                    <h1 class="text-xl font-bold text-[#b91c1c] leading-none">B.A.S.I.C</h1>
                    <p class="text-xs text-gray-500">Blood Management System</p>
                </div>
            </div>

            <!-- Nav -->
            <nav class="hidden md:flex items-center gap-2">
                <a href="{{ url('/') }}"
                   class="nav-item px-4 py-2 text-gray-700 hover:text-[#b91c1c] font-medium rounded-full text-sm flex items-center gap-2 hover:bg-red-50 transition-all">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="{{ route('hospitals.centers') }}"
                   class="nav-item px-4 py-2 text-gray-700 hover:text-[#b91c1c] font-medium rounded-full text-sm flex items-center gap-2 hover:bg-red-50 transition-all">
                    <i class="fas fa-map-marker-alt"></i> Locations
                </a>
                <a href="{{ route('contact') }}"
                   class="nav-item px-4 py-2 bg-[#b91c1c] text-white font-semibold rounded-full text-sm flex items-center gap-2 shadow-md">
                    <i class="fas fa-envelope"></i> Contact
                </a>
            </nav>

            <!-- Auth buttons -->
            <div class="flex items-center gap-2">
                <a href="/login"
                   class="px-5 py-2 text-sm font-bold text-white bg-[#b91c1c] rounded-full hover:bg-[#991b1b] transition-all shadow-md flex items-center gap-2">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="{{ route('signup.form') }}"
                   class="px-5 py-2 text-sm font-bold border-2 border-[#b91c1c] text-[#b91c1c] rounded-full hover:bg-[#b91c1c] hover:text-white transition-all flex items-center gap-2">
                    <i class="fas fa-user-plus"></i> Sign Up
                </a>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <div class="container mx-auto px-6 py-12 relative z-10">

        <!-- Page title -->
        <div class="text-center mb-10 slide-up">
            <p style="font-size:12px;letter-spacing:3px;text-transform:uppercase;color:#b91c1c;font-weight:600;margin-bottom:8px;">Get in Touch</p>
            <h2 class="text-4xl font-extrabold text-[#b91c1c] mb-3">
                <i class="fas fa-envelope mr-2"></i>Contact Us
            </h2>
            <p class="text-gray-600 max-w-xl mx-auto text-sm leading-relaxed">
                Have a question or concern? We'd love to hear from you. Send us a message and we'll get back to you as soon as possible.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-w-5xl mx-auto">

            <!-- Left: Info cards -->
            <div class="lg:col-span-1 flex flex-col gap-5 slide-up">

                <div class="info-card p-5">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center shrink-0">
                            <i class="fas fa-map-marker-alt text-[#b91c1c]"></i>
                        </div>
                        <p class="font-bold text-gray-800 text-sm">Our Location</p>
                    </div>
                    <p class="text-gray-500 text-xs leading-relaxed pl-13">
                        San Juan Ilog Pugad Rizal Ave,<br>Taytay, 1920 Rizal
                    </p>
                </div>

                <div class="info-card p-5">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center shrink-0">
                            <i class="fas fa-phone text-[#b91c1c]"></i>
                        </div>
                        <p class="font-bold text-gray-800 text-sm">Phone</p>
                    </div>
                    <p class="text-gray-500 text-xs leading-relaxed">
                        8286-2928 / 8658-6992
                    </p>
                </div>

                <div class="info-card p-5">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center shrink-0">
                            <i class="fas fa-envelope text-[#b91c1c]"></i>
                        </div>
                        <p class="font-bold text-gray-800 text-sm">Email</p>
                    </div>
                    <p class="text-gray-500 text-xs">inquirenow&#64;basicph.site</p>
                </div>

                <div class="info-card p-5">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center shrink-0">
                            <i class="fas fa-clock text-[#b91c1c]"></i>
                        </div>
                        <p class="font-bold text-gray-800 text-sm">Hours</p>
                    </div>
                    <div class="text-xs text-gray-500 space-y-1">
                        <div class="flex justify-between">
                            <span>Mon – Fri</span>
                            <span class="font-semibold text-gray-700">8AM – 5PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Saturday</span>
                            <span class="font-semibold text-gray-700">8AM – 12PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Sunday</span>
                            <span class="font-semibold text-red-500">Closed</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right: Form -->
            <div class="lg:col-span-2 slide-up" style="animation-delay:0.1s">
                <div class="contact-card p-8">

                    <h3 class="text-lg font-bold text-[#b91c1c] mb-6 flex items-center gap-2">
                        <i class="fas fa-paper-plane"></i> Send Us a Message
                    </h3>

                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 mb-6 flex items-center gap-3 text-sm">
                            <i class="fas fa-check-circle text-green-500 text-base"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                            <!-- Name -->
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-2 flex items-center gap-1">
                                    <i class="fas fa-user text-[#b91c1c]"></i> Your Name
                                </label>
                                <div class="input-wrapper">
                                    <i class="fas fa-user input-icon-centered"></i>
                                    <input type="text" name="name" placeholder="Juan dela Cruz"
                                           class="input-field" required
                                           value="{{ old('name') }}">
                                </div>
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-2 flex items-center gap-1">
                                    <i class="fas fa-envelope text-[#b91c1c]"></i> Your Email
                                </label>
                                <div class="input-wrapper">
                                    <i class="fas fa-envelope input-icon-centered"></i>
                                    <input type="email" name="email" placeholder="juan@example.com"
                                           class="input-field" required
                                           value="{{ old('email') }}">
                                </div>
                            </div>
                        </div>

                        <!-- Message -->
                        <div class="mb-6">
                            <label class="block text-xs font-semibold text-gray-700 mb-2 flex items-center gap-1">
                                <i class="fas fa-comment-dots text-[#b91c1c]"></i> Message
                            </label>
                            <div class="input-wrapper">
                                <i class="fas fa-comment-dots input-icon" style="top:14px;"></i>
                                <textarea name="message" rows="6"
                                          placeholder="Write your message here..."
                                          class="textarea-field" required>{{ old('message') }}</textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn-send">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>

                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- FOOTER -->
    <footer class="glass-strong border-t border-gray-200/50 mt-12 relative z-10">
        <div class="container mx-auto px-6 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-[#b91c1c] rounded-full flex items-center justify-center">
                        <img src="{{ asset('gallery/character.png') }}" alt="B.A.S.I.C" class="h-6 w-6 object-contain">
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">B.A.S.I.C</p>
                        <p class="text-xs text-gray-500">Blood Management System</p>
                    </div>
                </div>
                <div class="text-sm text-gray-600">
                    This website is for <span class="text-[#b91c1c] font-semibold">thesis purposes only.</span>
                </div>
                <div class="flex items-center gap-4 text-sm">
                    <a href="{{ url('/') }}" class="text-gray-600 hover:text-[#b91c1c] transition-colors flex items-center gap-1">
                        <i class="fas fa-home"></i> Home
                    </a>
                    <a href="{{ route('hospitals.centers') }}" class="text-gray-600 hover:text-[#b91c1c] transition-colors flex items-center gap-1">
                        <i class="fas fa-map-marker-alt"></i> Locations
                    </a>
                    <a href="/login" class="text-gray-600 hover:text-[#b91c1c] transition-colors flex items-center gap-1">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </div>
            </div>
        </div>
    </footer>

</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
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
    }, { threshold: 0.1 });
    document.querySelectorAll('.slide-up').forEach(el => obs.observe(el));
});
</script>
@endsection