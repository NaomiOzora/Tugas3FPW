@extends('app')

@section('content')
    <h1>Welcome To Menu Makan</h1>
    <div>
        <a href="/tambah-makanan"><button>Tambah Makanan</button></a>
    </div>
    <table border="1">
        <thead>
            <tr>
                <th>Nama Makanan</th>
                <th>Nama Chef</th>
                <th>Asal Daerah</th>
                <th>Bahan Masakan</th>
            </tr>
        </thead>
        <tbody>
           @foreach ($data as $makanan )
            <tr>
                <td>{{ $makanan->namamakanan }}</td>
                <td>{{ $makanan->chef }}</td>
                <td>{{ $makanan->daerah }}</td>
                <td>{{ $makanan->bahan }}</td>
            </tr>
           @endforeach
        </tbody>
    </table>
@endsection