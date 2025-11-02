<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Antrian;
use App\Models\Loket;

class PetugasLoket extends Component
{
    public $loket_id = '';
    public $lokets;
    public $antrianMenunggu;
    public $antrianDipanggil;
    public $antrianSelesai;

    public function mount()
    {
        $this->lokets = Loket::orderBy('nama_loket')->get();
        $this->updateAntrian();
    }

    public function updatedLoketId()
    {
        $this->updateAntrian();
    }

    public function updateAntrian()
    {
        // Query dasar dengan filter opsional berdasarkan loket
        $queryMenunggu = Antrian::with('loket')->where('status', 'menunggu');
        $queryDipanggil = Antrian::with('loket')->where('status', 'dipanggil');
        $querySelesai   = Antrian::with('loket')->where('status', 'selesai');

        if (!empty($this->loket_id)) {
            $queryMenunggu->where('loket_id', $this->loket_id);
            $queryDipanggil->where('loket_id', $this->loket_id);
            $querySelesai->where('loket_id', $this->loket_id);
        }

        $this->antrianMenunggu = $queryMenunggu->orderBy('created_at', 'asc')->get();
        $this->antrianDipanggil = $queryDipanggil->orderBy('updated_at', 'desc')->get();
        $this->antrianSelesai = $querySelesai->orderBy('updated_at', 'desc')->take(5)->get();
    }

    public function panggil($id)
    {
        $antrian = Antrian::find($id);
        if ($antrian) {
            $antrian->update([
                'status' => 'dipanggil',
                'waktu_panggil' => now(),
            ]);
            $this->updateAntrian();
        }
    }

    public function selesai($id)
    {
        $antrian = Antrian::find($id);
        if ($antrian) {
            $antrian->update(['status' => 'selesai']);
            $this->updateAntrian();
        }
    }

    public function render()
    {
        return view('livewire.petugas-loket');
    }
}
