<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donor Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
        <h1 class="text-2xl font-bold text-center text-red-600 mb-6">🩸 Donor Signup</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc ml-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('signup.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block font-medium mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full border rounded-lg p-2 focus:ring-red-500 focus:border-red-500" required>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full border rounded-lg p-2 focus:ring-red-500 focus:border-red-500" required>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Password</label>
                <input type="password" name="password"
                    class="w-full border rounded-lg p-2 focus:ring-red-500 focus:border-red-500" required>
                <p class="text-sm text-gray-500 mt-1">Minimum 8 characters</p>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation"
                    class="w-full border rounded-lg p-2 focus:ring-red-500 focus:border-red-500" required>
            </div>

            <button type="submit" class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700">
                Create Donor Account
            </button>
        </form>
    </div>

</body>
</html>
