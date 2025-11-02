<div class="min-h-screen bg-sky-50 flex items-center justify-center p-6">
    <div class="w-full max-w-6xl bg-white rounded-2xl shadow-xl p-8" wire:poll.3s="updateAntrian">

        {{-- Header --}}
        <div class="bg-sky-700 text-white rounded-t-xl py-3 px-6 mb-8 flex items-center justify-between">
            <h1 class="font-semibold text-lg">
                🏥 Rumah Sakit Sehat Selalu
                <span class="font-normal text-sky-100 ml-2">LAYAR PEMANGGILAN ANTRIAN</span>
            </h1>
            <span class="text-sm text-sky-100">Powered by <b>Jy</b></span>
        </div>

        {{-- Layout Utama --}}
        <div class="grid md:grid-cols-3 gap-8">

            {{-- Sedang Dipanggil --}}
            @php
                $antrianAktif = $antrianDipanggil->first();
                $antrianSelanjutnya = $antrianDipanggil->skip(1);
            @endphp

            <div class="rounded-xl border border-sky-200 bg-white p-8 shadow-sm text-center">
                <h2 class="text-gray-700 text-lg font-semibold mb-4 flex items-center justify-center gap-2">
                    📣 SEDANG DIPANGGIL
                </h2>

                @if($antrianAktif)
                    <p class="text-7xl font-extrabold text-sky-800 tracking-wider mb-4">
                        {{ $antrianAktif->nomor_antrian }}
                    </p>
                    <p class="text-gray-600 text-lg">
                        Loket:
                        <span class="text-sky-600 font-semibold">
                            {{ strtoupper($antrianAktif->loket->nama_loket ?? '-') }}
                        </span>
                    </p>
                @else
                    <p class="text-gray-500 text-lg mt-6">Belum ada antrian yang dipanggil.</p>
                @endif
            </div>

            {{-- Antrian Berikutnya --}}
            <div class="rounded-xl border border-gray-200 bg-white p-8 shadow-sm text-center">
                <h3 class="text-gray-700 font-semibold mb-5">🕓 ANTRIAN BERIKUTNYA</h3>

                @forelse ($antrianSelanjutnya as $item)
                    <div class="py-3 border-b border-gray-100 last:border-0">
                        <p class="text-2xl font-bold text-sky-700 mb-1">
                            {{ $item->nomor_antrian }}
                        </p>
                        <p class="text-gray-600 text-sm">
                            Loket:
                            <span class="text-sky-600 font-medium">
                                {{ strtoupper($item->loket->nama_loket ?? '-') }}
                            </span>
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">Belum ada antrian berikutnya.</p>
                @endforelse
            </div>

            {{-- Antrian Selesai --}}
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-8 shadow-sm text-center">
                <h3 class="text-emerald-700 font-semibold mb-5">✅ ANTRIAN SELESAI</h3>

                @forelse ($antrianSelesai as $item)
                    <div class="py-3 border-b border-emerald-100 last:border-0">
                        <p class="text-2xl font-bold text-emerald-700 mb-1">
                            {{ $item->nomor_antrian }}
                        </p>
                        <p class="text-emerald-800 text-sm">
                            Loket:
                            <span class="font-medium">
                                {{ strtoupper($item->loket->nama_loket ?? '-') }}
                            </span>
                        </p>
                    </div>
                @empty
                    <p class="text-emerald-700 text-sm">Belum ada antrian selesai.</p>
                @endforelse
            </div>

        </div>
    </div>
</div>
