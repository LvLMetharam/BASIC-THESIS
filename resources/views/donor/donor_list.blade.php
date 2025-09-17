<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donor List</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
    <div class="max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold text-red-600 mb-6 text-center">Donor List</h1>

        <!-- Donor List Table -->
        <div class="overflow-x-auto bg-white shadow-lg rounded-lg">
            <table class="min-w-full text-sm text-gray-700">
                <thead class="bg-red-600 text-white text-left">
                    <tr>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Blood Type</th>
                        <th class="px-6 py-3">Contact</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donors as $donor)
                        <tr class="border-b hover:bg-gray-50 cursor-pointer"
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
                            <td class="px-6 py-3 font-medium text-blue-600 hover:underline">
                                {{ $donor->name }}
                            </td>
                            <td class="px-6 py-3 font-bold text-red-600">{{ $donor->blood_type }}</td>
                            <td class="px-6 py-3">{{ $donor->contact_number }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <div x-data="{ open: false, donor: {} }"
         @open-modal.window="open = true; donor = $event.detail"
         x-show="open"
         x-cloak
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg w-96 p-6 relative">
            <button @click="open = false"
                    class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">✖</button>

            <h2 class="text-xl font-bold text-red-600 mb-4" x-text="donor.name"></h2>
            <ul class="space-y-2 text-sm text-gray-700">
                <li><strong>Donor ID:</strong> <span x-text="donor.donor_id"></span></li>
                <li><strong>Blood Type:</strong> <span x-text="donor.blood_type"></span></li>
                <li><strong>Contact:</strong> <span x-text="donor.contact_number"></span></li>
                <li><strong>Email:</strong> <span x-text="donor.email"></span></li>
                <li><strong>Last Donated:</strong> <span x-text="donor.last_donated"></span></li>
            </ul>
        </div>
    </div>
</body>
</html>
