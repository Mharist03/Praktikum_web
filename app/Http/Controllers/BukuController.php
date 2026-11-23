<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->query('cari');

        $buku = Buku::getAll();

        if ($cari) {
            $buku = array_filter($buku, function ($item) use ($cari) {
                return stripos($item['judul'], $cari) !== false;
            });
        }

        return view('buku.index', compact('buku', 'cari'));
    }

    public function show($kode)
    {
        $buku = Buku::findByKode($kode);

        if (!$buku) {
            abort(404);
        }

        return view('buku.show', compact('buku'));
    }
}
