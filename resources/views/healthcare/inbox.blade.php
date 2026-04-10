@extends('layouts.app')

@section('title', 'Inbox')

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

    .pulse-glow { animation: pulse-glow 2s infinite; }

    @keyframes pulse-glow {
        0%   { box-shadow: 0 0 5px rgba(185,28,28,0.3); }
        50%  { box-shadow: 0 0 20px rgba(185,28,28,0.6), 0 0 30px rgba(185,28,28,0.4); }
        100% { box-shadow: 0 0 5px rgba(185,28,28,0.3); }
    }

    .slide-up {
        animation: slideUp 0.6s ease-out forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    @keyframes slideUp {
        to { opacity: 1; transform: translateY(0); }
    }

    .nav-item { position: relative; overflow: hidden; }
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
    .nav-item:hover::before { left: 100%; }

    .glass-strong {
        background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.85) 100%);
        backdrop-filter: saturate(180%) blur(16px);
        border: 1px solid rgba(255,255,255,0.6);
    }

    .bg-gradient-radial {
        background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 70%);
    }

    .logout-btn { position: relative; overflow: hidden; }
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
    .logout-btn:hover::before { left: 100%; }

    .notif-box { width: 420px; max-width: 90vw; }
    .nav-active { background: white; color: #b91c1c; box-shadow: 0 4px 14px rgba(0,0,0,0.1); }

    .inbox-layout {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 0;
        height: calc(100vh - 260px);
        min-height: 500px;
        background: white;
        border-radius: 1.5rem;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(185,28,28,0.12);
        border: 1px solid #fecaca;
    }

    .inbox-sidebar {
        background: linear-gradient(180deg, #fff1f2 0%, #fff7f7 100%);
        border-right: 1px solid #fecaca;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .inbox-sidebar-header {
        padding: 20px 16px 14px;
        border-bottom: 1px solid #fecaca;
        background: linear-gradient(135deg, #b91c1c, #991b1b);
        color: white;
    }

    .thread-item {
        padding: 14px 16px;
        border-bottom: 1px solid #ffe4e6;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
    }

    .thread-item:hover { background: #fff1f2; }

    .thread-item.active {
        background: #fee2e2;
        border-left: 4px solid #b91c1c;
    }

    .thread-item.active .thread-name { color: #b91c1c; }

    .thread-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: linear-gradient(135deg, #b91c1c, #991b1b);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 16px;
        flex-shrink: 0;
    }

    .thread-name {
        font-weight: 600;
        font-size: 14px;
        color: #1f2937;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .thread-preview {
        font-size: 12px;
        color: #9ca3af;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .thread-time {
        font-size: 11px;
        color: #d1d5db;
        white-space: nowrap;
    }

    .badge-new {
        background: #b91c1c;
        color: white;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
        animation: badgePulse 2s infinite;
    }

    @keyframes badgePulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    .thread-list {
        overflow-y: auto;
        flex: 1;
    }

    .thread-list::-webkit-scrollbar { width: 4px; }
    .thread-list::-webkit-scrollbar-track { background: transparent; }
    .thread-list::-webkit-scrollbar-thumb { background: #fca5a5; border-radius: 4px; }

    .inbox-chat {
        display: flex;
        flex-direction: column;
        background: #fafafa;
        overflow: hidden;
    }

    .chat-header {
        padding: 16px 24px;
        background: white;
        border-bottom: 1px solid #fecaca;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-shrink: 0;
    }

    .chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .chat-messages::-webkit-scrollbar { width: 4px; }
    .chat-messages::-webkit-scrollbar-track { background: transparent; }
    .chat-messages::-webkit-scrollbar-thumb { background: #fca5a5; border-radius: 4px; }

    .bubble-donor {
        display: flex;
        align-items: flex-end;
        gap: 10px;
        max-width: 70%;
        align-self: flex-start;
    }

    .bubble-donor .bubble-body {
        background: white;
        border: 1px solid #fecaca;
        border-radius: 18px 18px 18px 4px;
        padding: 12px 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    .bubble-staff {
        display: flex;
        align-items: flex-end;
        gap: 10px;
        max-width: 70%;
        align-self: flex-end;
        flex-direction: row-reverse;
    }

    .bubble-staff .bubble-body {
        background: linear-gradient(135deg, #b91c1c, #991b1b);
        color: white;
        border-radius: 18px 18px 4px 18px;
        padding: 12px 16px;
        box-shadow: 0 4px 12px rgba(185,28,28,0.25);
    }

    .bubble-body p {
        font-size: 14px;
        line-height: 1.5;
        margin: 0;
    }

    .bubble-time {
        font-size: 11px;
        color: #9ca3af;
        margin-top: 4px;
        display: block;
    }

    .bubble-staff .bubble-time { color: rgba(255,255,255,0.7); }

    .bubble-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
    }

    .bubble-avatar.donor {
        background: linear-gradient(135deg, #fecaca, #fca5a5);
        color: #b91c1c;
    }

    .bubble-avatar.staff {
        background: linear-gradient(135deg, #b91c1c, #991b1b);
        color: white;
    }

    .chat-composer {
        padding: 16px 24px;
        background: white;
        border-top: 1px solid #fecaca;
        flex-shrink: 0;
    }

    .composer-textarea {
        resize: none;
        border: 1px solid #fecaca;
        border-radius: 14px;
        padding: 12px 16px;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        width: 100%;
        transition: all 0.2s ease;
        background: #fff;
        max-height: 120px;
        overflow-y: auto;
    }

    .composer-textarea:focus {
        outline: none;
        border-color: #b91c1c;
        box-shadow: 0 0 0 3px rgba(185,28,28,0.1);
    }

    .send-btn {
        background: linear-gradient(135deg, #b91c1c, #991b1b);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .send-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(185,28,28,0.35);
    }

    .day-divider {
        text-align: center;
        font-size: 11px;
        color: #9ca3af;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .day-divider::before,
    .day-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e5e7eb;
    }

    @media (max-width: 1024px) {
        .inbox-layout {
            grid-template-columns: 1fr;
            height: auto;
        }

        .inbox-sidebar {
            border-right: none;
            border-bottom: 1px solid #fecaca;
            max-height: 320px;
        }

        .inbox-chat {
            min-height: 500px;
        }
    }
</style>

<div class="min-h-screen custom-cursor m-0 p-0">
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-20 h-20 bg-white opacity-10 rounded-full pulse-glow"></div>
        <div class="absolute bottom-40 right-20 w-16 h-16 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay:0.5s"></div>
        <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-white opacity-10 rounded-full pulse-glow" style="animation-delay:1s"></div>
        <div class="absolute bg-gradient-radial w-full h-full"></div>
    </div>

    <header class="bg-white shadow-md sticky top-0 z-50 w-screen">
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

                            @if($notifCount === 0)
                                <div class="p-4 text-sm text-gray-500">No blood inventory alerts right now.</div>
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

    <nav class="bg-[#b91c1c] shadow-2xl relative z-10 w-screen">
        <div class="w-full px-6 max-w-none">
            <div class="flex justify-center space-x-8 py-6">
                <a href="{{ route('healthcare.dashboard') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-home text-lg"></i> Dashboard
                </a>

                <a href="{{ route('inventory') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-vials text-lg"></i> Blood Bank Inventory
                </a>
                
                 <a href="{{ route('healthcare.analytics') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-vials text-lg"></i>
                    Analytics
                </a>

                <a href="{{ route('healthcare.schedules') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-calendar-days text-lg"></i> View Schedules
                </a>

                <a href="{{ route('donors.index') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-users text-lg"></i> Donor List
                </a>

                <a href="{{ route('hospitals.index') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-hospital text-lg"></i> Hospitals
                </a>

                <a href="{{ route('account.settings') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-cog text-lg"></i> Account Settings
                </a>

                <a href="{{ route('healthcare.inbox') }}"
                   class="nav-item nav-active px-6 py-3 font-semibold rounded-full transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-inbox text-lg"></i> Inbox
                    @if($messages->where('created_at', '>', now()->subHours(48))->count() > 0)
                        <span class="ml-2 bg-[#b91c1c] text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-md">
                            {{ $messages->where('created_at', '>', now()->subHours(48))->count() }}
                        </span>
                    @endif
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-8 relative z-10">
        <div class="text-center mb-6 slide-up">
            <h2 class="text-4xl font-bold text-[#b91c1c] mb-1">
                <i class="fas fa-inbox mr-2"></i>Healthcare Inbox
            </h2>
            <p class="text-gray-600">Donor messages and communications</p>
        </div>

        @if($messages->isEmpty())
            <div class="glass-strong rounded-3xl p-16 text-center shadow-xl slide-up">
                <div class="mx-auto w-24 h-24 rounded-full bg-red-50 flex items-center justify-center mb-6 pulse-glow">
                    <i class="far fa-envelope text-[#b91c1c] text-4xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">No messages yet</h3>
                <p class="text-gray-500 mb-6">Messages from donors will appear here when they contact you.</p>
                <a href="{{ route('healthcare.dashboard') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-[#b91c1c] to-[#991b1b] text-white rounded-xl font-semibold hover:shadow-lg transition-all">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        @else
            <div class="inbox-layout slide-up">
                <div class="inbox-sidebar">
                    <div class="inbox-sidebar-header">
                        <p class="font-bold text-base mb-0.5">Messages</p>
                        <p class="text-xs text-red-200">{{ $messages->count() }} conversation{{ $messages->count() !== 1 ? 's' : '' }}</p>
                    </div>

                    <div class="thread-list" id="threadList">
                        @foreach($messages as $index => $msg)
                            <div class="thread-item {{ $index === 0 ? 'active' : '' }}"
                                 data-thread="{{ $msg->id }}"
                                 onclick="switchThread({{ $msg->id }}, this)">
                                <div class="flex items-center gap-3">
                                    <div class="thread-avatar">
                                        {{ mb_strtoupper(mb_substr($msg->name ?? 'D', 0, 1)) }}
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="thread-name">{{ $msg->name ?? 'Donor' }}</span>
                                            <span class="thread-time">{{ $msg->created_at ? $msg->created_at->format('M d') : '' }}</span>
                                        </div>

                                        <div class="flex items-center justify-between gap-2 mt-0.5">
                                            <span class="thread-preview">{{ \Illuminate\Support\Str::limit($msg->message ?? '', 38) }}</span>
                                            @if($msg->created_at && $msg->created_at->gt(now()->subHours(48)))
                                                <span class="badge-new">New</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="inbox-chat" id="chatPanel">
                    @foreach($messages as $index => $msg)
                        <div id="thread-{{ $msg->id }}"
                             class="thread-panel flex flex-col flex-1 overflow-hidden {{ $index !== 0 ? 'hidden' : '' }}"
                             style="height:100%;">

                            <div class="chat-header">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#b91c1c] to-[#991b1b] text-white flex items-center justify-center font-bold text-base shrink-0">
                                    {{ mb_strtoupper(mb_substr($msg->name ?? 'D', 0, 1)) }}
                                </div>

                                <div>
                                    <p class="font-bold text-gray-800 text-sm leading-tight">{{ $msg->name ?? 'Donor' }}</p>
                                    <p class="text-xs text-gray-400 flex items-center gap-1">
                                        <i class="far fa-envelope"></i> {{ $msg->email }}
                                    </p>
                                </div>

                                <div class="ml-auto text-xs text-gray-400">
                                    {{ $msg->replies->count() }} repl{{ $msg->replies->count() !== 1 ? 'ies' : 'y' }}
                                </div>
                            </div>

                            <div class="chat-messages" id="messages-{{ $msg->id }}">
                                <div class="day-divider">{{ $msg->created_at ? $msg->created_at->format('F d, Y') : now()->format('F d, Y') }}</div>

                                <div class="bubble-donor">
                                    <div class="bubble-avatar donor">
                                        {{ mb_strtoupper(mb_substr($msg->name ?? 'D', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="bubble-body">
                                            <p>{{ $msg->message }}</p>
                                        </div>
                                        <span class="bubble-time">{{ $msg->created_at ? $msg->created_at->format('h:i A') : '' }}</span>
                                    </div>
                                </div>

                                @foreach($msg->replies as $reply)
                                    @if(($reply->sender_type ?? '') === 'donor')
                                        <div class="bubble-donor">
                                            <div class="bubble-avatar donor">
                                                {{ mb_strtoupper(mb_substr($msg->name ?? 'D', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="bubble-body">
                                                    <p>{{ $reply->reply }}</p>
                                                </div>
                                                <span class="bubble-time">{{ $reply->created_at ? $reply->created_at->format('h:i A') : '' }}</span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="bubble-staff">
                                            <div class="bubble-avatar staff">
                                                <i class="fas fa-user-shield text-xs"></i>
                                            </div>
                                            <div>
                                                <div class="bubble-body">
                                                    <p>{{ $reply->reply }}</p>
                                                </div>
                                                <span class="bubble-time text-right block">{{ $reply->created_at ? $reply->created_at->format('h:i A') : '' }}</span>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            @if(auth()->user()->role === 'healthcare')
                                <div class="chat-composer">
                                    <form action="{{ route('healthcare.reply', $msg->id) }}" method="POST" class="flex gap-3 items-end">
                                        @csrf
                                        <textarea name="reply"
                                                  rows="1"
                                                  class="composer-textarea flex-1"
                                                  placeholder="Type a reply to {{ $msg->name ?? 'the donor' }}…"
                                                  required></textarea>
                                        <button type="submit" class="send-btn">
                                            <i class="fas fa-paper-plane"></i>
                                            <span class="hidden sm:inline">Send</span>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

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
function switchThread(id, el) {
    document.querySelectorAll('.thread-item').forEach(t => t.classList.remove('active'));
    el.classList.add('active');

    document.querySelectorAll('.thread-panel').forEach(p => p.classList.add('hidden'));
    const panel = document.getElementById('thread-' + id);
    if (panel) panel.classList.remove('hidden');

    scrollToBottom(id);
}

function scrollToBottom(id) {
    const container = document.getElementById('messages-' + id);
    if (container) container.scrollTop = container.scrollHeight;
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.composer-textarea').forEach(ta => {
        ta.addEventListener('input', function () {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });

        ta.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
                this.closest('form').submit();
            }
        });
    });

    document.querySelectorAll('.send-btn').forEach(btn => {
        const form = btn.closest('form');
        if (form) {
            form.addEventListener('submit', function () {
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                btn.disabled = true;
            });
        }
    });

    const notifBtn = document.getElementById('healthNotifBtn');
    const notifBox = document.getElementById('healthNotifBox');
    if (notifBtn && notifBox) {
        notifBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            notifBox.classList.toggle('hidden');
        });

        document.addEventListener('click', function (e) {
            if (!notifBox.contains(e.target) && !notifBtn.contains(e.target)) {
                notifBox.classList.add('hidden');
            }
        });
    }

    const obs = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, i * 80);
                obs.unobserve(entry.target);
            }
        });
    });

    document.querySelectorAll('.slide-up').forEach(el => obs.observe(el));

    const firstThread = document.querySelector('.thread-panel:not(.hidden)');
    if (firstThread) {
        const id = firstThread.id.replace('thread-', '');
        scrollToBottom(id);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.getElementById('healthNotifBox')?.classList.add('hidden');
        }
    });
});
</script>
@endsection