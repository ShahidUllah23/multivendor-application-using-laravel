@extends('admin.layouts.layout')

@section('admin_page_title')
    Settings - Admin Panel
@endsection

@section('admin_layout')
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="bg-white shadow-xl rounded-lg p-6">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">🏠 Home Page Settings</h2>

            {{-- Show Validation Errors --}}
            @if ($errors->any())
                <div class="bg-yellow-100 text-yellow-800 p-4 rounded mb-4">
                    <ul class="list-disc pl-6">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Show Success Message --}}
            @if (session('message'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
                    {{ session('message') }}
                </div>
            @endif

            <form method="POST" action="">
                @csrf

                {{-- Discounted Product --}}
                <div class="mb-4">
                    <label for="discounted_product_id" class="block text-sm font-medium text-gray-700 mb-1">Discounted
                        Product</label>
                    <select name="discounted_product_id" id="discounted_product_id"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Discount Percent --}}
                <div class="mb-4">
                    <label for="discount_percent" class="block text-sm font-medium text-gray-700 mb-1">Discount Percent
                        (%)</label>
                    <input type="number" name="discount_percent" id="discount_percent"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                        placeholder="e.g. 20">
                </div>

                {{-- Discount Heading --}}
                <div class="mb-4">
                    <label for="discount_heading" class="block text-sm font-medium text-gray-700 mb-1">Discount
                        Heading</label>
                    <input type="text" name="discount_heading" id="discount_heading"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Super Summer Sale!">
                </div>

                {{-- Discount Subheading --}}
                <div class="mb-4">
                    <label for="discount_subheading" class="block text-sm font-medium text-gray-700 mb-1">Discount Sub
                        Text</label>
                    <input type="text" name="discount_subheading" id="discount_subheading"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Grab it before it's gone!">
                </div>

                <hr class="my-6">

                {{-- Featured Product 1 --}}
                <div class="mb-4">
                    <label for="featured_product_1_id" class="block text-sm font-medium text-gray-700 mb-1">Featured Product
                        1</label>
                    <select name="featured_product_1_id" id="featured_product_1_id"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Featured Product 2 --}}
                <div class="mb-6">
                    <label for="featured_product_2_id" class="block text-sm font-medium text-gray-700 mb-1">Featured Product
                        2</label>
                    <select name="featured_product_2_id" id="featured_product_2_id"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow">
                    💾 Update Homepage Settings
                </button>
            </form>
        </div>
    </div>
@endsection
