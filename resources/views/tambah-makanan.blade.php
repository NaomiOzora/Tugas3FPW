@extends('app')

@section('content')
    <h1>Welcome To Tambah Menu Makanan</h1>
    <form action="/simpan-makanan" method="post"> 
        @csrf
        <div>
            <label for="">Nama Makanan</label>
            <input type="text" name="namamakanan">
        </div>
        <div>
            <label for="">Nama Chef</label>
            <input type="text" name="chef">
        </div>
        <div>
            <label for="">Asal Daerah</label>
            <input type="text" name="daerah">
        </div>
        <div>
            <label for="">Bahan Masakan</label>
            <input type="text" name="bahan">
        </div>
        <div>
            <button type="Submit">Simpan</button>
        </div>
    </form>
@endsection