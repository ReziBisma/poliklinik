<x-layouts.app title="Profile">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Profile
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Info Akun --}}
        <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
            <div class="card-body p-6">
                <h3 class="font-bold text-slate-800 mb-4">Informasi Akun</h3>

                <div class="flex flex-col gap-3 text-sm">
                    <div>
                        <div class="text-slate-500 text-xs uppercase tracking-wider">Nama</div>
                        <div class="font-semibold text-slate-800">{{ $user->nama }}</div>
                    </div>
                    <div>
                        <div class="text-slate-500 text-xs uppercase tracking-wider">Email</div>
                        <div class="text-slate-800">{{ $user->email }}</div>
                    </div>
                    <div>
                        <div class="text-slate-500 text-xs uppercase tracking-wider">Role</div>
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Ganti Password --}}
        <div class="lg:col-span-2 card bg-base-100 shadow-md rounded-2xl border border-slate-200">
            <div class="card-body p-8">
                <h3 class="font-bold text-slate-800 mb-6">Ganti Password</h3>

                <form action="{{ route('profile.password.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Password Lama --}}
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Lama <span class="text-red-500">*</span>
                        </label>
                        <input type="password" name="password_lama" placeholder="Masukkan password lama"
                            class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none
                                   @error('password_lama') border-red-500 @enderror">
                        @error('password_lama')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Baru <span class="text-red-500">*</span>
                        </label>
                        <input type="password" name="password_baru" placeholder="Minimal 6 karakter"
                            class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none
                                   @error('password_baru') border-red-500 @enderror">
                        @error('password_baru')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password Baru --}}
                    <div class="mb-8">
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Konfirmasi Password Baru <span class="text-red-500">*</span>
                        </label>
                        <input type="password" name="password_konfirmasi" placeholder="Ulangi password baru"
                            class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none
                                   @error('password_konfirmasi') border-red-500 @enderror">
                        @error('password_konfirmasi')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary/90 
                               text-white font-semibold text-sm transition">
                        <i class="fas fa-key mr-1"></i>
                        Ganti Password
                    </button>
                </form>
            </div>
        </div>

    </div>

</x-layouts.app>