<x-guest-layout>
    <div class="sm:mx-auto sm:w-full sm:max-w-md font-sans antialiased text-slate-600 px-4 sm:px-0 py-12">
        
        <!-- Script SweetAlert2 untuk Notifikasi Berhasil Keluar -->
        @if (session('status'))
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Keluar',
                    text: "{{ session('status') }}",
                    timer: 3500,
                    showConfirmButton: false,
                    timerProgressBar: true,
                    toast: true,
                    position: 'top-end',
                    background: '#ffffff',
                    color: '#334155',
                    customClass: {
                        popup: 'rounded-2xl shadow-lg border border-slate-100 font-sans text-xs'
                    }
                });
            </script>
        @endif

        <!-- Logo Brand & Title (Elegan & Lembut) -->
        <div class="text-center transition-all duration-300 space-y-2">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-600 text-xl font-black text-white shadow-md shadow-indigo-600/20">
                S
            </div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-800">
                Survei Siswa
            </h2>
            <p class="text-xs text-slate-400 font-normal">
                Silakan masuk dengan akun terdaftar Anda
            </p>
        </div>

        <!-- Card Container Bersih & Elegan -->
        <div class="mt-8 rounded-3xl border border-slate-100 bg-white p-8 sm:p-10 shadow-xs relative">
            
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email Address -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-400">
                        Alamat Email
                    </label>
                    <div class="relative rounded-2xl">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                            </svg>
                        </div>
                        <input id="email" 
                               type="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               required 
                               autofocus 
                               autocomplete="username"
                               placeholder="nama@email.com"
                               class="block w-full rounded-2xl border border-slate-200 bg-slate-50/40 py-3 pl-11 pr-4 text-xs font-semibold text-slate-700 placeholder-slate-300 outline-none transition-all duration-200 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 shadow-2xs" />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-rose-500 font-medium" />
                </div>

                <!-- Password -->
                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-400">
                        Kata Sandi
                    </label>
                    <div class="relative rounded-2xl">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <input id="password" 
                               type="password" 
                               name="password" 
                               required 
                               autocomplete="current-password"
                               placeholder="••••••••"
                               class="block w-full rounded-2xl border border-slate-200 bg-slate-50/40 py-3 pl-11 pr-4 text-xs font-semibold text-slate-700 placeholder-slate-300 outline-none transition-all duration-200 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 shadow-2xs" />
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-rose-500 font-medium" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between pt-1">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" 
                               type="checkbox" 
                               name="remember"
                               class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                        <span class="ms-2 text-xs font-semibold text-slate-600">Ingat Saya</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" 
                            class="flex w-full justify-center items-center gap-2 rounded-2xl bg-indigo-600 px-4 py-3.5 text-xs font-bold uppercase tracking-wider text-white shadow-sm hover:bg-indigo-700 transition-all active:scale-[0.98] cursor-pointer">
                        <span>Masuk ke Sistem</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Footer Info & Credit -->
        <div class="mt-8 text-center space-y-1.5">
            <p class="text-xs text-slate-400 font-medium">
                &copy; {{ date('Y') }} <span class="font-semibold text-slate-600">SurveiSiswa</span>. All rights reserved.
            </p>
            <p class="text-[11px] text-slate-400">
                Dibuat oleh <strong class="text-slate-700">AZZAHRA NUR SIFA (XII-PPLG)</strong>
            </p>
        </div>
    </div>
</x-guest-layout>