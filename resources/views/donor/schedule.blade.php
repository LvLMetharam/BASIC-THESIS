@extends('layouts.app')

@section('title', 'Blood Donation Scheduling')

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
    }

    .glass-card {
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.6);
    }

    .notif-box {
        width: 360px;
        max-width: 90vw;
    }

    .pulse-glow {
        animation: pulse-glow 2s infinite;
    }

    @keyframes pulse-glow {
        0% { box-shadow: 0 0 5px rgba(185, 28, 28, 0.3); }
        50% { box-shadow: 0 0 20px rgba(185, 28, 28, 0.6), 0 0 30px rgba(185, 28, 28, 0.4); }
        100% { box-shadow: 0 0 5px rgba(185, 28, 28, 0.3); }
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

    .readonly-field {
        background: #f9fafb;
        color: #374151;
    }

    .info-note {
        background: #fff7ed;
        border: 1px solid #fdba74;
        color: #9a3412;
    }
</style>

<header class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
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
            
          <div class="w-10 h-10 bg-[#fee2e2] rounded-full flex items-center justify-center border-2 border-[#b91c1c] shadow-md pulse-glow">
    <i class="fas fa-user-md text-[#b91c1c] text-lg"></i>
</div>

            <div class="relative">
                <button id="donorNotifBtn" type="button" class="relative w-11 h-11 rounded-full bg-white border-2 border-[#b91c1c] text-[#b91c1c] flex items-center justify-center shadow-md hover:bg-red-50 transition">
                    <i class="fas fa-bell text-lg"></i>
                    @if(($criticalCount ?? 0) > 0)
                        <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold min-w-[18px] h-[18px] px-1 rounded-full flex items-center justify-center leading-none">{{ $criticalCount }}</span>
                    @endif
                </button>

                <div id="donorNotifBox" class="notif-box hidden absolute right-0 top-full mt-3 bg-white rounded-2xl shadow-2xl border border-red-100 z-50 overflow-hidden">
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
                            <div class="p-4 bg-red-50">
                                <a href="{{ route('hospitals.centers') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-red-600 text-white rounded-xl font-bold hover:bg-red-700 hover:shadow-xl transition-all duration-300">
                                    <i class="fas fa-location-dot"></i> Find Donation Center
                                </a>
                            </div>
                        @else
                            <div class="p-4 text-sm text-gray-500">No compatible critical blood alerts right now.</div>
                        @endif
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

<nav class="bg-[#b91c1c] shadow-2xl relative z-10">
    <div class="container mx-auto px-6">
        <div class="flex justify-center space-x-8 py-6">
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
            <a href="{{ route('donor.schedule') }}"
               class="nav-item px-6 py-3 bg-white text-[#b91c1c] font-semibold rounded-full transition-all duration-300 flex items-center gap-2 shadow-lg">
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

<div class="min-h-screen py-10 px-4">
    <div class="max-w-5xl mx-auto">
        <div class="bg-white rounded-3xl shadow-xl p-8 mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-[#b91c1c] mb-2">Blood Donation Request Form</h1>
                <p class="text-gray-600">Fill out the form below to request your blood donation schedule.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-300 text-green-800 rounded-2xl p-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-red-100 border border-red-300 text-red-800 rounded-2xl p-4">
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(($donor->blood_type ?? '') === 'Unknown')
            <div class="mb-6 info-note rounded-2xl p-4">
                <strong>Blood type required for scheduling:</strong>
                Please undergo a blood typing test first and update your profile before requesting a donation schedule.
            </div>
        @endif

        <form action="{{ route('donor.schedule.store') }}" method="POST" class="glass-card rounded-3xl shadow-2xl p-8">
            @csrf

            {{-- Keep compatibility with current controller --}}
            <input type="hidden" name="donated_last_3_months" value="no">

            <h2 class="text-xl font-bold text-[#b91c1c] mb-4">1. Donor Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label class="block font-semibold mb-2">Full Name</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $donor->name ?? $user->name ?? '') }}" class="w-full border rounded-xl p-3 readonly-field" readonly required>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Age</label>
                    <input type="number" name="age" value="{{ old('age', $donor->age ?? '') }}" class="w-full border rounded-xl p-3 readonly-field" min="18" max="65" readonly required>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Sex</label>
                    <input type="text" name="sex" value="{{ old('sex', $donor->sex ?? '') }}" class="w-full border rounded-xl p-3 readonly-field" readonly required>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Blood Type</label>
                    <select name="blood_type" class="w-full border rounded-xl p-3" required {{ ($donor->blood_type ?? '') === 'Unknown' ? 'disabled' : '' }}>
                        <option value="">Select blood type</option>
                        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $blood)
                            <option value="{{ $blood }}" {{ old('blood_type', $donor->blood_type ?? '') == $blood ? 'selected' : '' }}>
                                {{ $blood }}
                            </option>
                        @endforeach
                    </select>

                    @if(($donor->blood_type ?? '') === 'Unknown')
                        <input type="hidden" name="blood_type" value="">
                    @endif

                    <p class="text-sm text-red-700 mt-2">
                        If you do not know your blood type, please undergo a blood test first before scheduling.
                    </p>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Contact Number</label>
                    <input type="text" name="contact_number" value="{{ old('contact_number', $donor->contact_number ?? '') }}" class="w-full border rounded-xl p-3 readonly-field" readonly required>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $donor->email ?? $user->email ?? '') }}" class="w-full border rounded-xl p-3 readonly-field" readonly required>
                </div>

                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Home Address</label>
                    <textarea name="home_address" rows="3" class="w-full border rounded-xl p-3 readonly-field" readonly required>{{ old('home_address', $donor->address ?? '') }}</textarea>
                </div>
            </div>

            <h2 class="text-xl font-bold text-[#b91c1c] mb-4">2. Donation Type</h2>
            <div class="mb-8">
                <label class="block font-semibold mb-2">Select Donation Type</label>
                <div class="flex flex-col md:flex-row gap-4 mb-4">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="donation_type" value="walk_in" {{ old('donation_type') == 'walk_in' ? 'checked' : '' }} required>
                        Walk-in Donation
                    </label>

                    <label class="flex items-center gap-2">
                        <input type="radio" name="donation_type" value="home_service" {{ old('donation_type') == 'home_service' ? 'checked' : '' }} required>
                        Home Service Donation
                    </label>
                </div>

                <div id="walkInFields" class="space-y-4 hidden">
                    <div>
                        <label class="block font-semibold mb-2">Hospital</label>
                        <select name="hospital_name" class="w-full border rounded-xl p-3">
                            <option value="">Select hospital</option>
                            @foreach($hospitals as $hospital)
                                <option value="{{ $hospital }}" {{ old('hospital_name') == $hospital ? 'selected' : '' }}>
                                    {{ $hospital }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

             @php
    $tomorrow = \Carbon\Carbon::now('Asia/Manila')->addDay()->format('Y-m-d');
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
    <div>
        <label class="block font-semibold mb-2">Preferred Date</label>
       <input
    type="date"
    name="preferred_date"
    id="preferred_date"
    min="{{ $tomorrow }}"
    value="{{ old('preferred_date') }}"
    class="w-full border rounded-xl p-3"
    required
>
        <p class="text-sm text-gray-500 mt-2">
            Same-day scheduling is not allowed. Please choose tomorrow onward.
        </p>
        <p id="dateError" class="text-sm text-red-600 mt-2 hidden"></p>
    </div>

    <div>
        <label class="block font-semibold mb-2">Preferred Time</label>
        <select name="preferred_time" id="preferred_time" class="w-full border rounded-xl p-3" required>
            <option value="">Select time</option>
            <option value="08:00" {{ old('preferred_time') == '08:00' ? 'selected' : '' }}>08:00 AM</option>
            <option value="09:00" {{ old('preferred_time') == '09:00' ? 'selected' : '' }}>09:00 AM</option>
            <option value="10:00" {{ old('preferred_time') == '10:00' ? 'selected' : 'selected' }}>10:00 AM</option>
            <option value="11:00" {{ old('preferred_time') == '11:00' ? 'selected' : '' }}>11:00 AM</option>
            <option value="13:00" {{ old('preferred_time') == '13:00' ? 'selected' : '' }}>01:00 PM</option>
            <option value="14:00" {{ old('preferred_time') == '14:00' ? 'selected' : '' }}>02:00 PM</option>
            <option value="15:00" {{ old('preferred_time') == '15:00' ? 'selected' : '' }}>03:00 PM</option>
            <option value="16:00" {{ old('preferred_time') == '16:00' ? 'selected' : '' }}>04:00 PM</option>
        </select>
        <p class="text-sm text-gray-500 mt-2">Scheduling hours are from 8:00 AM to 4:00 PM only.</p>
    </div>
</div>

                <div id="homeServiceFields" class="space-y-4 hidden mt-4">
                    <div>
                        <label class="block font-semibold mb-2">Collection Address</label>
                        <textarea name="collection_address" rows="3" class="w-full border rounded-xl p-3">{{ old('collection_address', $donor->address ?? '') }}</textarea>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block font-semibold mb-2">Available Slots</label>
                    <div id="slotAvailability" class="bg-gray-50 border rounded-2xl p-4 text-sm text-gray-600">
                        Choose donation type and date first.
                    </div>
                </div>
            </div>

            <h2 class="text-xl font-bold text-[#b91c1c] mb-4">3. Health Information</h2>
            <div class="space-y-6 mb-8">
                <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 text-blue-800 text-sm">
                    Your eligibility is checked by the system based on your donation history. Donors who donated within the last 3 months cannot schedule yet.
                </div>

                <div>
                    <label class="block font-semibold mb-2">Do you have any medical conditions?</label>
                    <div class="flex gap-4 mb-3">
                        <label><input type="radio" name="has_medical_conditions" value="yes" {{ old('has_medical_conditions') == 'yes' ? 'checked' : '' }} required> Yes</label>
                        <label><input type="radio" name="has_medical_conditions" value="no" {{ old('has_medical_conditions') == 'no' ? 'checked' : '' }} required> No</label>
                    </div>
                    <input type="text" name="medical_condition_details" id="medical_condition_details" value="{{ old('medical_condition_details') }}" placeholder="Specify condition" class="w-full border rounded-xl p-3 hidden">
                </div>

                <div>
                    <label class="block font-semibold mb-2">Are you currently taking medications?</label>
                    <div class="flex gap-4 mb-3">
                        <label><input type="radio" name="taking_medications" value="yes" {{ old('taking_medications') == 'yes' ? 'checked' : '' }} required> Yes</label>
                        <label><input type="radio" name="taking_medications" value="no" {{ old('taking_medications') == 'no' ? 'checked' : '' }} required> No</label>
                    </div>
                    <input type="text" name="medication_details" id="medication_details" value="{{ old('medication_details') }}" placeholder="Specify medication" class="w-full border rounded-xl p-3 hidden">
                </div>
            </div>

            <h2 class="text-xl font-bold text-[#b91c1c] mb-4">4. Additional Notes (Optional)</h2>
            <div class="mb-8">
                <textarea name="additional_notes" rows="4" class="w-full border rounded-xl p-3" placeholder="Example: preferred hospital, special instructions, etc.">{{ old('additional_notes') }}</textarea>
            </div>

            <h2 class="text-xl font-bold text-[#b91c1c] mb-4">5. Submit</h2>
            <button type="submit"
               class="px-8 py-4 bg-[#b91c1c] text-white rounded-2xl font-semibold shadow-lg hover:bg-[#991b1b] hover:shadow-2xl transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                {{ ($donor->blood_type ?? '') === 'Unknown' ? 'disabled' : '' }}>
                Submit Request
            </button>
        </form>
    </div>
</div>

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
document.addEventListener('DOMContentLoaded', function () {
    const donationTypeInputs = document.querySelectorAll('input[name="donation_type"]');
    const walkInFields = document.getElementById('walkInFields');
    const homeServiceFields = document.getElementById('homeServiceFields');
    const dateInput = document.getElementById('preferred_date');
    const timeSelect = document.getElementById('preferred_time');
    const slotAvailability = document.getElementById('slotAvailability');
    const dateError = document.getElementById('dateError');

    const medicalRadios = document.querySelectorAll('input[name="has_medical_conditions"]');
    const medicalField = document.getElementById('medical_condition_details');

    const medicationRadios = document.querySelectorAll('input[name="taking_medications"]');
    const medicationField = document.getElementById('medication_details');

    function formatLocalDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    const minDate = formatLocalDate(tomorrow);

    if (dateInput) {
        dateInput.min = minDate;
    }

    function resetTimeOptions() {
        Array.from(timeSelect.options).forEach(option => {
            if (!option.value) return;
            option.disabled = false;
            option.textContent = formatTime(option.value);
        });
        timeSelect.value = '';
    }

    function isInvalidDate(selectedDate) {
        return !selectedDate || selectedDate < minDate;
    }

    function validatePreferredDate() {
        const selectedDate = dateInput.value;

        if (isInvalidDate(selectedDate)) {
            dateInput.value = '';
            if (dateError) {
                dateError.textContent = 'Same-day scheduling is not allowed. Please choose tomorrow onward.';
                dateError.classList.remove('hidden');
            }
            if (slotAvailability) {
                slotAvailability.innerHTML = '<p class="text-red-600 text-sm">Same-day scheduling is not allowed. Please choose tomorrow onward.</p>';
            }
            resetTimeOptions();
            return false;
        }

        if (dateError) {
            dateError.classList.add('hidden');
            dateError.textContent = '';
        }

        return true;
    }

    function toggleDonationFields() {
        const selected = document.querySelector('input[name="donation_type"]:checked')?.value;

        if (walkInFields) walkInFields.classList.add('hidden');
        if (homeServiceFields) homeServiceFields.classList.add('hidden');

        if (selected === 'walk_in' && walkInFields) walkInFields.classList.remove('hidden');
        if (selected === 'home_service' && homeServiceFields) homeServiceFields.classList.remove('hidden');

        loadAvailability();
    }

    function toggleMedicalField() {
        const selected = document.querySelector('input[name="has_medical_conditions"]:checked')?.value;
        if (!medicalField) return;

        if (selected === 'yes') {
            medicalField.classList.remove('hidden');
        } else {
            medicalField.classList.add('hidden');
            medicalField.value = '';
        }
    }

    function toggleMedicationField() {
        const selected = document.querySelector('input[name="taking_medications"]:checked')?.value;
        if (!medicationField) return;

        if (selected === 'yes') {
            medicationField.classList.remove('hidden');
        } else {
            medicationField.classList.add('hidden');
            medicationField.value = '';
        }
    }

    async function loadAvailability() {
        const donationType = document.querySelector('input[name="donation_type"]:checked')?.value;
        const preferredDate = dateInput.value;

        if (!donationType || !preferredDate) {
            if (slotAvailability) {
                slotAvailability.innerHTML = 'Choose donation type and date first.';
            }
            resetTimeOptions();
            return;
        }

        if (!validatePreferredDate()) {
            return;
        }

        try {
            const response = await fetch(`{{ route('donor.schedule.availability') }}?donation_type=${donationType}&preferred_date=${preferredDate}`);
            const data = await response.json();

            if (!Array.isArray(data)) {
                if (slotAvailability) {
                    slotAvailability.innerHTML = 'Unable to load slot availability.';
                }
                resetTimeOptions();
                return;
            }

            let html = '<div class="grid grid-cols-2 md:grid-cols-4 gap-3">';
            data.forEach(slot => {
                html += `
                    <div class="rounded-xl border p-3 ${slot.available ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'}">
                        <div class="font-semibold">${formatTime(slot.time)}</div>
                        <div class="text-xs mt-1">${slot.booked}/${slot.limit} booked</div>
                        <div class="text-xs mt-1 ${slot.available ? 'text-green-700' : 'text-red-700'}">
                            ${slot.available ? 'Available' : 'Fully Booked'}
                        </div>
                    </div>
                `;
            });
            html += '</div>';

            if (slotAvailability) {
                slotAvailability.innerHTML = html;
            }

            Array.from(timeSelect.options).forEach(option => {
                if (!option.value) return;
                const slot = data.find(s => s.time === option.value);
                if (slot && !slot.available) {
                    option.disabled = true;
                    option.textContent = formatTime(option.value) + ' - Fully Booked';
                } else {
                    option.disabled = false;
                    option.textContent = formatTime(option.value);
                }
            });
        } catch (error) {
            if (slotAvailability) {
                slotAvailability.innerHTML = 'Unable to load slot availability.';
            }
            resetTimeOptions();
        }
    }

    function formatTime(time) {
        const [hour, minute] = time.split(':');
        let h = parseInt(hour, 10);
        const ampm = h >= 12 ? 'PM' : 'AM';
        h = h % 12 || 12;
        return `${String(h).padStart(2, '0')}:${minute} ${ampm}`;
    }

    donationTypeInputs.forEach(input => input.addEventListener('change', toggleDonationFields));

    if (dateInput) {
        dateInput.addEventListener('input', validatePreferredDate);
        dateInput.addEventListener('change', function () {
            if (validatePreferredDate()) {
                loadAvailability();
            }
        });
    }

    medicalRadios.forEach(r => r.addEventListener('change', toggleMedicalField));
    medicationRadios.forEach(r => r.addEventListener('change', toggleMedicationField));

    toggleDonationFields();
    toggleMedicalField();
    toggleMedicationField();

    const btn = document.getElementById('donorNotifBtn');
    const box = document.getElementById('donorNotifBox');
    if (btn && box) {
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
});
</script>
@endsection