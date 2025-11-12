<?php

namespace App\Http\Controllers;

use App\Models\EsdClass;
use App\Models\Materi;
use Illuminate\Http\Request;

class HomeController extends Controller
{
        public function welcome()
    {
        $latestEsd = EsdClass::where('status', 'published')->latest()->take(8)->get();
        $latestMateri = Materi::where('status', 'published')->latest()->take(8)->get();

        return view('welcome', compact('latestEsd', 'latestMateri'));
    }
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->except(['welcome', 'publicIndex', 'publicShow']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }
}
