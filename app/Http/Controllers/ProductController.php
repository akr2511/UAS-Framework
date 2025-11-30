<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * 1. READ (Tampilkan Data + Search + Pagination)
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Logika Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%')
                  ->orWhere('kategori', 'like', '%' . $search . '%');
            });
        }

        // Sorting default: Terbaru & Pagination
        $products = $query->latest()->paginate(10);

        return view('products.index', compact('products'));
    }

    /**
     * 2. CREATE (Tampilkan Form Tambah)
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * 3. STORE (Simpan Data Baru)
     */
    public function store(Request $request)
    {
        // Validasi dan simpan data yang valid ke variabel $validated
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
            'kategori'    => 'nullable|string',
        ]);

        // Simpan menggunakan data yang sudah divalidasi (Aman dari MassAssignment)
        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * 4. EDIT (Tampilkan Form Edit)
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * 5. UPDATE (Simpan Perubahan Data)
     */
    public function update(Request $request, Product $product)
    {
        // Validasi
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
            'kategori'    => 'nullable|string',
        ]);

        // Update menggunakan data valid
        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Data barang berhasil diperbarui!');
    }

    /**
     * 6. DELETE (Hapus Data)
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Barang berhasil dihapus.');
    }

    /**
     * 7. EXPORT (Download CSV - Native PHP)
     */
    public function export()
    {
        $fileName = 'stok_barang_toko_abc.csv';
        $products = Product::all();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('ID', 'Nama Barang', 'Stok', 'Harga', 'Kategori', 'Tanggal Update');

        $callback = function() use($products, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($products as $product) {
                fputcsv($file, array(
                    $product->id,
                    $product->nama_barang,
                    $product->stok,
                    $product->harga,
                    $product->kategori,
                    $product->updated_at->format('d-m-Y H:i')
                ));
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}