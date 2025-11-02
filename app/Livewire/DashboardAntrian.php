<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Antrian;
use App\Models\Loket;

class DashboardAntrian extends Component
{
    public $loketDipilih = null;
    public $nomorAntrian = null;
    public $loketNama = null;

    // Ambil semua loket
    public function ambilLoket($id)
    {
        $loket = Loket::find($id);
        if (!$loket) return;

        $this->loketDipilih = $id;
        $this->loketNama = $loket->nama_loket;

        // Ambil antrian terakhir dari loket ini
        $last = Antrian::where('loket_id', $id)
            ->whereDate('created_at', today())
            ->latest('nomor_antrian')
            ->first();

        $nextNumber = $last ? (intval(substr($last->nomor_antrian, 1)) + 1) : 1;
        $this->nomorAntrian = 'A' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // Simpan ke database
        Antrian::create([
            'loket_id' => $id,
            'nomor_antrian' => $this->nomorAntrian,
            'status' => 'menunggu',
        ]);
    }

    public function render()
    {
        $lokets = Loket::all();
        return view('dashboard', [
            'lokets' => $lokets,
        ]);
    }
}
