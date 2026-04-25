<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    // Home route dengan redirect berdasarkan role
    public function home()
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('produk.index');
        }
        return redirect()->route('katalog.index');
    }

    public function index(Request $request)
    {
        // Proteksi - hanya admin yang bisa akses
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('katalog.index')->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }

        $search   = $request->get('search', '');
        $sort     = $request->get('sort', 'created_at');
        $order    = $request->get('order', 'desc');
        $perPage  = $request->get('per_page', 10);

        // Validasi per_page
        $validPerPage = [5, 10, 25, 50, 100];
        if (!in_array($perPage, $validPerPage)) {
            $perPage = 10;
        }

        $query = Produk::when($search, function ($query, $search) {
                        return $query->where('nama_produk', 'like', "%{$search}%")
                                     ->orWhere('id_produk', 'like', "%{$search}%");
                    })
                    ->orderBy($sort, $order);

        // Statistik untuk dashboard card
        $stats = [
            'total_produk'    => Produk::count(),
            'total_stok'      => Produk::sum('stok'),
            'nilai_inventaris' => Produk::selectRaw('SUM(harga * stok) as total')->value('total'),
            'stok_menipis'    => Produk::where('stok', '<=', 5)->count(),
        ];

        // Jika request AJAX, kembalikan JSON dengan pagination
        if ($request->ajax()) {
            $produks = $query->paginate($perPage);
            return response()->json([
                'success' => true,
                'data' => $produks->items(),
                'pagination' => [
                    'current_page' => $produks->currentPage(),
                    'from' => $produks->firstItem(),
                    'to' => $produks->lastItem(),
                    'last_page' => $produks->lastPage(),
                    'total' => $produks->total(),
                ],
                'stats' => $stats
            ]);
        }

        $produks = $query->paginate($perPage);
        return view('produk.index', compact('produks', 'stats', 'search'));
    }

    public function store(Request $request)
    {
        // Proteksi - hanya admin yang bisa add produk
        if (auth()->user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki izin untuk menambah produk'], 403);
        }

        $validated = $request->validate([
            'nama_produk'      => 'required|string|max:200',
            'deskripsi_produk' => 'nullable|string',
            'harga'            => 'required|numeric|min:0',
            'stok'             => 'required|integer|min:0',
        ]);

        $produk = Produk::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan',
            'data'    => $produk,
        ]);
    }

    public function show($id)
    {
        $produk = Produk::findOrFail($id);
        return response()->json(['success' => true, 'data' => $produk]);
    }

    // Update produk
    public function update(Request $request, $id)
    {
        // Proteksi - hanya admin yang bisa update produk
        if (auth()->user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki izin untuk mengubah produk'], 403);
        }

        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'nama_produk'      => 'required|string|max:200',
            'deskripsi_produk' => 'nullable|string',
            'harga'            => 'required|numeric|min:0',
            'stok'             => 'required|integer|min:0',
        ]);

        $produk->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui',
            'data'    => $produk,
        ]);
    }

    public function destroy($id)
    {
        // Proteksi - hanya admin yang bisa delete produk
        if (auth()->user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki izin untuk menghapus produk'], 403);
        }

        $produk = Produk::findOrFail($id);
        $produk->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus',
        ]);
    }

    // Katalog untuk user biasa (read-only)
    public function katalog(Request $request)
    {
        // Proteksi - hanya user biasa yang bisa akses katalog
        if (auth()->user()->role !== 'user') {
            return redirect()->route('produk.index')->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }

        $search   = $request->get('search', '');
        $sort     = $request->get('sort', 'created_at');
        $order    = $request->get('order', 'desc');
        $perPage  = $request->get('per_page', 5);

        // Validasi per_page
        $validPerPage = [5, 10, 25, 50, 100];
        if (!in_array($perPage, $validPerPage)) {
            $perPage = 5;
        }

        $query = Produk::when($search, function ($query, $search) {
                        return $query->where('nama_produk', 'like', "%{$search}%")
                                     ->orWhere('id_produk', 'like', "%{$search}%");
                    })
                    ->orderBy($sort, $order);

        // Statistik untuk dashboard card
        $stats = [
            'total_produk'     => Produk::count(),
            'total_stok'       => Produk::sum('stok'),
            'produk_tersedia'  => Produk::where('stok', '>', 0)->count(),
        ];

        // Jika request AJAX, kembalikan JSON dengan pagination
        if ($request->ajax()) {
            $produks = $query->paginate($perPage);
            return response()->json([
                'success' => true,
                'data' => $produks->items(),
                'pagination' => [
                    'current_page' => $produks->currentPage(),
                    'from' => $produks->firstItem(),
                    'to' => $produks->lastItem(),
                    'last_page' => $produks->lastPage(),
                    'total' => $produks->total(),
                ],
                'stats' => $stats
            ]);
        }

        // View katalog
        return view('katalog.index', compact('stats'));
    }

    // Detail produk untuk user biasa
    public function showKatalog($id)
    {
        // Proteksi - hanya user biasa yang bisa akses katalog
        if (auth()->user()->role !== 'user') {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses'], 403);
        }

        $produk = Produk::findOrFail($id);
        return response()->json(['success' => true, 'data' => $produk]);
    }
}
