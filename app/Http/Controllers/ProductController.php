<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // app/Http/Controllers/ProductController.php

    // Menampilkan semua produk (Read)
    public function index()
    {
        $products = Product::latest()->paginate(10); // Ambil data & paginasi
        return view('products.index', compact('products'));
    }

    // Menampilkan form tambah produk (Create)
    public function create()
    {
        return view('products.create');
    }

    // Menyimpan produk baru ke database
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'sku' => 'required|string|unique:products',
            'kategori' => 'required|string',
            'jumlah_stok' => 'required|integer',
            'harga' => 'required|numeric',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Menampilkan form edit produk (Update)
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // Mengupdate data produk di database
    public function update(Request $request, Product $product)
    {
        // Validasi data, aturan 'unique' disesuaikan agar
        // tidak error saat SKU tidak diubah.
        $validatedData = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'sku'         => 'required|string|max:50|unique:products,sku,' . $product->id,
            'kategori'    => 'required|string|max:100',
            'jumlah_stok' => 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
        ]);

        // Update data produk di database
        $product->update($validatedData);

        // Redirect kembali ke halaman daftar produk dengan pesan sukses
        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil diperbarui!');
    }

    // Menghapus produk (Delete)
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
