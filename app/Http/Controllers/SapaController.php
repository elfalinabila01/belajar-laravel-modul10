<?php

namespace App\Http\Controllers;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Nabila Elfalina Herawan';

        return view('pages.sapa', [
            'nama' => $nama,
        ]);
    }
}
