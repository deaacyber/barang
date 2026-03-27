<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::orderBy('nama_kategori')->paginate(10);
        return view('kategori.index', compact('kategori'));
    }
    
    public function create()
    {
        return view('kategori.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:50|unique:kategori,nama_kategori',
            'deskripsi' => 'nullable|string',
        ]);
        
        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);
        
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
    }
    
    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('kategori.update', compact('kategori'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:50|unique:kategori,nama_kategori,' . $id,
            'deskripsi' => 'nullable|string',
        ]);
        
        $kategori = Kategori::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);
        
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui!');
    }
    
    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        
        // Cek apakah kategori digunakan oleh produk
        if ($kategori->produk()->exists()) {
            return back()->withErrors(['error' => 'Kategori tidak dapat dihapus karena masih digunakan oleh beberapa produk!']);
        }
        
        $kategori->delete();
        
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus!');
    }
}