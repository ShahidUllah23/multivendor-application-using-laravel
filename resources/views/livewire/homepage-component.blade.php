<div>
    {{-- SECTION 1: Banner --}}
    <div class="max-w-7xl mx-auto px-4 py-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Large Banner Left -->
            <div
                class="md:col-span-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-3xl p-10 flex items-center justify-between overflow-hidden relative shadow-lg">
                <div class="z-10 space-y-3">
                    <h1 class="text-6xl font-extrabold drop-shadow-lg">75% OFF</h1>
                    <p class="text-xl font-medium">Grand Opening Discount</p>
                    <p class="text-sm text-white/90">Grab your favorite items during our limited-time launch event!</p>
                </div>
                <img src="https://pngimg.com/uploads/running_shoes/running_shoes_PNG5823.png" alt="Shoes"
                    class="w-48 md:w-60 drop-shadow-2xl absolute right-4 bottom-2 md:static md:right-auto md:bottom-auto" />
            </div>

            <!-- Right Two Small Banners -->
            <div class="flex flex-col gap-6">
                <div
                    class="bg-gradient-to-r from-fuchsia-700 to-pink-500 rounded-3xl p-6 text-white flex items-center justify-between shadow-lg">
                    <div>
                        <h5 class="text-xl font-bold">Comfy</h5>
                        <p class="text-sm opacity-90">Bean Bag Chair</p>
                    </div>
                    <img src="https://pngimg.com/uploads/armchair/armchair_PNG7037.png" class="w-20 drop-shadow-md"
                        alt="">
                </div>
                <div
                    class="bg-gradient-to-r from-sky-500 to-rose-500 rounded-3xl p-6 text-white flex items-center justify-between shadow-lg">
                    <div>
                        <h5 class="text-xl font-bold">VR</h5>
                        <p class="text-sm opacity-90">Gaming Glasses</p>
                    </div>
                    <img src="https://pngimg.com/uploads/vr_glasses/vr_glasses_PNG43.png" class="w-20 drop-shadow-md"
                        alt="">
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 2: Discover Categories --}}
    <div class="max-w-7xl mx-auto px-4 py-10 text-center">
        <h3 class="text-3xl font-bold mb-1">Discover Your Required Product</h3>
        <p class="text-gray-500 mb-6">From 267+ Different Vendors, 30+ Categories</p>
        <div class="flex flex-wrap justify-center gap-3">
            <button
                class="bg-yellow-400 hover:bg-yellow-500 text-black font-medium px-5 py-2 rounded-full transition">🔥
                Hot in Sale</button>
            <button class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-full transition">🎮
                Gaming Equipments</button>
            <button class="bg-sky-500 hover:bg-sky-600 text-white font-medium px-5 py-2 rounded-full transition">👟
                Shoes</button>
            <button class="bg-gray-900 hover:bg-gray-800 text-white font-medium px-5 py-2 rounded-full transition">👔
                Men's Fashion</button>
            <button class="bg-gray-400 hover:bg-gray-500 text-black font-medium px-5 py-2 rounded-full transition">🏠
                Home Decor</button>
        </div>
    </div>

    {{-- SECTION 3: Product Cards --}}
    <div class="max-w-7xl mx-auto px-4 py-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @for ($i = 1; $i <= 8; $i++)
                <div class="bg-green-100 rounded-3xl shadow hover:shadow-xl transition p-5 relative">
                    <!-- Icons: Wishlist & Compare -->
                    <div class="absolute top-3 right-3 flex flex-col gap-2">
                        <button class="bg-white p-2 rounded-full shadow hover:bg-pink-100 transition">
                            <i class="bi bi-heart text-pink-600 text-lg"></i>
                        </button>
                        <button class="bg-white p-2 rounded-full shadow hover:bg-blue-100 transition">
                            <i class="bi bi-arrow-left-right text-blue-600 text-lg"></i>
                        </button>
                    </div>

                    <!-- Product Image -->
                    <div class="flex items-center justify-center h-40 mb-4">
                        <img src="https://pngimg.com/uploads/running_shoes/running_shoes_PNG5823.png"
                            alt="Product {{ $i }}" class="max-h-full drop-shadow-md">
                    </div>

                    <!-- Product Info -->
                    <div class="text-center">
                        <h6 class="font-bold text-lg">Product {{ $i }}</h6>
                        <p class="text-sm text-gray-600">Awesome gadget or fashion gear</p>
                        <p class="text-blue-600 font-semibold mt-1">${{ 10 + $i }}.00</p>
                        <button
                            class="mt-4 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-full text-sm transition">
                            <i class="bi bi-cart-plus mr-1"></i> Add to Cart
                        </button>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</div>
