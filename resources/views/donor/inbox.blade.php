@extends('layouts.app')

@section('title', 'My Inbox')

@push('styles')
<style>
    /* Hide the default header from app.blade.php */
    nav.bg-red-600 {
        display: none !important;
    }
</style>
@endpush

@section('content')
@php
  // pick active message: from ?m=, or first in list
  $currentId   = request('m');
  $currentConv = $messages->firstWhere('id', $currentId) ?? $messages->first();

  // FIXED: Simple URL builder without complex route checking
  $convUrl = function($id) {
      return url()->current() . '?m=' . $id;
  };
@endphp

<style>
    /* Your existing CSS remains unchanged */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(to bottom, #fecaca, #fee2e2, #fef2f2);
        min-height: 100vh;
        cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="%23b91c1c" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>') 12 12, auto;
    }

    /* ... ALL YOUR EXISTING CSS STYLES REMAIN UNCHANGED ... */
</style>

<div class="min-h-screen custom-cursor">
    <!-- Custom Header with Logo and Logout -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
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

    <!-- Enhanced Top Navigation Menu - FIXED ROUTES -->
    <nav class="bg-gradient-to-r from-[#8B0000] via-[#b91c1c] to-[#991b1b] shadow-2xl relative z-10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-center space-x-8 py-6">
                <!-- FIXED: Using donor routes since you're in donor/inbox.blade.php -->
                <a href="{{ route('donor.dashboard') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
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
                <a href="{{ route('donor.profile') }}"
                   class="nav-item px-6 py-3 text-white font-semibold rounded-full hover:bg-white hover:text-[#b91c1c] transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-user-circle text-lg"></i>
                    Profile
                </a>
                <a href="{{ route('donor.inbox') }}" 
                   class="nav-item px-6 py-3 bg-white text-[#b91c1c] font-semibold rounded-full transition-all duration-300 flex items-center gap-2 shadow-lg">
                    <i class="fas fa-inbox text-lg"></i>
                    Inbox
                    @if($messages->where('created_at', '>', now()->subHours(48))->count() > 0)
                        <span class="notification-badge ml-2 bg-[#b91c1c] text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-md">
                            {{ $messages->where('created_at', '>', now()->subHours(48))->count() }}
                        </span>
                    @endif
                </a>
            </div>
        </div>
    </nav>

    <!-- Breadcrumb - FIXED -->
    <div class="max-w-7xl mx-auto px-6 py-4 relative z-10">
        <div class="flex items-center gap-2 text-sm text-gray-600">
            <a href="{{ route('donor.dashboard') }}" class="hover:text-[#b91c1c] transition-colors">
                <i class="fas fa-home"></i> Home
            </a>
            <span>›</span>
            <span class="text-gray-900 font-medium">Inbox</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-6 pb-16 relative z-10">
        <!-- Page Header -->
        <div class="mb-8 slide-up">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold text-[#b91c1c] mb-2 drop-shadow-lg">
                        <i class="fas fa-inbox mr-3"></i>Messages
                    </h1>
                    <p class="text-lg text-gray-700">Your conversations with healthcare coordinators</p>
                </div>
                <div class="hidden sm:flex items-center gap-3 glass-strong px-4 py-3 rounded-2xl shadow-lg">
                    <i class="far fa-calendar text-[#b91c1c] text-xl"></i>
                    <div>
                        <p class="text-xs text-gray-600">Today</p>
                        <p class="font-semibold text-gray-900">{{ now()->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if($messages->isEmpty())
            <!-- Enhanced Empty State -->
            <div class="empty-state glass-strong rounded-3xl p-16 text-center shadow-2xl">
                <div class="mx-auto w-32 h-32 rounded-full bg-gradient-to-br from-[#fee2e2] to-[#fecaca] text-[#b91c1c] grid place-items-center mb-6 pulse-glow">
                    <i class="far fa-envelope text-5xl"></i>
                </div>
                <h3 class="text-3xl font-bold text-gray-900 mb-3">No messages yet</h3>
                <p class="text-gray-600 text-lg mb-8 max-w-md mx-auto">
                    Your inbox is empty. Once you receive a message from healthcare coordinators, it will appear here.
                </p>
                <a href="{{ route('donor.dashboard') }}" 
                   class="inline-flex items-center gap-3 bg-gradient-to-r from-[#b91c1c] to-[#991b1b] text-white px-8 py-4 rounded-full text-lg font-semibold hover:shadow-2xl transition-all duration-300 hover-scale">
                    <i class="fas fa-arrow-left text-xl"></i> 
                    Back to Dashboard
                </a>
            </div>
        @else
            <!-- Tabs -->
            <div class="mb-6 glass-strong rounded-2xl shadow-lg overflow-hidden slide-up" style="animation-delay: 0.1s;">
                <div class="flex gap-2 p-2">
                    @php $tab = request('tab','inbox'); @endphp
                    <a href="{{ request()->fullUrlWithQuery(['tab' => 'inbox']) }}"
                       class="tab-link flex-1 py-3 text-center rounded-xl font-semibold transition-all duration-300 {{ $tab==='inbox' ? 'bg-[#b91c1c] text-white shadow-lg active' : 'text-gray-700 hover:bg-[#fee2e2] hover:text-[#b91c1c]' }}">
                        <i class="fas fa-inbox mr-2"></i>Inbox
                        @if($messages->where('created_at', '>', now()->subHours(48))->count() > 0)
                            <span class="ml-2 bg-white text-[#b91c1c] text-xs font-bold px-2 py-0.5 rounded-full">
                                {{ $messages->where('created_at', '>', now()->subHours(48))->count() }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['tab' => 'archived']) }}"
                       class="tab-link flex-1 py-3 text-center rounded-xl font-semibold transition-all duration-300 {{ $tab==='archived' ? 'bg-[#b91c1c] text-white shadow-lg active' : 'text-gray-700 hover:bg-[#fee2e2] hover:text-[#b91c1c]' }}">
                        <i class="fas fa-archive mr-2"></i>Archived
                    </a>
                </div>
            </div>

            <!-- Two-pane layout -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- LEFT: Conversations list -->
                <aside class="lg:col-span-4 slide-in-left">
                    <div class="glass-strong rounded-3xl shadow-2xl overflow-hidden">
                        <!-- Search -->
                        <div class="p-4 border-b border-gray-200/50">
                            <form action="{{ url()->current() }}" method="GET" class="flex gap-2">
                                <div class="relative flex-1">
                                    <input name="q" value="{{ request('q') }}" placeholder="Search conversations…"
                                           class="search-input w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-[#b91c1c] focus:border-[#b91c1c] pl-11 py-3 text-sm bg-white shadow-sm"/>
                                    <i class="fas fa-search text-gray-400 absolute left-4 top-1/2 -translate-y-1/2"></i>
                                </div>
                                <button class="px-5 py-3 text-sm rounded-xl bg-gradient-to-r from-[#b91c1c] to-[#991b1b] text-white hover:shadow-lg transition-all duration-300 font-semibold">
                                    <i class="fas fa-search"></i>
                                </button>
                            </form>
                        </div>

                        <!-- List -->
                        <div class="divide-y divide-gray-200/50 max-h-[65vh] overflow-y-auto thin-scroll">
                            @foreach($messages as $m)
                                @php
                                    $initial = mb_strtoupper(mb_substr($m->name ?? 'U', 0, 1));
                                    $active  = $currentConv && $m->id === $currentConv->id;
                                    $preview = \Illuminate\Support\Str::limit($m->message ?? '', 60);
                                    $isRecent = $m->created_at && $m->created_at->gt(now()->subHours(48));
                                    $replies = $m->replies->count() ?? 0;
                                @endphp
                                <a href="{{ $convUrl($m->id) }}"
                                   class="message-item block group px-5 py-4 {{ $active ? 'bg-gradient-to-r from-[#fee2e2] to-[#fecaca] active' : 'bg-white/80 hover:bg-[#fee2e2]/50' }}">
                                    <div class="flex items-start gap-3">
                                        <div class="shrink-0 w-12 h-12 rounded-full grid place-items-center font-bold text-lg shadow-md
                                                    {{ $active ? 'bg-gradient-to-br from-[#b91c1c] to-[#991b1b] text-white pulse-glow' : 'bg-gradient-to-br from-[#fee2e2] to-[#fecaca] text-[#b91c1c]' }}">
                                            {{ $initial }}
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between mb-1">
                                                <p class="font-semibold text-gray-900 truncate">{{ $m->name ?? 'Healthcare Coordinator' }}</p>
                                                <span class="text-[11px] text-gray-500 ml-2 whitespace-nowrap">
                                                    {{ $m->created_at ? $m->created_at->diffForHumans() : 'Recently' }}
                                                </span>
                                            </div>
                                            <p class="text-sm text-gray-600 truncate mb-2">{{ $preview }}</p>
                                            <div class="flex items-center gap-2">
                                                @if($isRecent)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-[10px] font-semibold bg-[#b91c1c] text-white shadow-sm notification-badge">
                                                        <i class="fas fa-star mr-1"></i>New
                                                    </span>
                                                @endif
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-[10px] font-medium bg-gray-100 text-gray-700">
                                                    <i class="fas fa-comment-dots mr-1"></i>{{ $replies }} {{ \Illuminate\Support\Str::plural('reply', $replies) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </aside>

                <!-- RIGHT: Conversation -->
                <section class="lg:col-span-8 slide-in-right">
                    <div class="glass-strong rounded-3xl shadow-2xl overflow-hidden flex flex-col" style="height: 75vh;">
                        @if($currentConv)
                            <!-- Header -->
                            <div class="px-6 py-5 border-b border-gray-200/50 flex items-center justify-between bg-gradient-to-r from-white/90 to-white/70">
                                <div class="flex items-center gap-4">
                                    @php $initial = mb_strtoupper(mb_substr($currentConv->name ?? 'U', 0, 1)); @endphp
                                    <div class="w-14 h-14 rounded-full bg-gradient-to-br from-[#b91c1c] to-[#991b1b] text-white grid place-items-center font-bold text-xl shadow-lg pulse-glow">
                                        {{ $initial }}
                                    </div>
                                    <div>
                                        <h2 class="font-bold text-xl text-gray-900">{{ $currentConv->name ?? 'Healthcare Coordinator' }}</h2>
                                        <p class="text-sm text-gray-600 flex items-center gap-2">
                                            <i class="far fa-clock"></i>
                                            Started {{ $currentConv->created_at ? $currentConv->created_at->diffForHumans() : 'recently' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="px-3 py-1 rounded-full bg-[#fee2e2] text-[#b91c1c] text-xs font-semibold">
                                        #{{ $currentConv->id }}
                                    </div>
                                </div>
                            </div>

                            <!-- Messages thread -->
                            <div id="thread" class="flex-1 overflow-y-auto px-6 py-6 space-y-5 bg-gradient-to-b from-gray-50/30 to-white/30 thin-scroll">
                                <!-- Original message -->
                                <div class="flex items-start gap-3 message-bubble">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gray-300 to-gray-400 text-white grid place-items-center font-bold shadow-md">
                                        {{ mb_strtoupper(mb_substr($currentConv->name ?? 'H', 0, 1)) }}
                                    </div>
                                    <div class="max-w-[75%]">
                                        <div class="bg-white border border-gray-200 rounded-2xl rounded-tl-sm px-5 py-4 shadow-md hover-scale">
                                            <p class="text-sm text-gray-800 leading-relaxed">{{ $currentConv->message ?? 'No message content' }}</p>
                                        </div>
                                        <div class="text-xs text-gray-500 mt-2 ml-2 flex items-center gap-2">
                                            <i class="far fa-clock"></i>
                                            {{ $currentConv->created_at ? $currentConv->created_at->format('M d, Y · h:i A') : 'Unknown date' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Replies -->
                                @foreach($currentConv->replies ?? [] as $index => $reply)
                                    @php $isDonor = ($reply->sender_type === 'donor'); @endphp
                                    <div class="flex items-start gap-3 message-bubble {{ $isDonor ? 'justify-end' : '' }}" style="animation-delay: {{ $index * 0.1 }}s;">
                                        @unless($isDonor)
                                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white grid place-items-center font-bold shadow-md">
                                                <i class="fas fa-user-shield text-sm"></i>
                                            </div>
                                        @endunless
                                        <div class="max-w-[75%] {{ $isDonor ? 'text-right' : '' }}">
                                            <div class="{{ $isDonor ? 'bg-gradient-to-br from-[#b91c1c] to-[#991b1b] text-white rounded-2xl rounded-tr-sm' : 'bg-white border border-gray-200 text-gray-800 rounded-2xl rounded-tl-sm' }} px-5 py-4 shadow-lg hover-scale">
                                                <p class="text-sm leading-relaxed">{{ $reply->reply ?? 'No reply content' }}</p>
                                            </div>
                                            <div class="text-xs text-gray-500 mt-2 {{ $isDonor ? 'mr-2 text-right' : 'ml-2' }} flex items-center gap-2 {{ $isDonor ? 'justify-end' : '' }}">
                                                <i class="far fa-clock"></i>
                                                {{ $reply->created_at ? $reply->created_at->format('M d, Y · h:i A') : 'Unknown date' }}
                                            </div>
                                        </div>
                                        @if($isDonor)
                                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#b91c1c] to-[#991b1b] text-white grid place-items-center font-bold shadow-md pulse-glow">
                                                <i class="fas fa-user text-sm"></i>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            <!-- Composer - SIMPLIFIED ACTION -->
                            <div class="border-t border-gray-200/50 bg-white/90 p-5">
                                <form action="{{ url('/donor/inbox/' . $currentConv->id . '/reply') }}" method="POST" class="flex items-end gap-3">
                                    @csrf
                                    <div class="flex-1">
                                        <textarea name="reply" rows="2" 
                                                  class="composer-input w-full resize-none rounded-2xl border-gray-300 focus:ring-2 focus:ring-[#b91c1c] focus:border-[#b91c1c] p-4 text-sm bg-white shadow-sm"
                                                  placeholder="Type your message…" 
                                                  required></textarea>
                                    </div>
                                    <div class="flex gap-2">
                                        <button type="submit" 
                                                class="send-button h-12 px-6 rounded-xl bg-gradient-to-r from-[#b91c1c] to-[#991b1b] text-white font-semibold hover:shadow-xl transition-all duration-300 inline-flex items-center gap-2">
                                            <i class="fas fa-paper-plane"></i>
                                            <span class="hidden sm:inline">Send</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @else
                            <!-- No conversation selected -->
                            <div class="flex-1 flex items-center justify-center p-12">
                                <div class="text-center">
                                    <div class="mx-auto w-24 h-24 rounded-full bg-gradient-to-br from-[#fee2e2] to-[#fecaca] text-[#b91c1c] grid place-items-center mb-6">
                                        <i class="fas fa-comments text-4xl"></i>
                                    </div>
                                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Select a conversation</h3>
                                    <p class="text-gray-600">Choose a message from the list to start chatting</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </section>
            </div>
        @endif
    </div>
</div>

<!-- Footer -->
<footer class="glass-strong border-t border-gray-200/50 mt-16 relative z-10">
    <div class="max-w-7xl mx-auto px-6 py-8">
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
                © {{ date('Y') }} B.A.S.I.C · All rights reserved.
            </div>
        </div>
    </div>
</footer>

<!-- FontAwesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-scroll to bottom of thread
    const thread = document.getElementById('thread');
    if (thread) {
        thread.scrollTop = thread.scrollHeight;
    }

    // Composer textarea auto-resize
    const composer = document.querySelector('.composer-input');
    if (composer) {
        composer.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 150) + 'px';
        });

        // Keyboard shortcuts
        composer.addEventListener('keydown', function(e) {
            // Enter to submit (without Shift)
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                this.closest('form').submit();
            }
        });
    }

    console.log('✅ Donor Inbox initialized successfully!');
});
</script>

@endsection