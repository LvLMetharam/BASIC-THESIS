@extends('layouts.app')

@section('title', 'Terms of Service')

@push('styles')
<style>
    nav.bg-red-600 { display: none !important; }
</style>
@endpush

@section('content')

<div class="min-h-screen bg-gradient-to-b from-red-100 via-red-50 to-white py-10 px-4">
    <div class="max-w-4xl mx-auto">

        <!-- Card -->
        <div class="bg-white shadow-xl rounded-3xl p-8">

            <!-- Header -->
            <h1 class="text-3xl font-bold text-red-700 mb-2">
                Terms of Service
            </h1>
            <p class="text-sm text-gray-500 mb-6">
                Last Updated: March 2026
            </p>

            <!-- Content -->
            <div class="space-y-5 text-gray-700 text-sm leading-relaxed">

                <div>
                    <h2 class="font-semibold text-red-600">1. Acceptance of Terms</h2>
                    <p>
                        By using B.A.S.I.C, you agree to follow these terms and conditions.
                    </p>
                </div>

                <div>
                    <h2 class="font-semibold text-red-600">2. Service Description</h2>
                    <p>
                        This system connects blood donors and healthcare providers, manages donation records,
                        and provides communication tools.
                    </p>
                </div>

                <div>
                    <h2 class="font-semibold text-red-600">3. User Eligibility</h2>
                    <p>
                        Users must be 18–65 years old and provide accurate information.
                    </p>
                </div>

                <div>
                    <h2 class="font-semibold text-red-600">4. User Responsibilities</h2>
                    <p>
                        Users must not misuse the system or provide false data.
                    </p>
                </div>

                <div>
                    <h2 class="font-semibold text-red-600">5. Medical Disclaimer</h2>
                    <p>
                        This system does not replace professional medical advice.
                    </p>
                </div>

                <div>
                    <h2 class="font-semibold text-red-600">6. Termination</h2>
                    <p>
                        Accounts may be suspended if rules are violated.
                    </p>
                </div>

                <div>
                    <h2 class="font-semibold text-red-600">7. Contact</h2>
                    <p>
                        Email: support@basicph.site
                    </p>
                </div>

            </div>

            <!-- Back Button -->
            <div class="mt-8">
                <a href="{{ url()->previous() }}"
                   class="inline-block bg-red-600 text-white px-6 py-2 rounded-xl text-sm hover:bg-red-700 transition">
                    ← Back
                </a>
            </div>

        </div>
    </div>
</div>

@endsection