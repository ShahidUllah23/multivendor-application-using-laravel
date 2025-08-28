<div x-show="openCart" x-transition class="absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-lg p-4 z-50"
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
    <div class="mt-2 border-t pt-2 font-bold">Total: $380</div>
</div>
