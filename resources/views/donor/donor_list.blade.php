<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donor List | PulsePoint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            min-height: 100vh;
            color: #374151;
            position: relative;
            padding-bottom: 2rem;
        }
        
        .header-container {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(185, 28, 28, 0.1);
        }
        
        .card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(185, 28, 28, 0.15);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
      
        
        .table-row {
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(185, 28, 28, 0.1);
        }
        
        .table-row:hover {
            background: rgba(185, 28, 28, 0.03);
        }
        
        .blood-badge {
            transition: all 0.3s ease;
            background: rgba(185, 28, 28, 0.1);
        }
        
        .blood-badge:hover {
            transform: scale(1.05);
            box-shadow: 0 0 15px rgba(185, 28, 28, 0.2);
        }
        
        .modal-content {
            animation: modalFadeIn 0.3s ease-out;
        }
        
        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        
        .back-btn {
            transition: all 0.3s ease;
        }
        
        .back-btn:hover {
            transform: translateX(-5px);
        }
        
        .pulse-icon {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        [x-cloak] { display: none !important; }
        
        /* Fixed column widths */
        .table-container {
            width: 100%;
            display: table;
        }
        
        .name-column {
            width: 40%;
        }
        
        .blood-column {
            width: 20%;
        }
        
        .contact-column {
            width: 40%;
        }
        
        /* Ensure table cells align properly */
        .table-cell {
            display: table-cell;
            vertical-align: middle;
        }
    </style>
</head>
<body class="font-sans">

    <!-- Header -->
    <div class="header-container py-4 px-6 mb-6">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <a href="{{ url()->previous() }}" class="back-btn inline-flex items-center text-[#b91c1c] font-semibold hover:text-[#8B0000]">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </a>
            
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-[#b91c1c] flex items-center justify-center rounded-full pulse-icon">
                    <img src="{{ asset('gallery/character.png') }}" alt="PulsePoint Logo" class="w-8 h-8">
                </div>
                <span class="font-bold text-xl text-[#b91c1c]">PulsePoint</span>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-6 mb-10">
        <!-- Page Header -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-[#b91c1c] mb-4 flex items-center justify-center gap-3">
                <i class="fas fa-users"></i> Donor List
            </h1>
            <p class="text-gray-600 text-lg">Manage and view all blood donors in the system</p>
        </div>

        <!-- Donor List Table -->
        <div class="card rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-gray-700">
                    <thead class="bg-red-600 text-white">
                        <tr>
                            <th class="px-6 py-4 font-medium text-left name-column">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-user"></i> Name
                                </div>
                            </th>
                            <th class="px-6 py-4 font-medium text-left blood-column">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-tint"></i> Blood Type
                                </div>
                            </th>
                            <th class="px-6 py-4 font-medium text-left contact-column">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-phone"></i> Contact
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($donors as $donor)
                            <tr class="table-row hover:bg-gray-50 cursor-pointer"
                                x-data
                                @click="$dispatch('open-modal', {
                                    id: '{{ $donor->id }}',
                                    name: '{{ $donor->name }}',
                                    donor_id: '{{ $donor->donor_id }}',
                                    blood_type: '{{ $donor->blood_type }}',
                                    contact: '{{ $donor->contact_number }}',
                                    email: '{{ $donor->email }}',
                                    last_donated: '{{ $donor->last_donated }}'
                                })">
                                <td class="px-6 py-4 font-medium text-blue-600 hover:underline name-column">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-red-600"></i>
                                        </div>
                                        {{ $donor->name }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 blood-column">
                                    <span class="blood-badge px-3 py-1 rounded-full text-sm font-bold">
                                        {{ $donor->blood_type }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 contact-column">{{ $donor->contact_number }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div x-data="{ open: false, donor: {} }"
         @open-modal.window="open = true; donor = $event.detail"
         x-show="open"
         x-cloak
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="modal-content card rounded-2xl w-full max-w-md p-6 relative">
            <button @click="open = false"
                    class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>

            <div class="flex items-center gap-4 mb-6">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-tie text-2xl text-red-600"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-red-600" x-text="donor.name"></h2>
                    <p class="text-sm text-gray-500">Donor ID: <span x-text="donor.donor_id"></span></p>
                </div>
            </div>
            
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-tint text-red-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Blood Type</p>
                        <p class="font-semibold" x-text="donor.blood_type"></p>
                    </div>
                </div>
                
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-phone text-red-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Contact Number</p>
                        <p class="font-semibold" x-text="donor.contact"></p>
                    </div>
                </div>
                
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-envelope text-red-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Email Address</p>
                        <p class="font-semibold" x-text="donor.email"></p>
                    </div>
                </div>
                
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar text-red-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Last Donation</p>
                        <p class="font-semibold" x-text="donor.last_donated ? donor.last_donated : 'Never'"></p>
                    </div>
                </div>
            </div>
            
            <div class="flex gap-3 mt-8">
                
            </div>
        </div>
    </div>

    <!-- Footer Spacing -->
    <div class="mt-16"></div>

</body>
</html>