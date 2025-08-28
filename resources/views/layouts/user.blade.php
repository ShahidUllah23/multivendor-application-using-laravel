<!DOCTYPE html>
<html lang="en" x-data="{ showDesktopCat: false, showMobileMenu: false, showMobileCat: false, openCart: false }"
    @click.away="showDesktopCat = false; showMobileMenu = false; showMobileCat = false; openCart = false">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ecommerce Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="font-sans bg-white text-gray-800">

    <!-- Header -->
    <header class="bg-white shadow">
        <div class="container mx-auto flex justify-between items-center py-3 px-4">
            <div class="flex items-center gap-2">
                <button @click.stop="showMobileMenu = !showMobileMenu"
                    class="md:hidden text-blue-600 text-2xl focus:outline-none">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="text-xl font-bold text-blue-600">QuickCart</h1>
            </div>

            <!-- Search Bar -->
            @livewire('ProductSearchComponent')

            <!-- Icons -->
            <div class="flex items-center gap-4">
                <!-- Cart -->
                <div class="relative">
                    <button @click.stop="openCart = !openCart"
                        class="text-white bg-orange-400 px-3 py-2 rounded-lg hover:bg-orange-500">
                        <i class="bi bi-cart-fill"></i>
                    </button>

                    <!-- Cart Dropdown -->
                    @livewire('CartComponent')
                </div>

                <!-- Sign In -->
                <button class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Sign In</button>
            </div>
        </div>
    </header>

    <!-- Desktop Nav -->
    <nav class="bg-blue-600 hidden md:block">
        <div class="container mx-auto px-4">
            <ul class="flex justify-center items-center gap-6 text-white font-medium py-3 relative">
                <li><a href="#" class="hover:underline">Trending</a></li>
                <li class="relative">
                    <button @click.stop="showDesktopCat = !showDesktopCat"
                        class="hover:underline flex items-center gap-1 focus:outline-none">
                        Categories <i class="bi bi-caret-down-fill text-xs"></i>
                    </button>
                    <ul x-show="showDesktopCat" x-transition
                        class="absolute top-full left-0 bg-white shadow-md text-gray-700 py-2 w-48 rounded-md mt-2 z-10"
                        style="display: none;">
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">Accessories</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">Electronics</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">Fashion</a></li>
                    </ul>
                </li>
                <li><a href="#" class="hover:underline">Discounts</a></li>
                <li><a href="#" class="hover:underline">Gift Collections</a></li>
                <li><a href="#" class="hover:underline">Stores</a></li>
            </ul>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <nav x-show="showMobileMenu" x-transition class="bg-blue-600 md:hidden">
        <ul class="flex flex-col gap-2 text-white text-sm font-medium py-4 px-4">
            <li><a href="#" class="block py-1">Trending</a></li>
            <li>
                <details class="group">
                    <summary class="flex items-center justify-between cursor-pointer py-1">
                        Categories <i class="bi bi-caret-down-fill"></i>
                    </summary>
                    <ul class="bg-blue-700 rounded mt-2">
                        <li><a href="#" class="block px-4 py-2 hover:bg-blue-800">Accessories</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-blue-800">Electronics</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-blue-800">Fashion</a></li>
                    </ul>
                </details>
            </li>
            <li><a href="#" class="block py-1">Discounts</a></li>
            <li><a href="#" class="block py-1">Gift Collections</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto my-6 px-4">
        @yield('home')
    </main>

    <!-- Flash Sale Banner -->
    @livewire('FlashSaleCountdownComponent')

    <!-- Footer -->
    <footer class="bg-neutral-900 text-white py-12 mt-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center md:text-left">
                <div>
                    <h5 class="font-bold mb-2">Our Ecommerce</h5>
                    <p class="text-gray-400">Where brands meet happiness.<br />Customer smile is our first
                        priority.</p>
                </div>
                <div>
                    <h5 class="font-bold mb-2">About Us</h5>
                    <ul class="space-y-1 text-gray-400">
                        <li><a href="#" class="hover:text-white">About Ecommerce</a></li>
                        <li><a href="#" class="hover:text-white">Career</a></li>
                        <li><a href="#" class="hover:text-white">Sponsors</a></li>
                        <li><a href="#" class="hover:text-white">Campaign</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-bold mb-2">Stores</h5>
                    <ul class="space-y-1 text-gray-400">
                        <li><a href="#" class="hover:text-white">Nick's T-shirt</a></li>
                        <li><a href="#" class="hover:text-white">Decor Plus+</a></li>
                        <li><a href="#" class="hover:text-white">Vlad Sports</a></li>
                        <li><a href="#" class="hover:text-white">IQ360</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-bold mb-2">Important</h5>
                    <ul class="space-y-1 text-gray-400">
                        <li><a href="#" class="hover:text-white">Privacy</a></li>
                        <li><a href="#" class="hover:text-white">Cookie Policy</a></li>
                        <li><a href="#" class="hover:text-white">Terms & Conditions</a></li>
                        <li><a href="#" class="hover:text-white">Refund Policy</a></li>
                    </ul>
                </div>
            </div>
            <hr class="border-gray-700 my-6" />
            <div class="text-center text-sm text-gray-400">
                &copy; 2025 Ecommerce. All rights reserved.
            </div>
        </div>
    </footer>

</body>

</html>
