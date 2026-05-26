<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Carbon\Carbon;

class AdminPengembalianController extends Controller
{
    public function index()
    {
        if (!session('is_admin')) {
            return redirect()->route('admin.login');
        }

        $pengembalian = Pengembalian::with(['user', 'buku'])
            ->latest()
            ->get();

        return view('admin.kelola-pengembalian', compact('pengembalian'));
    }

    public function proses($id)
    {
        $p = Pengembalian::findOrFail($id);

        $tglDikembalikan = Carbon::now();
        $denda = 'Rp 0';

        if ($tglDikembalikan->gt($p->tgl_kembali)) {
            $hari = $tglDikembalikan->diffInDays($p->tgl_kembali);
            $denda = 'Rp ' . number_format($hari * 5000, 0, ',', '.');
            $status = 'terlambat';
        } else {
            $status = 'selesai';
        }

        // Update data pengembalian
        $p->update([
            'tgl_dikembalikan' => $tglDikembalikan,
            'status'           => $status,
            'denda'            => $denda,
        ]);

        // Update status peminjaman menjadi selesai
        $peminjaman = Peminjaman::where('user_id', $p->user_id)
            ->where('buku_id', $p->buku_id)
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->latest()
            ->first();

        if ($peminjaman) {
            $peminjaman->update([
                'status' => 'selesai'
            ]);
        }

        return redirect()
            ->route('admin.pengembalian')
            ->with('success', 'Buku berhasil diproses!');
    }
}