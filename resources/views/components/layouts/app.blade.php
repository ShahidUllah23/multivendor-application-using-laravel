<!DOCTYPE html>
<html lang="en" x-data="{ showDesktopCat: false, showMobileMenu: false, showMobileCat: false }"
    @click.away="showDesktopCat = false; showMobileMenu = false; showMobileCat = false">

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
            <div class="hidden md:flex w-1/2">
                <input type="text" placeholder="Search Product..."
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring focus:border-blue-400" />
            </div>

            <!-- Icons -->
            <div class="flex items-center gap-4">
                <!-- Cart -->
                <div x-data="{ openCart: false }" class="relative" @click.outside="openCart = false">
                    <button @click="openCart = !openCart"
                        class="text-white bg-orange-400 px-3 py-2 rounded-lg hover:bg-orange-500">
                        <i class="bi bi-cart-fill"></i>
                    </button>

                    <!-- Cart Dropdown -->
                    <div x-show="openCart" x-transition
                        class="absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-lg p-4 z-50"
                        style="display: none;">
                        <h3 class="text-lg font-semibold mb-2 border-b pb-2">Cart</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center border px-2 py-1 rounded">
                                <span>Item Name</span>
                                <div class="flex items-center gap-1">
                                    <button class="border px-2">-</button>
                                    <span>1</span>
                                    <button class="border px-2">+</button>
                                </div>
                                <span>$190</span>
                                <button class="text-red-500"><i class="bi bi-trash-fill"></i></button>
                            </div>
                        </div>
                        <div class="mt-2 border-t pt-2 font-bold">Total: $190</div>
                    </div>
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
                        class="absolute top-full left-0 bg-white shadow-md text-gray-700 py-2 w-48 rounded-md mt-2 z-10">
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
        {{ $slot }}
    </main>

    <!-- Flash Sale Banner -->
    <section
        class="bg-gradient-to-r from-orange-400 to-pink-500 text-white text-center py-10 rounded-xl mx-4 md:mx-auto max-w-7xl mt-12 shadow-md">
        <h2 class="text-3xl font-semibold mb-6 flex justify-center items-center gap-2">
            <svg class="w-6 h-6 text-yellow-300 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                <path
                    d="M11.3 1.046a1 1 0 00-1.6 0l-8 12A1 1 0 002.6 15h5.508l-1.408 3.525a1 1 0 001.792.9l8-12a1 1 0 00-.857-1.475H9.4l1.9-3.904z" />
            </svg>
            Flash Sell Ending
        </h2>
        <div class="flex justify-center items-center gap-4 text-xl font-bold">
            <div class="flex flex-col items-center bg-white text-pink-600 px-4 py-2 rounded-md shadow">
                <span class="text-3xl">07</span>
                <span class="text-sm font-semibold">Days</span>
            </div>
            <div class="flex flex-col items-center bg-white text-pink-600 px-4 py-2 rounded-md shadow">
                <span class="text-3xl">12</span>
                <span class="text-sm font-semibold">Hours</span>
            </div>
            <div class="flex flex-col items-center bg-white text-pink-600 px-4 py-2 rounded-md shadow">
                <span class="text-3xl">59</span>
                <span class="text-sm font-semibold">Mins</span>
            </div>
            <div class="flex flex-col items-center bg-white text-pink-600 px-4 py-2 rounded-md shadow">
                <span class="text-3xl">59</span>
                <span class="text-sm font-semibold">Secs</span>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-neutral-900 text-white py-12 mt-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center md:text-left">
                <div>
                    <h5 class="font-bold mb-2">Our Ecommerce</h5>
                    <p class="text-gray-400">Where brands meet happiness.<br />Customer smile is our first
                        priority.
                    </p>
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
    <!-- Scripts -->
    <script>
        // Mobile Menu Toggle
        document.addEventListener("DOMContentLoaded", () => {
                    const mobileToggle = document.getElementById("mobileToggle");
                    const mobileMenu = document.getElementById("mobileMenu");

                    mobileToggle?.addEventListener("click", (e) => {
                        e.stopPropagation();
                        mobileMenu.classList.toggle("hidden");
                    });

                    // Desktop Category Dropdown
                    const desktopCategoryBtn = document.getElementById("desktopCategoryBtn");
                    const desktopCategoryDropdown = document.getElementById("desktopCategoryDropdown");

                    desktopCategoryBtn.addEventListener("click", (e) => {
                        e.stopPropagation();
                        desktopCategoryDropdown.classList.toggle("hidden");
                    });

                    // Cart Dropdown
                    const cartToggle = document.getElementById("cartToggle");
                    const cartDropdown = document.getElementById("cartDropdown");

                    cartToggle.addEventListener("click", (e) => {
                        e.stopPropagation();
                        cartDropdown.classList.toggle("hidden");
                    });

                    // Click outside to close dropdowns
                    document.addEventListener("click", () => {
                        desktopCategoryDropdown.classList.add("hidden");
                        cartDropdown.classList.add("hidden");
                        mobileMenu.classList.add("hidden");
                    });
    </script>

</body>

</html>
