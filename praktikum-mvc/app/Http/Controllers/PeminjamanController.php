<?php
namespace App\Http\Controllers;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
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

    public function relasi()
    {
        $data = Peminjaman::with(['anggota', 'buku'])->get();

        return view('join.relasi', compact('data'));
    }

    public function aktif()
    {
        $data = Anggota::has('peminjaman')->get();

        return view('join.aktif', compact('data'));
    }

    public function jumlah()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return view('join.jumlah', compact('data'));
    }

    public function innerJson()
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

        return response()->json($data);
    }

    public function leftJson()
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

        return response()->json($data);
    }

    public function rightJson()
    {
        $data = DB::table('anggotas')
            ->join('peminjamen', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->rightJoin('buku', 'peminjamen.buku_id', '=', 'buku.id')
            ->select(
                'anggotas.nama',
                'buku.judul',
                'peminjamen.tanggal_pinjam'
            )
            ->get();

        return response()->json($data);
    }

    public function aktifJson()
    {
        $data = Anggota::has('peminjaman')->get();

        return response()->json($data);
    }

    public function jumlahJson()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return response()->json($data);
    }
}
