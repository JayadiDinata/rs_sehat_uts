<div>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-blue-50 to-blue-100 p-6">

        <div class="bg-white rounded-2xl shadow-lg p-10 w-full max-w-5xl grid md:grid-cols-2 gap-8">

            {{-- Kiri: Pilih Loket Antrian --}}
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2a10 10 0 00-10 10v6a2 2 0 002 2h3v-6H6v-2a6 6 0 1112 0v2h-1v6h3a2 2 0 002-2v-6A10 10 0 0012 2z"/>
                    </svg>
                    <h1 class="text-2xl font-semibold text-blue-700">Rumah Sakit Sehat Selalu</h1>
                </div>
                <p class="text-gray-500 mb-6">Selamat Datang. Silakan Pilih Layanan Antrian.</p>

                <div class="space-y-4">
                    @foreach($lokets as $loket)
                        <button wire:click="ambilLoket({{ $loket->id }})"
                            class="flex items-center gap-3 w-full bg-blue-600 text-white font-semibold p-4 rounded-lg shadow hover:bg-blue-700 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 17v-6h13v6M9 11V9a3 3 0 013-3h7a3 3 0 013 3v2H9z"/>
                            </svg>
                            {{ strtoupper($loket->nama_loket) }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Kanan: Nomor Antrian Anda --}}
            <div class="bg-blue-50 rounded-2xl shadow-inner p-8 text-center flex flex-col justify-center">
                <h2 class="text-lg text-gray-700 font-medium mb-2">Nomor Antrian Anda</h2>

                @if($nomorAntrian)
                    <p class="text-6xl font-extrabold text-blue-700 mb-4">{{ $nomorAntrian }}</p>
                    <p class="text-gray-600 mb-6">
                        Loket: <span class="text-blue-600 font-semibold">{{ strtoupper($loketNama) }}</span><br>
                        Mohon menunggu panggilan.
                    </p>

                    <button class="mx-auto flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold shadow hover:bg-blue-700 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v8m-4-4h8m8 0A10 10 0 112 12a10 10 0 0120 0z"/>
                        </svg>
                        Cetak Nomor Antrian
                    </button>
                @else
                    <p class="text-gray-500 mt-10">Belum ada nomor antrian diambil.</p>
                @endif

            </div>

        </div>
    </div>

</div>