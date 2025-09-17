<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script>
        function toggleSettings() {
            document.getElementById('settings-section').classList.toggle('hidden');
        }
    </script>
</head>
<body class="bg-gray-100 min-h-screen p-8">


    <!-- Profile Card -->
    <div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow text-center">
        @if($user->profile_picture)
            <img src="{{ asset('storage/'.$user->profile_picture) }}" 
                 class="w-24 h-24 rounded-full mx-auto object-cover mb-4">
        @else
            <div class="w-24 h-24 rounded-full bg-gray-300 mx-auto mb-4 flex items-center justify-center text-gray-500">
                No Photo
            </div>
        @endif

        <h2 class="text-xl font-semibold">{{ $user->name }}</h2>
        <p class="text-gray-600">{{ $user->email }}</p>
        <p class="text-sm mt-2 px-3 py-1 bg-red-100 text-red-600 inline-block rounded">{{ ucfirst($user->role) }}</p>
<br>
        <button onclick="toggleSettings()" 
            class="mt-6 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
            ⚙️ Edit Account Settings
        </button>
    </div>

    <!-- Hidden Settings Section -->
    <div id="settings-section" class="max-w-3xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6 mt-8 hidden">

        <!-- Profile Info -->
        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-lg font-semibold mb-4">Profile Information</h2>

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('account.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block font-medium mb-1">Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                        class="w-full border rounded-lg p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block font-medium mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                        class="w-full border rounded-lg p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block font-medium mb-1">Profile Picture</label>
                    <input type="file" name="profile_picture" class="w-full border rounded-lg p-2">
                </div>

                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                    Save Changes
                </button>
            </form>
        </div>

        <!-- Change Password -->
        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-lg font-semibold mb-4">Change Password</h2>

            <form action="{{ route('account.password') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block font-medium mb-1">Current Password</label>
                    <input type="password" name="current_password" class="w-full border rounded-lg p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block font-medium mb-1">New Password</label>
                    <input type="password" name="new_password" class="w-full border rounded-lg p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block font-medium mb-1">Confirm New Password</label>
                    <input type="password" name="new_password_confirmation" class="w-full border rounded-lg p-2" required>
                </div>

                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                    Update Password
                </button>
            </form>
        </div>
    </div>

</body>
</html>
