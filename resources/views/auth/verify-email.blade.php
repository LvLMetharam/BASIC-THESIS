<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email | B.A.S.I.C</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-red-50 flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg border-l-4 border-red-700 p-8">
        <h1 class="text-2xl font-bold text-red-700 mb-3">Verify your email</h1>

        <p class="text-sm text-gray-700 mb-4">
            We sent a verification link to your email address.
            Please open it and click the verification link before accessing your account.
        </p>

        @if (session('status'))
            <div class="mb-4 rounded-lg bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
            @csrf
            <button type="submit"
                class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-3 rounded-xl transition">
                Resend verification email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full border border-red-700 text-red-700 hover:bg-red-50 font-semibold py-3 rounded-xl transition">
                Log out
            </button>
        </form>
    </div>
</body>
</html>