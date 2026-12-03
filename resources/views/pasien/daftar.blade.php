<x-layouts.app title="Daftar Poli">

    <div class="flex items-center justify-center px-4">
        <div class="w-full max-w-3xl">
            <div class="card bg-base-100 shadow">
                <div class="card-body">

                    <h2 class="text-2xl font-bold text-center mb-6">
                        🏥 Pendaftaran Poli
                    </h2>

                    {{-- Toast Success --}}
                    @if (session('message'))
                    <div id="toastSuccess" class="toast toast-top toast-end z-50">
                        <div class="alert alert-success shadow-lg">
                            <span> {{ session('message') }}</span>
                        </div>
                    </div>
                    @endif

                    {{-- Peringatan sudah mendaftar --}}
                    @if (session('warning'))
                    <div class="alert alert-warning mb-4 rounded-xl shadow-sm" role="alert">
                        <i class="fas fa-triangle-exclamation"></i>
                        <span>{{ session('warning') }}</span>
                    </div>
                    @endif

                    {{-- Error validasi --}}
                    @if ($errors->any())
                    <div class="alert alert-error mb-4">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('pasien.daftar.submit') }}" method="POST">
                        @csrf

                        {{-- Nomor RM --}}
                        <div class="mb-4">
                            <label class="font-semibold block mb-1">
                                Nomor Rekam Medis
                            </label>

                            <input type="text" value="{{ $user->no_rm }}"
                                class="w-full border-2 rounded-lg p-2 bg-gray-100" disabled>
                        </div>

                        {{-- Tanggal Pendaftaran --}}
                        <div class="mb-4">
                            <label class="font-semibold block mb-1">
                                Tanggal Pendaftaran
                            </label>

                            <input type="text" value="{{ now()->format('d/m/Y') }}"
                                class="w-full border-2 rounded-lg p-2 bg-gray-100" disabled>
                        </div>

                        {{-- Pilih Poli --}}
                        <div class="mb-4">
                            <label class="font-semibold block mb-1">
                                Pilih Poli
                            </label>

                            <select name="id_poli" id="poliSelect" class="w-full border-2 rounded-lg p-2">
                                <option value="">-- Pilih Poli --</option>
                                @foreach ($polis as $poli)
                                <option value="{{ $poli->id }}" @selected(old('id_poli') == $poli->id)>
                                    {{ $poli->nama_poli }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Pilih Jadwal (sudah diurutkan Senin -> Minggu) --}}
                        <div class="mb-4">
                            <label class="font-semibold block mb-1">
                                Pilih Jadwal Periksa
                            </label>

                            <select name="id_jadwal" id="jadwalSelect" class="w-full border-2 rounded-lg p-2">
                                <option value="">-- Pilih Jadwal --</option>

                                @foreach ($jadwals as $jadwal)
                                <option value="{{ $jadwal->id }}" data-poli="{{ $jadwal->dokter->id_poli }}">
                                    {{ $jadwal->hari }}, {{ $jadwal->tanggalBerikutnya()->format('d/m/Y') }}
                                    | {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}
                                    | Dr. {{ $jadwal->dokter->nama ?? '--' }}
                                </option>
                                @endforeach

                            </select>
                        </div>

                        {{-- Keluhan --}}
                        <div class="mb-6">
                            <label class="font-semibold block mb-1">
                                Keluhan
                            </label>
                            <textarea name="keluhan" rows="3" class="w-full border-2 rounded-lg p-2
                                @error('keluhan') border-red-500 @enderror"
                                placeholder="Tulis keluhan anda...">{{ old('keluhan') }}</textarea>
                            @error('keluhan')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="px-8 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                                Daftar Poli
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const poliSelect   = document.getElementById("poliSelect");
            const jadwalSelect = document.getElementById("jadwalSelect");

            // Simpan semua opsi jadwal (urutan dari server sudah Senin -> Minggu)
            const semuaJadwal = Array.from(
                jadwalSelect.querySelectorAll('option[data-poli]')
            ).map(o => o.cloneNode(true));

            const oldJadwal = @json(old('id_jadwal'));

            function tampilkanJadwal(poliId, pilih) {
                jadwalSelect.innerHTML = "";

                if (!poliId) {
                    jadwalSelect.add(new Option("-- Pilih poli terlebih dahulu --", ""));
                    return;
                }

                const cocok = semuaJadwal.filter(o => o.dataset.poli === String(poliId));

                if (cocok.length === 0) {
                    jadwalSelect.add(new Option("Tidak ada jadwal untuk poli ini", ""));
                    return;
                }

                jadwalSelect.add(new Option("-- Pilih Jadwal --", ""));
                cocok.forEach(o => jadwalSelect.appendChild(o.cloneNode(true)));
                jadwalSelect.value = pilih ? String(pilih) : "";
            }

            poliSelect.addEventListener("change", function () {
                tampilkanJadwal(this.value, "");
            });

            // Saat halaman dimuat ulang setelah error, pulihkan pilihan sebelumnya
            tampilkanJadwal(poliSelect.value, oldJadwal);
        });
    </script>
    @endpush
</x-layouts.app>