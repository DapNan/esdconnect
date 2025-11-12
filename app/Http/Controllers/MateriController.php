<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MateriController extends Controller
{
    // 🌍 Menampilkan semua Materi yang dipublish

public function publicIndex()
{
    $allMateri = Materi::where('status', 'published')
        ->latest()
        ->paginate(9);

    // arahkan ke folder views/public/materi
    return view('public.materi.index', compact('allMateri'));
}

public function publicShow($slug)
{
    $materi = Materi::where('slug', $slug)
        ->where('status', 'published')
        ->with('user')
        ->firstOrFail();

    return view('public.materi.show', compact('materi'));
}


    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil parameter filter dari request
        $status = $request->get('status');
        $search = $request->get('search');
        $perPage = $request->get('per_page', 8); // default 8 materi per halaman

        // Admin bisa lihat semua, author hanya yang published
        if (Auth::user()->role === 'admin') {
            $query = Materi::query();
        } else {
            $query = Materi::where('status', 'published');
        }

        // Filter status (jika dipilih)
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        // Filter pencarian (berdasarkan judul)
        if ($search) {
            $query->where('title', 'like', "%{$search}%");
        }

        // Ambil data dengan pagination
        $materis = $query->latest()->paginate($perPage)->withQueryString();

        //lanjutkan menulis
        if (Auth::user()->role === 'admin') {
            $draftMateris = Materi::where('status', 'draft')->latest()->get();
        } else {
            $draftMateris = Materi::where('status', 'draft')
                ->where('user_id', Auth::id())
                ->latest()
                ->get();
        }
        // Tampilkan ke view
        return view(
            Auth::user()->role === 'admin' ? 'admin.materi.index' : 'author.materi.index',
            compact('materis', 'status', 'search', 'perPage', 'draftMateris')
        );
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //  // Hanya admin yang bisa membuat materi
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat membuat materi');
        }

        return view('admin.materi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    
public function store(Request $request)
{
    if (Auth::user()->role !== 'admin') {
        abort(403);
    }

    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'content' => 'nullable|string',
        'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status' => 'required|in:draft,published',
    ]);

    $data = $request->only('title', 'description', 'content', 'status');
    $data['user_id'] = Auth::id();

    // 🔹 Generate slug unik dari title
    $slug = Str::slug($request->title);
    $count = Materi::where('slug', 'like', "{$slug}%")->count();
    $data['slug'] = $count ? "{$slug}-" . ($count + 1) : $slug;

    // 🔹 Upload thumbnail jika ada
    if ($request->hasFile('thumbnail')) {
        $data['thumbnail'] = $request->file('thumbnail')->store('materi_thumbnails', 'public');
    }

    Materi::create($data);

    return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil ditambahkan!');
}

    /**
     * Display the specified resource.
     */
    public function show(Materi $materi)
    {
        // Author & admin bisa melihat semua (draft hanya admin)
        if ($materi->status === 'draft' && Auth::user()->role !== 'admin') {
            abort(403);
        }
        return view(
            Auth::user()->role === 'admin' ? 'admin.materi.show' : 'author.materi.show',
            compact('materi')
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Materi $materi)
    {
        // //

        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('admin.materi.edit', compact('materi'));

        // return view('admin.materi.edit');
    }

    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, Materi $materi)
{
    if (Auth::user()->role !== 'admin' && $materi->user_id !== Auth::id()) {
        abort(403);
    }

    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'content' => 'nullable|string',
        'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status' => 'required|in:draft,published',
    ]);

    $data = $request->only('title', 'description', 'content', 'status');

    // 🔹 Update slug hanya jika title berubah
    if ($materi->title !== $request->title) {
        $slug = Str::slug($request->title);
        $count = Materi::where('slug', 'like', "{$slug}%")->where('id', '!=', $materi->id)->count();
        $data['slug'] = $count ? "{$slug}-" . ($count + 1) : $slug;
    }

    // 🔹 Jika thumbnail baru diupload, hapus yang lama
    if ($request->hasFile('thumbnail')) {
        if ($materi->thumbnail) {
            Storage::disk('public')->delete($materi->thumbnail);
        }
        $data['thumbnail'] = $request->file('thumbnail')->store('materi_thumbnails', 'public');
    }

    $materi->update($data);

    return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil diperbarui!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Materi $materi)
    {
        if (Auth::user()->role !== 'admin' && $materi->user_id !== Auth::id()) {
            abort(403);
        }

        if ($materi->thumbnail) {
            Storage::disk('public')->delete($materi->thumbnail);
        }

        $materi->delete();

        return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil dihapus!');
    }
}
