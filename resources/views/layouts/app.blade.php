<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-red-50 text-gray-800">

   

    <!-- Main Content -->
    <div class="p-6">
        @yield('content')
    </div>

</body>
</html>
