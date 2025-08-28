<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SellerStoreController extends Controller
{
    // GET /store/create -> vendor.store
    public function index(): View
    {
        return view('seller.store.create');
    }

    // GET /store/manage -> vendor.store.manage
    public function manage(): View
    {
        $stores = Store::where('user_id', Auth::id())->get();
        return view('seller.store.manage', compact('stores'));
    }

    // POST /store/publish -> create.store
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => 'required|string|min:3|max:100|unique:stores',
            'details' => 'required|string|max:500',
            'slug' => 'required|string|unique:stores',
        ]);

        try {
            Store::create([
                'store_name' => $validated['store_name'],
                'details' => $validated['details'],
                'slug' => $validated['slug'],
                'user_id' => Auth::id(),
            ]);

            return redirect()->route('vendor.store')->with('success', 'Store created successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to create store: ' . $e->getMessage()]);
        }
    }

    // GET /store/{id} -> show.store
    public function showstore(int $id): View
    {
        $store = Store::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('seller.store.show', compact('store'));
    }

    // ✅ NEW: GET /store/edit/{id} -> edit.store
    public function editstore(int $id): View
    {
        $store = Store::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('seller.store.edit', compact('store'));
    }

    // PUT /store/update/{id} -> update.store
    public function updatestore(Request $request, int $id): RedirectResponse
    {
        $store = Store::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $validated = $request->validate([
            'store_name' => 'required|string|min:3|max:100|unique:stores,store_name,' . $store->id,
            'details' => 'required|string|max:500',
            'slug' => 'required|string|unique:stores,slug,' . $store->id,
        ]);

        try {
            $store->update([
                'store_name' => $validated['store_name'],
                'details' => $validated['details'],
                'slug' => $validated['slug'],
            ]);

            return redirect()->route('vendor.store.manage')->with('success', 'Store updated successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update store: ' . $e->getMessage()]);
        }
    }

    // DELETE /store/delete/{id} -> delete.store
    public function deletestore(int $id): RedirectResponse
    {
        $store = Store::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        try {
            $store->delete();
            return redirect()->route('vendor.store.manage')->with('success', 'Store deleted successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete store: ' . $e->getMessage()]);
        }
    }
}
