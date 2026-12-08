<?php

namespace App\Http\Controllers;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // INNER JOIN
    public function inner()
    {
        $data = DB::table('peminjamen')
            ->join('anggotas', 'peminjamen.anggota_id', '=', 'anggotas.id')
            ->join('buku', 'peminjamen.buku_id', '=', 'buku.id')
            ->select(
                'anggotas.nama',
                'buku.judul',
                'peminjamen.tanggal_pinjam'
            )
            ->get();

        return view('join.inner', compact('data'));
    }

    // LEFT JOIN
    public function left()
    {
        $data = DB::table('anggotas')
            ->leftJoin('peminjamen', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->leftJoin('buku', 'peminjamen.buku_id', '=', 'buku.id')
            ->select(
                'anggotas.nama',
                'buku.judul',
                'peminjamen.tanggal_pinjam'
            )
            ->get();

        return view('join.left', compact('data'));
    }

    // ELOQUENT RELATIONSHIP
    public function relasi()
    {
        $data = Peminjaman::with(['anggota', 'buku'])->get();

        return view('join.relasi', compact('data'));
    }

    // HAS
    public function aktif()
    {
        $data = Anggota::has('peminjaman')->get();

        return view('join.aktif', compact('data'));
    }

    // WITH COUNT
    public function jumlah()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return view('join.jumlah', compact('data'));
    }
}
