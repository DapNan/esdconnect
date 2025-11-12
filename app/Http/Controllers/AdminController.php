<?php

namespace App\Http\Controllers;

use App\Models\EsdClass;
use App\Models\Materi;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
        public function index()
    {
              // Jumlah user dengan role 'author'
        $authorCount = User::where('role', 'author')->count();

        // Jumlah semua materi
        $materiCount = Materi::count();

        // Jumlah ESD yang draft & published
        $esdDraftCount = EsdClass::where('status', 'draft')->count();
        $esdPublishedCount = EsdClass::where('status', 'published')->count();

        return view('admin.dashboard', compact(
            'authorCount',
            'materiCount',
            'esdDraftCount',
            'esdPublishedCount'
        ));
    }

    public function user(Request $request)
    {
        // ambil parameter
        $search  = $request->input('search');
        $kategori  = $request->input('kategori');
        $perPage = $request->input('per_page', 5);

        // gunakan nama variabel yang jelas: $usersQuery (bukan $query)
        $usersQuery = User::where('role', 'author');

        // pencarian nama / email / kategori
        if ($search) {
            $usersQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        // filter status
        if ($kategori) {
            $usersQuery->where('kategori', $kategori);
        }

        // ordering optional
        $usersQuery->orderBy('created_at', 'desc');

        // paginate + pertahankan query string pada link pagination
        $users = $usersQuery->paginate($perPage)->appends($request->query());
        return view('admin.user', compact('users'));
    }

    public function show($id)
    {
        $user = User::where('role', 'author')->findOrFail($id);
        return view('admin.show', compact('user'));
    }
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Hapus foto jika ada
        if ($user->profile_photo && file_exists(storage_path('app/public/' . $user->profile_photo))) {
            unlink(storage_path('app/public/' . $user->profile_photo));
        }

        $user->delete();

        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }
}
