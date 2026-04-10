@extends('layouts.app')
@section('title', 'Donation History')
@push('styles')
<style>nav.bg-red-600 { display: none !important; }</style>
@endpush
@section('content')
@php
  use Carbon\Carbon;
  $totalCount   = $donations->count();
  $totalQty     = $donations->sum('quantity');
  $latest       = optional($donations->sortByDesc('donated_at')->first())->donated_at;
  $latestPretty = $latest ? Carbon::parse($latest)->format('M d, Y') : '—';
  $fmt = fn($d) => $d ? Carbon::parse($d)->format('M d, Y') : 'N/A';
@endphp
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
body { font-family:'Poppins',sans-serif; background:linear-gradient(to bottom,#fecaca,#fee2e2,#fef2f2); min-height:100vh; margin:0; padding:0; }
.custom-cursor,.pulse-glow,.slide-up,.hover-scale,.notif-box,.nav-item,.glass,.glass-strong,.bg-gradient-radial,.logout-btn,.thin-scroll,.chip { /* same as original */ }
.pulse-glow { animation:pulse-glow 2s infinite; }
@keyframes pulse-glow { 0%{box-shadow:0 0 5px rgba(185,28,28,.3)} 50%{box-shadow:0 0 20px rgba(185,28,28,.6),0 0 30px rgba(185,28,28,.4)} 100%{box-shadow:0 0 5px rgba(185,28,28,.3)} }
.slide-up { animation:slideUp .6s ease-out forwards; opacity:0; transform:translateY(30px); }
@keyframes slideUp { to { opacity:1; transform:translateY(0); } }
.hover-scale { transition:all .3s cubic-bezier(.68,-.55,.27,1.55); }
.hover-scale:hover { transform:translateY(-5px) scale(1.02); }
.notif-box { width:360px; max-width:90vw; }
.nav-item { position:relative; overflow:hidden; }
.nav-item::before { content:''; position:absolute; top:0; left:-100%; width:100%; height:100%; background:linear-gradient(90deg,transparent,rgba(255,255,255,.2),transparent); transition:left .5s; }
.nav-item:hover::before { left:100%; }
.glass { background:linear-gradient(135deg,rgba(255,255,255,.9),rgba(255,255,255,.7)); backdrop-filter:saturate(160%) blur(12px); border:1px solid rgba(255,255,255,.5); }
.glass-strong { background:linear-gradient(135deg,rgba(255,255,255,.95),rgba(255,255,255,.85)); backdrop-filter:saturate(180%) blur(16px); border:1px solid rgba(255,255,255,.6); }
.bg-gradient-radial { background:radial-gradient(circle,rgba(255,255,255,.4) 0%,rgba(255,255,255,0) 70%); }
.logout-btn { position:relative; overflow:hidden; }
.logout-btn::before { content:''; position:absolute; top:0; left:-100%; width:100%; height:100%; background:linear-gradient(90deg,transparent,rgba(255,255,255,.2),transparent); transition:left .5s; }
.logout-btn:hover::before { left:100%; }
.thin-scroll::-webkit-scrollbar { width:8px; height:8px; }
.thin-scroll::-webkit-scrollbar-track { background:rgba(0,0,0,.04); border-radius:999px; }
.thin-scroll::-webkit-scrollbar-thumb { background:linear-gradient(to bottom,rgba(185,28,28,.5),rgba(185,28,28,.3)); border-radius:999px; }
.thin-scroll::-webkit-scrollbar-thumb:hover { background:linear-gradient(to bottom,rgba(185,28,28,.7),rgba(185,28,28,.5)); }
.thin-scroll { scrollbar-width:thin; scrollbar-color:rgba(185,28,28,.35) rgba(0,0,0,.04); }
.chip { display:inline-flex; align-items:center; padding:.375rem .75rem; border-radius:9999px; font-size:.75rem; font-weight:600; transition:all .3s ease; }
.chip:hover { transform:scale(1.05); }

/* === FIXES === */
/* Stat cards: pure white so icon circles are visible */
.stat-card { background:#ffffff; border:1px solid rgba(185,28,28,.1); transition:all .3s ease; }
.stat-card:hover { transform:translateY(-5px); box-shadow:0 20px 40px rgba(185,28,28,.15); }

/* Icon circles: solid red shades — white icons clearly visible */
.stat-icon { width:4rem; height:4rem; border-radius:9999px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.stat-icon-donations { background:#b91c1c; box-shadow:0 4px 14px rgba(185,28,28,.45); }
.stat-icon-quantity   { background:#991b1b; box-shadow:0 4px 14px rgba(153,27,27,.45); }
.stat-icon-date       { background:#7f1d1d; box-shadow:0 4px 14px rgba(127,29,29,.45); }

/* Table rows */
.table-row { transition:all .3s ease; }
.table-row:hover { background:rgba(254,226,226,.85) !important; transform:translateX(5px); }

/* CTA section: light so button text is readable */
.cta-section { background:linear-gradient(135deg,#fff5f5 0%,#fee2e2 60%,#fecaca 100%); border:1.5px solid rgba(185,28,28,.18); }

/* CTA button: white fill / red text — clearly visible; inverts on hover */
.cta-drive-btn { display:inline-flex; align-items:center; gap:.6rem; background:#ffffff; color:#b91c1c; border:2px solid #b91c1c; padding:.875rem 2rem; border-radius:9999px; font-size:1.05rem; font-weight:700; transition:all .3s ease; white-space:nowrap; box-shadow:0 4px 14px rgba(185,28,28,.18); text-decoration:none; }
.cta-drive-btn:hover { background:#b91c1c; color:#ffffff; box-shadow:0 8px 24px rgba(185,28,28,.4); transform:scale(1.05); }

@keyframes countUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
.counter { animation:countUp .6s ease-out forwards; }
</style>

<div class="min-h-screen m-0 p-0">
<!-- ===== HEADER (unchanged) ===== -->
<header class="bg-white shadow-md sticky top-0 z-50 w-screen -ml-0">
  <div class="w-full px-6 py-4 flex justify-between items-center max-w-none">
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
        <p class="font-semibold text-gray-800">{{ Auth::user()->name ?? 'Donor' }}</p>
      </div>
      @if(Auth::check() && Auth::user()->profile_picture)
        <img src="{{ asset('storage/'.Auth::user()->profile_picture) }}" alt="Profile Picture" class="w-10 h-10 rounded-full object-cover border-2 border-[#b91c1c] shadow-md pulse-glow">
      @else
        <div class="w-10 h-10 bg-[#fee2e2] rounded-full flex items-center justify-center border-2 border-[#b91c1c] shadow-md pulse-glow">
          <i class="fas fa-user text-[#b91c1c] text-lg"></i>
        </div>
      @endif
      <div class="relative">
        <button id="donorNotifBtn" type="button" class="relative w-11 h-11 rounded-full bg-white border-2 border-[#b91c1c] text-[#b91c1c] flex items-center justify-center shadow-md hover:bg-red-50 transition">
          <i class="fas fa-bell text-lg"></i>
          <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold min-w-[18px] h-[18px] px-1 rounded-full flex items-center justify-center leading-none"></span>
        </button>
        <div id="donorNotifBox" class="notif-box hidden absolute right-0 top-full mt-3 bg-white rounded-2xl shadow-2xl border border-red-100 z-50 overflow-hidden" style="width:360px;max-width:90vw;">
          <div class="px-4 py-4 bg-red-700 text-white">
            <h3 class="font-bold text-lg text-white">Blood Alerts</h3>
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
            @else
              <div class="p-4 text-sm text-gray-500">No compatible critical blood alerts right now.</div>
            @endif
                <div class="p-4 bg-red-50">
                  <a href="{{ route('hospitals.centers') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-red-600 text-white rounded-xl font-bold hover:bg-red-700 hover:shadow-xl transition-all duration-300">
                    <i class="fas fa-location-dot"></i> Find Donation Center
                  </a>
                </div>
          </div>
        </div>
      </div>
      <form action="{{ route('logout') }}" method="POST" class="inline">
        @csrf
        <button type="submit" class="logout-btn flex items-center gap-2 px-4 py-2 bg-[#b91c1c] text-white rounded-full hover:bg-[#991b1b] transition-all duration-300 hover:shadow-lg" onclick="return confirm('Are you sure you want to logout?')">
          <i class="fas fa-sign-out-alt"></i>
          <span class="hidden sm:inline">Logout</span>
        </button>
      </form>
    </div>
  </div>
</header>

<!-- Animated Background -->
<div class="fixed inset-0 overflow-hidden pointer-events-none">
  <div class="absolute top-20 left-10 w-20 h-20 bg-white opacity-10 rounded-full pulse-glow"></div>
  <div class="absolute bottom-40 right-20 w-16 h-16 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay:.5s;"></div>
  <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay:1s;"></div>
  <div class="absolute bg-gradient-radial w-full h-full"></div>
</div>

<!-- ===== NAV (unchanged) ===== -->
<nav class="bg-[#b91c1c] shadow-2xl relative z-10 w-screen -ml-0">
  <div class="w-full px-6 max-w-none">
    <div class="flex justify-center space-x-8 py-6">
      <a href="{{ route('donor.dashboard') }}" class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2"><i class="fas fa-tachometer-alt text-lg"></i> Dashboard</a>
      <a href="{{ route('donor.rewards') }}" class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2"><i class="fas fa-gift text-lg"></i> Rewards</a>
      <a href="{{ route('donor.history') }}" class="nav-item px-6 py-3 bg-white text-[#b91c1c] font-semibold rounded-full transition-all duration-300 flex items-center gap-2 shadow-lg"><i class="fas fa-history text-lg"></i> History</a>
      <a href="{{ route('donor.schedule') }}" class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2"><i class="fas fa-calendar-plus text-lg"></i> Donation Schedule</a>
      <a href="{{ route('donor.profile') }}" class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2"><i class="fas fa-user-circle text-lg"></i> Profile</a>
      <a href="{{ route('donor.inbox') }}" class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2 relative">
        <i class="fas fa-inbox text-lg"></i> Inbox
        <span class="absolute -top-2 -right-2 bg-yellow-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">!</span>
      </a>
    </div>
  </div>
</nav>

<!-- ===== MAIN CONTENT ===== -->
<div class="max-w-7xl mx-auto px-6 py-8 relative z-10">
  <!-- Breadcrumb -->
  <div class="mb-6 slide-up">
    <div class="flex items-center gap-2 text-sm text-gray-600">
      <a href="{{ route('donor.dashboard') }}" class="hover:text-[#b91c1c] transition-colors"><i class="fas fa-home"></i> Home</a>
      <span>›</span>
      <span class="text-gray-900 font-medium">Donation History</span>
    </div>
  </div>

  <!-- Page Title -->
  <div class="mb-8 slide-up" style="animation-delay:.1s;">
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
      <div>
        <h1 class="text-4xl md:text-5xl font-bold text-[#b91c1c] mb-2 drop-shadow-lg flex items-center gap-3">
          <i class="fas fa-history"></i> Donation History
        </h1>
        <p class="text-lg text-gray-700">Track your donations, quantities, and expiry details</p>
      </div>
      <div class="flex items-center gap-3">
        @if(Route::has('donations.export'))
          <a href="{{ route('donations.export', request()->query()) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white border-2 border-[#b91c1c] text-[#b91c1c] rounded-xl hover:bg-[#b91c1c] hover:text-white transition-all duration-300 font-semibold shadow-lg">
            <i class="fas fa-file-export"></i><span class="hidden sm:inline">Export CSV</span>
          </a>
        @endif
      </div>
    </div>
  </div>

  <!-- FIX: STAT CARDS — white bg + solid red icon circles -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
    <div class="stat-card rounded-3xl p-6 shadow-lg slide-up hover-scale" style="animation-delay:.2s;">
      <div class="flex items-center gap-4">
        <div class="stat-icon stat-icon-donations">
          <i class="fas fa-hand-holding-heart text-white text-2xl"></i>
        </div>
        <div>
          <div class="text-sm text-gray-500 font-medium">Total Donations</div>
          <div class="counter text-4xl font-extrabold text-gray-900 mt-1">{{ $totalCount }}</div>
        </div>
      </div>
    </div>
    <div class="stat-card rounded-3xl p-6 shadow-lg slide-up hover-scale" style="animation-delay:.3s;">
      <div class="flex items-center gap-4">
        <div class="stat-icon stat-icon-quantity pulse-glow">
          <i class="fas fa-tint text-white text-2xl"></i>
        </div>
        <div>
          <div class="text-sm text-gray-500 font-medium">Total Quantity (Units)</div>
          <div class="counter text-4xl font-extrabold text-gray-900 mt-1">{{ number_format($totalQty, 0) }}</div>
        </div>
      </div>
    </div>
    <div class="stat-card rounded-3xl p-6 shadow-lg slide-up hover-scale" style="animation-delay:.4s;">
      <div class="flex items-center gap-4">
        <div class="stat-icon stat-icon-date">
          <i class="fas fa-calendar-check text-white text-2xl"></i>
        </div>
        <div>
          <div class="text-sm text-gray-500 font-medium">Last Donation</div>
          <div class="counter text-2xl font-extrabold text-gray-900 mt-1">{{ $latestPretty }}</div>
        </div>
      </div>
    </div>
  </div>

  @if($donations->isEmpty())
    <div class="glass-strong rounded-3xl p-16 text-center shadow-2xl slide-up" style="animation-delay:.5s;">
      <div class="mx-auto w-32 h-32 rounded-full bg-gradient-to-br from-[#fee2e2] to-[#fecaca] text-[#b91c1c] grid place-items-center mb-6 pulse-glow">
        <i class="fas fa-tint text-5xl"></i>
      </div>
      <h3 class="text-3xl font-bold text-gray-900 mb-3">No donation records yet</h3>
      <p class="text-gray-600 text-lg mb-8 max-w-md mx-auto">Start your journey as a life-saver. Donate blood and track your contributions to the community.</p>
      <a href="{{ url('/drives') }}" class="cta-drive-btn"><i class="fas fa-hand-holding-heart text-xl"></i> Find a Blood Drive</a>
    </div>
  @else

    <!-- FIX: TABLE — bold white header text, dark body text -->
    <div class="hidden md:block glass-strong rounded-3xl shadow-2xl overflow-hidden slide-up" style="animation-delay:.5s;">
      <div class="overflow-auto thin-scroll">
        <table class="w-full text-sm">
          <thead class="bg-red-700 sticky top-0 z-10">
            <tr>
              <th class="p-4 text-left" style="color:#ffffff;font-weight:900;font-size:.9rem;letter-spacing:.1em;text-transform:uppercase;text-shadow:0 1px 2px rgba(0,0,0,0.3);">
                <i class="fas fa-calendar mr-2"></i>Date
              </th>
              <th class="p-4 text-left" style="color:#ffffff;font-weight:900;font-size:.9rem;letter-spacing:.1em;text-transform:uppercase;text-shadow:0 1px 2px rgba(0,0,0,0.3);">
                <i class="fas fa-tint mr-2"></i>Blood Type
              </th>
              <th class="p-4 text-left" style="color:#ffffff;font-weight:900;font-size:.9rem;letter-spacing:.1em;text-transform:uppercase;text-shadow:0 1px 2px rgba(0,0,0,0.3);">
                <i class="fas fa-flask mr-2"></i>Quantity
              </th>
            </tr>
          </thead>
          <tbody style="background:rgba(255,255,255,.92);">
            @foreach($donations as $index => $donation)
              @php
                $donated   = $fmt($donation->donated_at);
                $expiry    = $donation->expiry_date ? Carbon::parse($donation->expiry_date) : null;
                $expiryStr = $expiry ? $expiry->format('M d, Y') : 'N/A';
                $status    = 'Active';
                $badge     = 'bg-green-100 text-green-700 border border-green-200';
                $icon      = 'fa-check-circle';
                if($expiry && $expiry->isPast()){ $status='Expired'; $badge='bg-red-100 text-red-700 border border-red-200'; $icon='fa-times-circle'; }
                elseif($expiry && $expiry->isBetween(now(), now()->addDays(7))){ $status='Expiring Soon'; $badge='bg-yellow-100 text-yellow-700 border border-yellow-200'; $icon='fa-exclamation-triangle'; }
              @endphp
              <tr class="table-row border-b border-gray-200 bg-white" style="animation-delay:{{ 0.6+($index*0.05) }}s;">
                <td class="p-4">
                  <div class="flex items-center gap-2">
                    <i class="far fa-calendar text-[#b91c1c]"></i>
                    <span style="font-weight:600;color:#111827;">{{ $donated }}</span>
                  </div>
                </td>
                <td class="p-4">
                  <span class="chip border border-[#b91c1c] shadow-sm" style="background:linear-gradient(to right,#fee2e2,#fecaca);color:#991b1b;">
                    <i class="fas fa-tint mr-1"></i>{{ $donation->blood_type ?? 'N/A' }}
                  </span>
                </td>
                <td class="p-4">
                  <span style="font-weight:700;color:#111827;font-size:.95rem;">{{ $donation->quantity ?? 'N/A' }}</span>
                  <span style="color:#6b7280;font-size:.8rem;margin-left:.25rem;">units</span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <!-- Mobile Cards -->
    <div class="md:hidden space-y-4">
      @foreach($donations as $index => $donation)
        @php
          $expiry = $donation->expiry_date ? Carbon::parse($donation->expiry_date) : null;
          $status = 'Active'; $badge='bg-green-100 text-green-700 border border-green-200'; $icon='fa-check-circle';
          if($expiry && $expiry->isPast()){ $status='Expired'; $badge='bg-red-100 text-red-700 border border-red-200'; $icon='fa-times-circle'; }
          elseif($expiry && $expiry->isBetween(now(), now()->addDays(7))){ $status='Expiring Soon'; $badge='bg-yellow-100 text-yellow-700 border border-yellow-200'; $icon='fa-exclamation-triangle'; }
        @endphp
        <div class="glass-strong rounded-2xl p-5 shadow-lg hover-scale slide-up" style="animation-delay:{{ 0.5+($index*0.1) }}s;">
          <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
              <i class="far fa-calendar text-[#b91c1c]"></i>
              <span class="font-bold text-gray-900">{{ $fmt($donation->donated_at) }}</span>
            </div>
            <span class="chip border border-[#b91c1c]" style="background:linear-gradient(to right,#fee2e2,#fecaca);color:#991b1b;">
              <i class="fas fa-tint mr-1"></i>{{ $donation->blood_type ?? 'N/A' }}
            </span>
          </div>
          <div class="space-y-2 text-sm">
            <div class="flex items-center justify-between">
              <span class="text-gray-600">Quantity:</span>
              <span class="font-bold text-gray-900">{{ $donation->quantity ?? 'N/A' }} <span class="text-xs text-gray-500">units</span></span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-gray-600">Expiry Date:</span>
              <span class="font-semibold text-gray-700">{{ $donation->expiry_date ? $fmt($donation->expiry_date) : 'N/A' }}</span>
            </div>
          </div>
          <div class="mt-3 pt-3 border-t border-gray-200">
            <span class="chip {{ $badge }} shadow-sm"><i class="fas {{ $icon }} mr-1"></i>{{ $status }}</span>
          </div>
        </div>
      @endforeach
    </div>

    <!-- Pagination -->
    @if(method_exists($donations,'hasPages') && $donations->hasPages())
      <div class="mt-8 flex justify-center slide-up" style="animation-delay:1s;">
        <div class="glass-strong rounded-2xl px-6 py-3 shadow-lg">{{ $donations->onEachSide(1)->links() }}</div>
      </div>
    @endif

  @endif
</div>
</div>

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

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script>
document.addEventListener('DOMContentLoaded', function() {
  const slideUpElements = document.querySelectorAll('.slide-up');
  const slideUpObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry, index) => {
      if (entry.isIntersecting) {
        setTimeout(() => { entry.target.style.opacity='1'; entry.target.style.transform='translateY(0)'; }, index * 50);
        slideUpObserver.unobserve(entry.target);
      }
    });
  });
  slideUpElements.forEach(el => slideUpObserver.observe(el));

  const counters = document.querySelectorAll('.counter');
  const animateCounter = (counter) => {
    const target = parseInt(counter.textContent.replace(/,/g,'')) || 0;
    const increment = target / 50;
    let current = 0;
    const timer = setInterval(() => {
      current += increment;
      if (current >= target) { counter.textContent = target.toLocaleString(); clearInterval(timer); }
      else { counter.textContent = Math.ceil(current).toLocaleString(); }
    }, 20);
  };
  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => { if (entry.isIntersecting) { animateCounter(entry.target); counterObserver.unobserve(entry.target); } });
  });
  counters.forEach(c => counterObserver.observe(c));

  const tableRows = document.querySelectorAll('.table-row');
  tableRows.forEach((row, index) => {
    row.style.opacity = '0';
    row.style.transform = 'translateX(-20px)';
    setTimeout(() => { row.style.transition = 'all 0.4s ease-out'; row.style.opacity = '1'; row.style.transform = 'translateX(0)'; }, 600 + (index * 50));
  });

  document.querySelectorAll('.stat-card').forEach(card => {
    card.addEventListener('mouseenter', function() { this.style.transform='translateY(-10px) scale(1.03)'; });
    card.addEventListener('mouseleave', function() { this.style.transform='translateY(0) scale(1)'; });
  });

  document.querySelectorAll('.chip').forEach(chip => {
    chip.addEventListener('mouseenter', function() { this.style.transform='scale(1.1)'; this.style.boxShadow='0 4px 12px rgba(185,28,28,.3)'; });
    chip.addEventListener('mouseleave', function() { this.style.transform='scale(1)'; this.style.boxShadow=''; });
  });

  const exportBtn = document.querySelector('a[href*="export"]');
  if (exportBtn) {
    exportBtn.addEventListener('click', function() {
      const icon = this.querySelector('i');
      if (icon) {
        icon.classList.remove('fa-file-export'); icon.classList.add('fa-spinner','fa-spin');
        setTimeout(() => { icon.classList.remove('fa-spinner','fa-spin'); icon.classList.add('fa-check'); setTimeout(() => { icon.classList.remove('fa-check'); icon.classList.add('fa-file-export'); }, 2000); }, 1000);
      }
    });
  }

  document.querySelectorAll('a[href*="drives"]').forEach(button => {
    button.addEventListener('click', function(e) {
      const ripple = document.createElement('span');
      const rect = this.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height);
      ripple.style.cssText = `position:absolute;width:${size}px;height:${size}px;left:${e.clientX-rect.left-size/2}px;top:${e.clientY-rect.top-size/2}px;background:rgba(185,28,28,.15);border-radius:50%;transform:scale(0);animation:ripple-effect 0.6s ease-out;pointer-events:none;`;
      this.style.position='relative'; this.style.overflow='hidden';
      this.appendChild(ripple);
      setTimeout(() => ripple.remove(), 600);
    });
  });

  document.querySelectorAll('.nav-item').forEach(link => {
    link.addEventListener('click', function() {
      if (!this.classList.contains('bg-white')) {
        const loader = document.createElement('div');
        loader.className = 'fixed inset-0 bg-black/20 backdrop-blur-sm z-50 flex items-center justify-center';
        loader.innerHTML = '<div class="glass-strong rounded-2xl p-8"><i class="fas fa-spinner fa-spin text-4xl text-[#b91c1c]"></i></div>';
        document.body.appendChild(loader);
      }
    });
  });

  const scrollToTop = document.createElement('button');
  scrollToTop.innerHTML = '<i class="fas fa-arrow-up"></i>';
  scrollToTop.className = 'fixed bottom-8 right-8 w-12 h-12 bg-[#b91c1c] text-white rounded-full shadow-2xl hover:bg-[#991b1b] transition-all duration-300 z-40 hidden';
  scrollToTop.style.transform = 'scale(0)';
  document.body.appendChild(scrollToTop);
  window.addEventListener('scroll', function() {
    if (window.scrollY > 300) { scrollToTop.classList.remove('hidden'); scrollToTop.style.transform='scale(1)'; }
    else { scrollToTop.style.transform='scale(0)'; setTimeout(() => scrollToTop.classList.add('hidden'), 300); }
  });
  scrollToTop.addEventListener('click', function() { window.scrollTo({top:0,behavior:'smooth'}); });

  setInterval(() => {
    const randomCounter = counters[Math.floor(Math.random() * counters.length)];
    if (randomCounter) { randomCounter.style.color='#b91c1c'; setTimeout(() => { randomCounter.style.color=''; }, 500); }
  }, 30000);

  setupDonorNotif();
});

function setupDonorNotif() {
  const btn = document.getElementById('donorNotifBtn');
  const box = document.getElementById('donorNotifBox');
  if (!btn || !box) return;
  btn.addEventListener('click', function(e) { e.stopPropagation(); box.classList.toggle('hidden'); });
  document.addEventListener('click', function(e) { if (!box.contains(e.target) && !btn.contains(e.target)) box.classList.add('hidden'); });
}

const s = document.createElement('style');
s.textContent = '@keyframes ripple-effect{to{transform:scale(4);opacity:0}} @keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.05)}}';
document.head.appendChild(s);
</script>
@endsection