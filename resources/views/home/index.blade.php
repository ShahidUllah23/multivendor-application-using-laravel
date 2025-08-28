@extends('layouts.user')

@section('home')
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
        @livewire('HomeProductFilterComponent')
    </div>
@endsection
