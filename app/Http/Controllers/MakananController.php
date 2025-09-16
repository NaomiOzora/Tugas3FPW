<?php

namespace App\Http\Controllers;

use App\Models\Makanan;
use Illuminate\Http\Request;

class MakananController extends Controller
{
    public function index(){
        $data = Makanan ::all();
        return view ('makanan', compact('data'));
    }
    public function create(){
        return view('tambah-makanan');
    }
    
    public function store(Request $request){
        $validasi = $request->validate([
            'namamakanan' => 'required|string|max:255',
            'chef' => 'required|string|max:255',
            'daerah' => 'required|string|max:255',
            'bahan' => 'required|string|max:255',
        ]);

    Makanan::create($validasi);
    return redirect('/makanan');
    }
}