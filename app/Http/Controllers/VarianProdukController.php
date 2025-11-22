<?php

namespace App\Http\Controllers;

use App\Http\Requests\storeVarianProdukRequest;
use App\Models\VarianProduk;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\HttpCache\Store;
use App\Http\Requests\updateVarianProdukRequest;
use App\Models\KartuStok;
use Auth;
use Illuminate\Http\Request;

class VarianProdukController extends Controller
{
    /**
 * @param \Illuminate\Http\Request $request
 */
    public function store(storeVarianProdukRequest $request)
    {
        $fileName = time().'.'.$request->file('gambar_varian')->getClientOriginalExtension();
        Storage::disk('public')->putFileAs('varian_produk', $request->file('gambar_varian'), $fileName);
        VarianProduk::create([
            'produk_id' => $request->produk_id,
            'nomor_sku' => VarianProduk::generateNomorSku(),
            'nama_varian' => $request->nama_varian,
            'harga_varian' => $request->harga_varian,
            'stok_varian' => $request->stok_varian,
            'gambar_varian' => $fileName,
        ]);

        return response()->json([
            'message' => 'Varian Produk berhasil ditambahkan',
        ]);
    }

    /**
 * @param \Illuminate\Http\Request $request
 */

    public function update(updateVarianProdukRequest $request, $varian_produk)
    {
        $isAdjusment = false;
        $varian = VarianProduk::findOrFail($varian_produk);

        if($request->stok_varian != $varian->stok_varian) {
            $isAdjusment = true;
        }

        $fileName = $varian->gambar_varian;

        if ($request->file('gambar_varian')) {
            Storage::disk('public')->delete('varian_produk/'.$varian->gambar_varian);
            $fileName = time().'.'.$request->file('gambar_varian')->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('varian_produk', $request->file('gambar_varian'), $fileName);
        }

        $varian->update([
            'nama_varian' => $request->nama_varian,
            'harga_varian' => $request->harga_varian,
            'stok_varian' => $request->stok_varian,
            'gambar_varian' => $fileName,
        ]);

        if($isAdjusment) {
            KartuStok::create([
                'jenis_transaksi'   => 'adjustment',
                'nomor_sku'         => $varian->nomor_sku,
                'stok_akhir'        => $varian->stok_varian,
                'petugas'           => Auth()->user()->name
            ]);
        }

        return response()->json([
            'message' => 'Varian Produk berhasil diubah',
        ]);
    }

    public function destroy($varian_produk)
    {
        $varian = VarianProduk::findOrFail($varian_produk);
        Storage::disk('public')->delete('varian_produk/'.$varian->gambar_varian);
        $varian->delete();
        toast()->success('Varian Produk berhasil dihapus');
        return redirect()->route('master-data.produk.show', $varian->produk_id);
    }

    public function getAllVarianJson()
    {
        $search = request()->query('search');
        $varians = VarianProduk::with('produk')
            ->where(function ($query) use ($search) {
                $query->where('nama_varian', 'like', '%' . $search . '%')
                ->orWhere('nomor_sku', 'like', '%' . $search . '%')
                ->orWhereHas('produk', function ($query) use ($search) {
                    $query->where('nama_produk', 'like', '%' . $search . '%');
                });
            })->get()->map(function ($q) {
            return [
                'id'        => $q->id,
                'text'      => $q->produk->nama_produk . ' - ' . $q->nama_varian,
                'harga'     => $q->harga_varian,
                'stok'      => $q->stok_varian,
                'nomor_sku' => $q->nomor_sku
            ];
        });
        return response()->json($varians);
    }

}
