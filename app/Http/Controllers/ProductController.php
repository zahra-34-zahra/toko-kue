<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'nullable|integer',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Proses upload file gambar jika ada
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/products'), $filename);
            $validated['image'] = 'storage/products/' . $filename;
        }

        $validated['stock'] = $validated['stock'] ?? 10;

        Product::create($validated);

        return redirect()->back()->with('success', 'Menu kue baru berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        return Inertia::render('Admin/Products/Edit', [
            'product' => $product
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'nullable|integer',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Disamakan dengan store()
        ]);

        // Proses upload file gambar baru jika ada saat diedit
        if ($request->hasFile('image')) {
            // (Opsional) Hapus file lama jika ingin menghemat storage
            if ($product->image && file_exists(public_path($product->image))) {
                @unlink(public_path($product->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/products'), $filename);
            $validated['image'] = 'storage/products/' . $filename;
        } else {
            // Jika tidak mengupload gambar baru, gunakan gambar lama
            unset($validated['image']);
        }

        $product->update($validated);

        // Menggunakan redirect()->back() agar tetap di halaman dashboard admin
        return redirect()->back()->with('success', 'Menu kue berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        // Hapus file gambar fisik jika ada
        if ($product->image && file_exists(public_path($product->image))) {
            @unlink(public_path($product->image));
        }

        $product->delete();

        return redirect()->back()->with('success', 'Produk berhasil dihapus dari katalog.');
    }
}