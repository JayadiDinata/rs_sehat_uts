<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Loket;
use Illuminate\Http\Request;

class AntrianController extends Controller
{
    // Ambil nomor antrian baru
    public function ambilAntrian(Loket $loket)
    {
        $last = Antrian::where('loket_id', $loket->id)->latest()->first();
        $lastNum = $last ? intval(substr($last->nomor_antrian, 1)) + 1 : 1;

        // Gunakan huruf awal dari nama loket (misal: Pendaftaran Umum -> "P")
        $kode = strtoupper(substr($loket->nama_loket, 0, 1));
        $nomor = sprintf("%s%03d", $kode, $lastNum);

        $antrian = Antrian::create([
            'loket_id' => $loket->id,
            'nomor_antrian' => $nomor,
        ]);

        return response()->json($antrian, 201);
    }

    // Update status antrian
    public function updateStatus(Request $request, Antrian $antrian)
    {
        $request->validate(['status' => 'required|in:menunggu,dipanggil,selesai']);
        $antrian->status = $request->status;

        if ($request->status === 'dipanggil') {
            $antrian->waktu_panggil = now();
        }

        $antrian->save();
        return $antrian;
    }

    // Antrian yang sedang dipanggil
    public function getDipanggil(Request $request)
    {
        $loketId = $request->query('loket_id');
        $query = Antrian::with('loket')->where('status', 'dipanggil');

        if ($loketId) {
            $query->where('loket_id', $loketId);
        }

        return $query->get();
    }
}
