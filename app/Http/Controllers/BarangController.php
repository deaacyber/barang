<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Restock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $kategori = $request->get('kategori', '');
        $status = $request->get('status', '');
        
        $query = Produk::with('kategori');
        
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }
        
        if (!empty($kategori)) {
            $query->where('kategori_id', $kategori);
        }
        
        if (!empty($status)) {
            if ($status === 'habis') {
                $query->where('stok', 0);
            } elseif ($status === 'menipis') {
                $query->where('stok', '>', 0)
                      ->where('stok', '<=', DB::raw('stok_minimum'));
            } elseif ($status === 'aman') {
                $query->where('stok', '>', DB::raw('stok_minimum'));
            }
        }
        
        $barang = $query->orderBy('nama_barang')->paginate(10);
        $kategoriList = Kategori::orderBy('nama_kategori')->get();
        
        return view('barang.index', compact('barang', 'kategoriList', 'search', 'kategori', 'status'));
    }
    
    public function create()
    {
        $kategoriList = Kategori::orderBy('nama_kategori')->get();
        return view('barang.create', compact('kategoriList'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:100',
            'kategori_id' => 'nullable|exists:kategori,id',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:1',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi' => 'nullable|string',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Generate kode barang otomatis
            $kodeBarang = 'BRG-' . strtoupper(Str::random(6));
            
            $data = [
                'kode_barang' => $kodeBarang,
                'nama_barang' => $request->nama_barang,
                'kategori_id' => $request->kategori_id,
                'harga_beli' => $request->harga_beli,
                'harga_jual' => $request->harga_jual,
                'stok' => $request->stok,
                'stok_minimum' => $request->stok_minimum,
                'deskripsi' => $request->deskripsi,
            ];
            
            // Upload gambar jika ada
            if ($request->hasFile('gambar')) {
                $file = $request->file('gambar');
                $namaFile = time() . '_' . $kodeBarang . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('assets/produk'), $namaFile);
                $data['gambar'] = $namaFile;
            }
            
            $produk = Produk::create($data);
            
            DB::commit();
            
            return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Gagal menyimpan barang: ' . $e->getMessage()]);
        }
    }
    
    public function edit($id)
    {
        $barang = Produk::findOrFail($id);
        $kategoriList = Kategori::orderBy('nama_kategori')->get();
        
        return view('barang.update', compact('barang', 'kategoriList'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:100',
            'kategori_id' => 'nullable|exists:kategori,id',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok_minimum' => 'required|integer|min:1',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi' => 'nullable|string',
        ]);
        
        $produk = Produk::findOrFail($id);
        
        DB::beginTransaction();
        
        try {
            $data = [
                'nama_barang' => $request->nama_barang,
                'kategori_id' => $request->kategori_id,
                'harga_beli' => $request->harga_beli,
                'harga_jual' => $request->harga_jual,
                'stok_minimum' => $request->stok_minimum,
                'deskripsi' => $request->deskripsi,
            ];
            
            // Upload gambar baru jika ada
            if ($request->hasFile('gambar')) {
                // Hapus gambar lama jika ada
                if ($produk->gambar && file_exists(public_path('assets/produk/' . $produk->gambar))) {
                    unlink(public_path('assets/produk/' . $produk->gambar));
                }
                
                $file = $request->file('gambar');
                $namaFile = time() . '_' . $produk->kode_barang . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('assets/produk'), $namaFile);
                $data['gambar'] = $namaFile;
            }
            
            $produk->update($data);
            
            DB::commit();
            
            return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Gagal memperbarui barang: ' . $e->getMessage()]);
        }
    }
    
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        
        DB::beginTransaction();
        
        try {
            // Hapus gambar jika ada
            if ($produk->gambar && file_exists(public_path('assets/produk/' . $produk->gambar))) {
                unlink(public_path('assets/produk/' . $produk->gambar));
            }
            
            $produk->delete();
            
            DB::commit();
            
            return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menghapus barang: ' . $e->getMessage()]);
        }
    }
    
    public function restock($id)
    {
        $barang = Produk::findOrFail($id);
        
        return view('barang.restock', compact('barang'));
    }
    
    public function prosesRestock(Request $request, $id)
    {
        // 1. Validasi Input dari Form
        $request->validate([
            'tanggal'    => 'required|date',
            'jumlah'     => 'required|numeric|min:1',
            'harga_beli' => 'required|numeric|min:0',
            'catatan'    => 'nullable|string|max:255',
        ]);

        // Gunakan DB Transaction agar data aman
        DB::beginTransaction();

        try {
            // 2. Ambil Data Barang berdasarkan ID
            $barang = Produk::findOrFail($id);

            // Simpan stok lama untuk catatan (opsional)
            $stokLama = $barang->stok;

            // 3. Update Data Barang
            $barang->stok += $request->jumlah; // Tambah stok
            $barang->harga_beli = $request->harga_beli; // Update harga beli terbaru
            $barang->updated_at = now(); // Update waktu perubahan
            $barang->save();

            // 4. (Opsional) Simpan ke Tabel Riwayat/Laporan jika ada
            /*
            RiwayatStok::create([
                'produk_id'   => $barang->id,
                'jenis'       => 'masuk', // restock
                'jumlah'      => $request->jumlah,
                'stok_akhir'  => $barang->stok,
                'keterangan'  => $request->catatan ?? 'Restock Barang',
                'tanggal'     => $request->tanggal,
                'user_id'     => auth()->id(),
            ]);
            */

            DB::commit();

            // 5. Redirect Kembali dengan Pesan Sukses
            return redirect()->route('barang.index')->with('success', 'Berhasil restock ' . $barang->nama_barang . ' sebanyak ' . $request->jumlah . ' unit.');

        } catch (\Exception $e) {
            DB::rollBack();
            // Redirect kembali jika error
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    public function laporan()
    {
        // Barang dengan stok menipis
        $stokMenipis = Produk::where('stok', '>', 0)
            ->where('stok', '<=', DB::raw('stok_minimum'))
            ->with('kategori')
            ->get();
        
        // Barang habis
        $stokHabis = Produk::where('stok', 0)
            ->with('kategori')
            ->get();
        
        // Total nilai stok
        $totalNilaiStok = Produk::sum(DB::raw('stok * harga_beli'));
        
        return view('laporan.index', compact('stokMenipis', 'stokHabis', 'totalNilaiStok'));
    }


}