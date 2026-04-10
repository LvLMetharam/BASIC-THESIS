<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    @vite('resources/css/app.css')
    @stack('styles')
</head>
<body class="bg-red-50 text-gray-800 m-0 p-0">
    
    <!-- Main Content -->
    @yield('content')

</body>
</html>