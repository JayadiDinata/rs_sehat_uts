<div class="min-h-screen bg-sky-50 flex items-center justify-center p-6" 
     wire:poll.keep-alive.1s="updateAntrian">
    <div class="w-full max-w-6xl bg-white rounded-2xl shadow-xl p-8">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-xl font-semibold text-sky-700">
                🏥 Rumah Sakit Sehat Selalu
            </h1>
        </div>

        {{-- Layout utama --}}
        <div class="grid md:grid-cols-3 gap-8">

            {{-- Kolom Petugas --}}
            <div class="flex flex-col items-center justify-center text-center border border-gray-200 rounded-xl p-6 bg-sky-50">
                <img src="https://i.pinimg.com/736x/0e/4a/11/0e4a111c994200dc7b68d4c210fd659b.jpg"
                     alt="Petugas"
                     class="w-24 h-24 rounded-full border mb-4 object-cover shadow-sm">
                <h2 class="text-lg font-semibold text-gray-800">
                    Petugas Loket
                    @if($loket_id)
                        - {{ $lokets->find($loket_id)->nama_loket ?? '' }}
                    @endif
                </h2>
                <p class="text-sm text-gray-500">Manajemen Antrian Loket</p>
            </div>

            {{-- Kolom Antrian --}}
            <div class="md:col-span-2 flex flex-col gap-6">

                {{-- Dua Kolom Utama --}}
                <div class="grid md:grid-cols-2 gap-6">

                    {{-- Kolom Antrian Menunggu --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="font-semibold text-gray-700 mb-3">
                            🕓 Daftar Antrian Menunggu
                            <span class="block text-xs text-gray-500">
                                Loket: {{ $lokets->find($loket_id)->nama_loket ?? '—' }}
                            </span>
                        </h3>
                        @forelse ($antrianMenunggu as $item)
                            <div class="flex justify-between items-center p-3 border-b border-gray-100">
                                <div>
                                    <span class="block text-gray-700 font-medium">
                                        {{ $item->nomor_antrian }}
                                    </span>
                                    <span class="block text-xs text-gray-500">
                                        Loket: {{ $item->loket->nama_loket ?? '—' }}
                                    </span>
                                </div>
                                <button wire:click="panggil({{ $item->id }})"
                                        class="px-3 py-1 bg-sky-600 hover:bg-sky-700 text-white rounded-md text-sm flex items-center gap-1">
                                    🔊 Panggil
                                </button>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Tidak ada antrian menunggu</p>
                        @endforelse
                    </div>

                    {{-- Kolom Sedang Dipanggil + Selesai --}}
                    <div class="flex flex-col gap-6">

                        {{-- Sedang Dipanggil --}}
                        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm text-center">
                            <h3 class="font-semibold text-gray-700 mb-3">📣 Sedang Dipanggil</h3>
                            @forelse ($antrianDipanggil as $item)
                                <div class="py-6 border-b border-gray-100 last:border-0">
                                    <p class="text-5xl font-bold text-sky-700">{{ $item->nomor_antrian }}</p>
                                    <p class="text-gray-600 mt-2">
                                        Loket: {{ $item->loket->nama_loket ?? '—' }}
                                    </p>
                                    <button wire:click="selesai({{ $item->id }})"
                                            class="mt-5 px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm">
                                        ✅ Selesai
                                    </button>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">Belum ada antrian dipanggil</p>
                            @endforelse
                        </div>

                        {{-- Daftar Antrian Selesai --}}
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-6 shadow-sm text-center">
                            <h3 class="font-semibold text-emerald-700 mb-3">
                                ✅ Daftar Antrian Selesai
                            </h3>
                            @forelse ($antrianSelesai as $item)
                                <div class="py-2 border-b border-emerald-100 last:border-0">
                                    <p class="text-xl font-bold text-emerald-700">{{ $item->nomor_antrian }}</p>
                                    <p class="text-emerald-800 text-sm">
                                        Loket: {{ $item->loket->nama_loket ?? '—' }}
                                    </p>
                                    @if($item->waktu_panggil)
                                        <p class="text-xs text-emerald-600 mt-1">
                                            Selesai {{ $item->waktu_panggil->diffForHumans() }}
                                        </p>
                                    @endif
                                </div>
                            @empty
                                <p class="text-sm text-emerald-700">
                                    Belum ada antrian selesai
                                </p>
                            @endforelse
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
