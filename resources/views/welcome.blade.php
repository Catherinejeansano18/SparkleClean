<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SparkleClean - Laundry Management</title>
    <!-- Tailwind/Vite from app layout -->
</head>
<body class="font-sans antialiased bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <!-- Navigation -->
    @include('layouts.navigation')

    <main class="container mx-auto px-4 py-20">
        <div class="text-center mb-16">
            <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6">
                Welcome to <span class="text-blue-600">SparkleClean</span>
            </h1>
            <p class="text-xl text-gray-600 mb-12 max-w-2xl mx-auto">
                Professional laundry management system. Login or register to manage orders and inventory.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('login') }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-lg text-lg font-semibold shadow-lg transition-all duration-300">
                    Login Now
                </a>
                <a href="{{ route('register') }}" 
                   class="bg-green-600 hover:bg-green-700 text-white px-8 py-4 rounded-lg text-lg font-semibold shadow-lg transition-all duration-300">
                    Register Free
                </a>
            </div>
        </div>
        <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <div class="bg-white p-8 rounded-2xl shadow-xl">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Manage Orders</h3>
                <p>Track laundry pickups, services, and payments effortlessly.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-xl">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Inventory Control</h3>
                <p>Keep stock of detergents and supplies in real-time.</p>
            </div>
        </div>
    </main>
</body>
</html>
