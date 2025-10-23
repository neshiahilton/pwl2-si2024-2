<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category_product;
use App\Models\TransaksiPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TransaksiController extends Controller
{
    public function index(): View
    {
        $transaksiModel = new TransaksiPenjualan();

        $pendapatanHariIni = $transaksiModel->whereDate('created_at', today())->sum('total_harga');
        $jumlahTransaksiHariIni = $transaksiModel->whereDate('created_at', today())->count();
        $transaksis = $transaksiModel->with('details.product')->latest()->paginate(8);
        
        return view('transaksi.index', compact('transaksis', 'pendapatanHariIni', 'jumlahTransaksiHariIni'));
    }
    public function create(): View
    {
        $productModel = new Product();
        $categoryModel = new Category_product();

        $products = $productModel->orderBy('title')->get();
        $categories = $categoryModel->all();
        
        return view('transaksi.create', compact('products', 'categories'));
    }


    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_kasir'        => 'required|string|max:50',
            'metode_pembayaran' => 'required|in:Cash,QRIS,Card',
            'products'          => 'required|array|min:1',
            'products.*.id'     => 'required|integer|exists:products,id',
            'products.*.jumlah' => 'required|integer|min:1',
        ]);

        $transaksiModel = new TransaksiPenjualan();
        $transaksiModel->createTransaction($request);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dibuat!');
    }

    public function show(string $id): View
    {
        $transaksiModel = new TransaksiPenjualan();
        $transaksi = $transaksiModel->with('details.product')->findOrFail($id);

        return view('transaksi.show', compact('transaksi'));
    }

    public function edit(string $id): View
    {
        $transaksiModel = new TransaksiPenjualan();
        $productModel = new Product();
        $categoryModel = new Category_product();
        
        $transaksi = $transaksiModel->with('details.product')->findOrFail($id);
        $products = $productModel->orderBy('title')->get();
        $categories = $categoryModel->all();

        return view('transaksi.edit', compact('transaksi', 'products', 'categories'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'nama_kasir'        => 'required|string|max:50',
            'metode_pembayaran' => 'required|in:Cash,QRIS,Card',
            'products'          => 'nullable|array',
            'products.*.id'     => 'required_with:products|integer|exists:products,id',
            'products.*.jumlah' => 'required_with:products|integer|min:1',
        ]);

        $transaksiModel = new TransaksiPenjualan();
        $transaksiModel->updateTransaction($request, $id);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diperbarui!');
    }
    
    public function destroy(string $id): RedirectResponse
    {
        $transaksiModel = new TransaksiPenjualan();
        $transaksi = $transaksiModel->findOrFail($id);
        $transaksi->delete();
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus!');
    }
}