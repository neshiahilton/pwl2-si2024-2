<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiPenjualan extends Model
{

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_kasir',
        'nama_pembeli',
        'metode_pembayaran',
        'total_harga',
    ];

    /**
     * Nama tabel yang digunakan.
     */
    protected $table = 'transaksi_penjualan';

    /**
     * Relasi one-to-many ke DetailTransaksiPenjualan.
     */
    public function details(): HasMany
    {
        return $this->hasMany(DetailTransaksiPenjualan::class, 'id_transaksi_penjualan');
    }
    
    /**
     * Method untuk membuat transaksi baru secara keseluruhan.
     * Mengambil alih logika dari Controller.
     *
     * @param Request $request
     * @return self
     */
    public static function createTransaction(Request $request): self
    {
        return DB::transaction(function () use ($request) {
            // 1. Buat header transaksi
            $transaksi = new self(); // 'self' merujuk ke class TransaksiPenjualan
            $transaksi->nama_kasir = $request->nama_kasir;
            $transaksi->nama_pembeli = $request->nama_pembeli;
            $transaksi->metode_pembayaran = $request->metode_pembayaran;
            $transaksi->total_harga = 0; // Inisialisasi total harga
            $transaksi->save();

            $grandTotal = 0;
            $productModel = new Product(); 

            // 2. Loop dan buat detail transaksi
            foreach ($request->products as $productData) {
                $product = $productModel->find($productData['id']);
                $subtotal = $product->price * $productData['jumlah'];

                $transaksi->details()->create([
                    'id_product'       => $product->id,
                    'jumlah_pembelian' => $productData['jumlah'],
                    'subtotal_harga'   => $subtotal,
                ]);
                $grandTotal += $subtotal;
            }

            // 3. Update grand total di header transaksi
            $transaksi->total_harga = $grandTotal;
            $transaksi->save();

            // Kembalikan objek transaksi yang sudah lengkap
            return $transaksi;
        });
    }
    
    
    /**
     * Method untuk mengupdate transaksi yang sudah ada.
     * Mengambil alih logika dari Controller.
     *
     * @param Request $request
     * @param string $id
     * @return self
     */
    public static function updateTransaction(Request $request, string $id): self
    {
        return DB::transaction(function () use ($request, $id) {
            // 1. Temukan transaksi yang akan diupdate
            $transaksi = self::with('details')->findOrFail($id);
            
            // 2. Update header transaksi
            $transaksi->update([
                'nama_kasir'        => $request->nama_kasir,
                'nama_pembeli'      => $request->nama_pembeli,
                'metode_pembayaran' => $request->metode_pembayaran
            ]);

            // 3. Hapus semua detail lama untuk sinkronisasi
            $transaksi->details()->delete();
            $grandTotal = 0;

            // 4. Jika ada produk baru, insert kembali detailnya
            if ($request->has('products')) {
                $productModel = new Product();

                foreach ($request->products as $productData) {
                    $product = $productModel->find($productData['id']);
                    $subtotal = $product->price * $productData['jumlah'];
                    
                    $transaksi->details()->create([
                        'id_product'        => $product->id,
                        'jumlah_pembelian'  => $productData['jumlah'],
                        'subtotal_harga'    => $subtotal,
                    ]);
                    $grandTotal += $subtotal;
                }
            }
            
            // 5. Update total harga final
            $transaksi->total_harga = $grandTotal;
            $transaksi->save();

            // Kembalikan objek transaksi yang sudah diupdate
            return $transaksi;
        });
    }
}