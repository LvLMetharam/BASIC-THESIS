@extends('layouts.app')

@section('title', 'Privacy Policy')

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
                Privacy Policy
            </h1>
            <p class="text-sm text-gray-500 mb-6">
                Last Updated: March 2026
            </p>

            <!-- Content -->
            <div class="space-y-5 text-gray-700 text-sm leading-relaxed">

                <div>
                    <h2 class="font-semibold text-red-600">1. Information We Collect</h2>
                    <p>
                        We collect personal information such as name, email, contact number, and donation history.
                    </p>
                </div>

                <div>
                    <h2 class="font-semibold text-red-600">2. How We Use Data</h2>
                    <p>
                        Data is used for managing accounts, donations, and system functionality.
                    </p>
                </div>

                <div>
                    <h2 class="font-semibold text-red-600">3. Data Sharing</h2>
                    <p>
                        Your data is only shared with authorized healthcare personnel.
                    </p>
                </div>

                <div>
                    <h2 class="font-semibold text-red-600">4. Data Security</h2>
                    <p>
                        We implement security measures to protect your information.
                    </p>
                </div>

                <div>
                    <h2 class="font-semibold text-red-600">5. User Rights</h2>
                    <p>
                        You may access, update, or request deletion of your data.
                    </p>
                </div>

                <div>
                    <h2 class="font-semibold text-red-600">6. Contact</h2>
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