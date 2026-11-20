
@extends('layouts.master')

@section('content')
    <h4>Selamat datang!!</h4>
    <h4>
        Perkenalkan saya {{ $nama }}, dari kelas {{ $kelas }}
        dengan nim 
        <br>
        {{ $nim }}
    </h4>
@endsection
