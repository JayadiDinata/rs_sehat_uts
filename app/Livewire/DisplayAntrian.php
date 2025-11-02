<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Antrian;

class DisplayAntrian extends Component
{
    public $antrianDipanggil;
    public $antrianSelesai;

    public function mount()
    {
        $this->updateAntrian();
    }

    public function updateAntrian()
    {
        // Ambil data sedang dipanggil
        $this->antrianDipanggil = Antrian::with('loket')
            ->where('status', 'dipanggil')
            ->orderBy('updated_at', 'asc')
            ->take(5)
            ->get();

        // Ambil data yang sudah selesai
        $this->antrianSelesai = Antrian::with('loket')
            ->where('status', 'selesai')
            ->latest('updated_at')
            ->take(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.display-antrian');
    }
}
