@extends('layouts.app')

@section('title', 'Donation Schedules')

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

    .notif-box {
        width: 420px;
        max-width: 90vw;
    }

    /* Calendar card */
    .calendar-card {
        background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
        border-left: 5px solid #b91c1c;
        transition: all 0.3s ease;
    }

    /* Table card */
    .table-card {
        background: linear-gradient(135deg, #ffffff 0%, #fff7f7 100%);
        transition: all 0.3s ease;
    }

    .calendar-day {
        min-height: 140px;
        background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
        border: 1px solid #fecaca;
        transition: all 0.2s ease;
    }

    .calendar-day:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(185, 28, 28, 0.1);
        border-color: #b91c1c;
    }

    table thead tr {
        background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%);
    }

    table tbody tr {
        transition: background 0.2s ease;
    }

    table tbody tr:hover {
        background: #fff1f2;
    }

    .nav-active {
        background: white;
        color: #b91c1c;
        box-shadow: 0 4px 14px rgba(0,0,0,0.1);
    }
</style>

<div class="min-h-screen custom-cursor m-0 p-0">

    <!-- Floating background orbs (same as dashboard) -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-20 h-20 bg-white opacity-10 rounded-full pulse-glow"></div>
        <div class="absolute bottom-40 right-20 w-16 h-16 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 0.5s;"></div>
        <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay: 1s;"></div>
        <div class="absolute bg-gradient-radial w-full h-full"></div>
    </div>

    <!-- HEADER (same as dashboard) -->
    <header class="bg-white shadow-md sticky top-0 z-50 w-screen -ml-0">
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
                    <p class="font-semibold text-gray-800">{{ Auth::user()->name ?? 'Healthcare Worker' }}</p>
                </div>

               <div class="w-10 h-10 bg-[#fee2e2] rounded-full flex items-center justify-center border-2 border-[#b91c1c] shadow-md pulse-glow">
    <i class="fas fa-user-md text-[#b91c1c] text-lg"></i>
</div>

                @php
                    $notifCount = ($expiredCount ?? 0) + ($expiringSoonCount ?? 0);
                @endphp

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
                                    @foreach($expiredBatches as $batch)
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
                                    @foreach($expiringSoonBatches as $batch)
                                        <div class="p-3 mb-3 rounded-xl bg-yellow-50 border border-yellow-100">
                                            <p class="font-semibold text-yellow-700">{{ $batch->hospital_name ?? 'Hospital' }}</p>
                                            <p class="text-sm text-gray-700">{{ $batch->blood_type }} • {{ $batch->quantity }} unit(s)</p>
                                            <p class="text-xs text-gray-500">Expires on {{ \Carbon\Carbon::parse($batch->expiry_date)->format('M d, Y') }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if(($expiredCount ?? 0) == 0 && ($expiringSoonCount ?? 0) == 0)
                                <div class="p-4 text-sm text-gray-500">
                                    No blood inventory alerts right now.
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

    <!-- NAV (same as dashboard, with View Schedules active) -->
    <nav class="bg-[#b91c1c] shadow-2xl relative z-10 w-screen -ml-0">
        <div class="w-full px-6 max-w-none">
            <div class="flex justify-center space-x-8 py-6">
                <a href="{{ route('healthcare.dashboard') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-home text-lg"></i>
                    Dashboard
                </a>

                <a href="{{ route('inventory') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-vials text-lg"></i>
                    Blood Bank Inventory
                </a>
                
                <a href="{{ route('healthcare.analytics') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-vials text-lg"></i>
                    Analytics
                </a>

                <a href="{{ route('healthcare.schedules') }}"
                   class="nav-item nav-active px-6 py-3 font-semibold rounded-full transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-calendar-days text-lg"></i>
                    View Schedules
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

                <a href="{{ route('healthcare.inbox') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-inbox text-lg"></i>
                    Inbox
                    @if(($inboxCount ?? 0) > 0)
                        <span class="ml-2 bg-white text-[#b91c1c] text-xs font-bold px-2 py-0.5 rounded-full shadow-md">
                            {{ $inboxCount }}
                        </span>
                    @endif
                </a>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="max-w-7xl mx-auto px-6 py-10 relative z-10">

        <!-- Page Title -->
        <div class="text-center mb-10 slide-up">
            <h2 class="text-4xl font-bold text-[#b91c1c] mb-2">Blood Letting Schedule Calendar</h2>
            <p class="text-gray-600">Healthcare staff can view and manage donor appointments here.</p>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-300 text-green-800 rounded-2xl p-4 slide-up">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        @endif

        <!-- Calendar Card -->
        <div class="calendar-card rounded-2xl shadow-lg p-6 mb-8 slide-up">
            <div class="flex items-center justify-between mb-6">
                <button id="prevMonth"
                    class="px-5 py-2 rounded-full bg-red-100 text-[#b91c1c] font-semibold hover:bg-[#b91c1c] hover:text-white transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-chevron-left text-sm"></i> Prev
                </button>
                <h2 id="calendarTitle" class="text-2xl font-bold text-[#b91c1c]"></h2>
                <button id="nextMonth"
                    class="px-5 py-2 rounded-full bg-red-100 text-[#b91c1c] font-semibold hover:bg-[#b91c1c] hover:text-white transition-all duration-300 flex items-center gap-2">
                    Next <i class="fas fa-chevron-right text-sm"></i>
                </button>
            </div>

            <div class="grid grid-cols-7 gap-2 text-center font-semibold text-[#b91c1c] mb-3">
                <div>Sun</div>
                <div>Mon</div>
                <div>Tue</div>
                <div>Wed</div>
                <div>Thu</div>
                <div>Fri</div>
                <div>Sat</div>
            </div>

            <div id="calendarGrid" class="grid grid-cols-7 gap-2"></div>
        </div>

        <!-- Table Card -->
        <div class="table-card rounded-2xl shadow-lg p-6 slide-up">
            <h2 class="text-2xl font-bold text-[#b91c1c] mb-6 flex items-center gap-2">
                <i class="fas fa-list-ul"></i>
                All Schedule Requests
            </h2>

            <div class="overflow-x-auto">
                <table class="w-full text-sm border-collapse">
                    <thead>
                        <tr class="text-left">
                            <th class="p-3 text-[#b91c1c] font-semibold">Donor</th>
                            <th class="p-3 text-[#b91c1c] font-semibold">Date</th>
                            <th class="p-3 text-[#b91c1c] font-semibold">Time</th>
                            <th class="p-3 text-[#b91c1c] font-semibold">Type</th>
                            <th class="p-3 text-[#b91c1c] font-semibold">Location</th>
                            <th class="p-3 text-[#b91c1c] font-semibold">Status</th>
                            <th class="p-3 text-[#b91c1c] font-semibold">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $schedule)
                            <tr class="border-b border-red-50">
                                <td class="p-3">
                                    <div class="font-semibold text-gray-800">{{ $schedule->full_name }}</div>
                                    <div class="text-xs text-gray-500">{{ $schedule->contact_number }}</div>
                                </td>
                                <td class="p-3 text-gray-700">{{ \Carbon\Carbon::parse($schedule->preferred_date)->format('M d, Y') }}</td>
                                <td class="p-3 text-gray-700">{{ \Carbon\Carbon::parse($schedule->preferred_time)->format('h:i A') }}</td>
                                <td class="p-3">
                                    @if($schedule->donation_type === 'walk_in')
                                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">Walk-in</span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-purple-100 text-purple-700 text-xs font-semibold">Home Service</span>
                                    @endif
                                </td>
                                <td class="p-3 text-gray-700">
                                    @if($schedule->donation_type === 'walk_in')
                                        {{ $schedule->hospital_name }}
                                    @else
                                        {{ $schedule->collection_address }}
                                    @endif
                                </td>
                                <td class="p-3">
                                    @php
                                        $statusColors = [
                                            'pending'   => 'bg-yellow-100 text-yellow-700',
                                            'approved'  => 'bg-green-100 text-green-700',
                                            'completed' => 'bg-blue-100 text-blue-700',
                                            'cancelled' => 'bg-red-100 text-red-700',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$schedule->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($schedule->status) }}
                                    </span>
                                </td>
                                <td class="p-3">
                                    <form action="{{ route('healthcare.schedules.status', $schedule->id) }}" method="POST" class="flex gap-2">
                                        @csrf
                                        <select name="status" class="border border-red-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-300">
                                            <option value="pending"   {{ $schedule->status == 'pending'   ? 'selected' : '' }}>Pending</option>
                                            <option value="approved"  {{ $schedule->status == 'approved'  ? 'selected' : '' }}>Approved</option>
                                            <option value="completed" {{ $schedule->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                            <option value="cancelled" {{ $schedule->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                        <button type="submit"
                                            class="px-4 py-2 rounded-xl bg-[#b91c1c] text-white font-bold hover:bg-[#991b1b] hover:shadow-lg transition-all duration-300 border-2 border-[#b91c1c]">
                                            Save
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center text-gray-500">
                                    <i class="fas fa-calendar-xmark text-3xl text-red-200 mb-3 block"></i>
                                    No schedules yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- FOOTER (same as dashboard) -->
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
document.addEventListener('DOMContentLoaded', function () {
    setupAnimations();
    setupNotif();

    const events = @json($events);
    const calendarGrid = document.getElementById('calendarGrid');
    const calendarTitle = document.getElementById('calendarTitle');
    const prevMonth = document.getElementById('prevMonth');
    const nextMonth = document.getElementById('nextMonth');

    let currentDate = new Date();

    function renderCalendar() {
        calendarGrid.innerHTML = '';

        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();

        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        calendarTitle.textContent = currentDate.toLocaleString('default', { month: 'long', year: 'numeric' });

        for (let i = 0; i < firstDay; i++) {
            const blank = document.createElement('div');
            calendarGrid.appendChild(blank);
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const dayBox = document.createElement('div');
            dayBox.className = 'calendar-day rounded-2xl p-2';

            const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            const dayEvents = events.filter(event => event.date === dateStr);

            let html = `<div class="font-bold text-[#b91c1c] mb-2">${day}</div>`;

            dayEvents.forEach(event => {
                let statusClass = 'bg-yellow-100 text-yellow-700';
                if (event.status === 'approved')  statusClass = 'bg-green-100 text-green-700';
                if (event.status === 'completed') statusClass = 'bg-blue-100 text-blue-700';
                if (event.status === 'cancelled') statusClass = 'bg-red-100 text-red-700';

                html += `
                    <div class="mb-2 p-2 rounded-xl text-xs ${statusClass}">
                        <div class="font-semibold">${event.time}</div>
                        <div>${event.title}</div>
                    </div>
                `;
            });

            dayBox.innerHTML = html;
            calendarGrid.appendChild(dayBox);
        }
    }

    prevMonth.addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar();
    });

    nextMonth.addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar();
    });

    renderCalendar();
});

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
}

function setupNotif() {
    const btn = document.getElementById('healthNotifBtn');
    const box = document.getElementById('healthNotifBox');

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
    if (e.key === 'Escape') {
        const box = document.getElementById('healthNotifBox');
        if (box) box.classList.add('hidden');
    }
});
</script>
@endsection