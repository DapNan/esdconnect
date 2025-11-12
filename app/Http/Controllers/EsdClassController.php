<?php

namespace App\Http\Controllers;

use App\Models\EsdClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EsdClassController extends Controller
{
 public function publicIndex()
{
    $allEsd = EsdClass::where('status', 'published')
        ->latest()
        ->paginate(9);

    // arahkan ke folder views/public/esd
    return view('public.esd.index', compact('allEsd'));
}

public function publicShow($slug)
{
    $esd = EsdClass::where('slug', $slug)
        ->where('status', 'published')
        ->with('user') // biar data author bisa langsung dipakai
        ->firstOrFail();

    return view('public.esd.show', compact('esd'));
}

    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
{
    // Jika user adalah admin
    if (Auth::user()->role === 'admin') {
        $query = EsdClass::with('user')->latest();

        // Pencarian judul atau nama penulis
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }

        // Pagination 8 data per halaman
        $esds = $query->paginate(8);

        return view('admin.esd.index', compact('esds'));
    }

    // Jika user adalah author
    else {
        $query = EsdClass::with('user')->latest();

        // Author hanya melihat yang published, kecuali miliknya sendiri (draft pun boleh)
        $query->where(function($q) {
            $q->where('status', 'published')
              ->orWhere('user_id', Auth::id());
        });

        // Pencarian judul atau nama penulis
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', function($sub) use ($search) {
                      $sub->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Pagination 8 data per halaman
        $esds = $query->paginate(8);

        return view('author.esd.index', compact('esds'));
    }
}


    public function myEsd()
    {
        $user = Auth::user();

        // Ambil semua ESD milik user yang sedang login (draft & publish)
        $esds = EsdClass::where('user_id', $user->id)
            ->latest()
            ->get();

        return view('author.esd.my-esd', compact('esds'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Auth::user()->role !== 'author') {
            abort(403, 'Hanya penulis yang dapat membuat materi');
        }

        return view('author.esd.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        // Jika hanya author yang boleh tambah
        if (Auth::user()->role !== 'author') {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto_kegiatan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'link_modul' => 'nullable|url',
            'media_pembelajaran' => 'nullable|url',
            'status' => 'nullable|string|in:draft,published'
        ]);

        $data = $request->only('title', 'description', 'content');
        $data['user_id'] = Auth::id();
        $data['status'] = $request->input('status', 'draft');
        $data['link_modul'] = $request->link_modul;
        $data['media_pembelajaran'] = $request->media_pembelajaran;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('materi_thumbnails', 'public');
        }
        if ($request->hasFile('foto_kegiatan')) {
            $data['foto_kegiatan'] = $request->file('foto_kegiatan')->store('foto_kegiatan_esd', 'public');
        }

        EsdClass::create($data);

        return redirect()->route('author.esd.index')->with('success', 'ESD Dalam Kelas berhasil ditambahkan!');
    }


    /**
     * Display the specified resource.
     */
   public function show($id)
{
    $esd = EsdClass::with(['comments.user', 'comments.replies.user'])->findOrFail($id);
    $user = Auth::user();

    // Admin hanya bisa lihat ESD yang sudah published
    if ($user->role === 'admin' && $esd->status !== 'published') {
        abort(403, 'Admin hanya dapat melihat ESD yang sudah dipublish.');
    }

    if ($user->role === 'admin') {
        return view('admin.esd.show', compact('esd'));
    }

    // Jika author
    if ($user->role === 'author') {
        if ($esd->status === 'draft' && $esd->user_id !== $user->id) {
            abort(403, 'Kamu tidak memiliki izin untuk melihat ESD ini.');
        }

        return view('author.esd.show', compact('esd'));
    }

    abort(403, 'Akses tidak diizinkan.');
}



    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $esd = EsdClass::findOrFail($id);

        // Hanya author pemilik atau admin yang bisa akses edit
        if (Auth::id() !== $esd->user_id) {
            abort(403, 'Kamu tidak memiliki izin untuk mengedit ESD ini.');
        }

        return view('author.esd.edit', compact('esd'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $esd = EsdClass::findOrFail($id);

        // Hanya author pemilik yang bisa update
        if (Auth::id() !== $esd->user_id) {
            abort(403, 'Kamu tidak memiliki izin untuk memperbarui ESD ini.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto_kegiatan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'link_modul' => 'nullable|url',
            'media_pembelajaran' => 'nullable|url',
            'status' => 'required|in:draft,published',
        ]);

        $esd->title = $request->title;
        $esd->description = $request->description;
        $esd->content = $request->content;
        $esd->link_modul = $request->link_modul;
        $esd->media_pembelajaran = $request->media_pembelajaran;
        $esd->status = $request->status;


        // Thumbnail baru
        if ($request->hasFile('thumbnail')) {
            // Hapus file lama kalau ada
            if ($esd->thumbnail && Storage::disk('public')->exists($esd->thumbnail)) {
                Storage::disk('public')->delete($esd->thumbnail);
            }

            $path = $request->file('thumbnail')->store('materi_thumbnails', 'public');
            $esd->thumbnail = $path;
        }

        // Foto kegiatan baru
        if ($request->hasFile('foto_kegiatan')) {
            // Hapus file lama kalau ada
            if ($esd->foto_kegiatan && Storage::disk('public')->exists($esd->foto_kegiatan)) {
                Storage::disk('public')->delete($esd->foto_kegiatan);
            }

            $pathFoto = $request->file('foto_kegiatan')->store('foto_kegiatan_esd', 'public');
            $esd->foto_kegiatan = $pathFoto;
        }

        $esd->save();

        return redirect()->route('author.esd.index')->with('success', 'ESD berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $esd = EsdClass::findOrFail($id);

        // 🔐 Cek role dan kepemilikan
        if (Auth::user()->role === 'author' && $esd->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus ESD ini.');
        }

        // 🧼 Hapus file thumbnail jika ada
        if ($esd->thumbnail && Storage::disk('public')->exists($esd->thumbnail)) {
            Storage::disk('public')->delete($esd->thumbnail);
        }

        // 🧼 Hapus file foto_kegiatan jika ada
        if ($esd->foto_kegiatan && Storage::disk('public')->exists($esd->foto_kegiatan)) {
            Storage::disk('public')->delete($esd->foto_kegiatan);
        }

        // 🗑️ Hapus data dari database
        $esd->delete();

        // 🔄 Redirect sesuai role
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.esd.index')->with('success', 'ESD berhasil dihapus!');
        } else {
            return redirect()->route('author.esd.index')->with('success', 'ESD berhasil dihapus!');
        }
    }
}
