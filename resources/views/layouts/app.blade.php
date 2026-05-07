<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>


    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow p-4 px-12 flex justify-between items-center mb-6">
        <div class="font-bold text-xl text-blue-600">Sistem Penjualan</div>
        <div>
            <span class="mr-4">Halo, {{ Auth::user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-red-500 hover:underline cursor-pointer">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container mx-auto px-4">
        @yield('content')
    </div>
</body>
</html>