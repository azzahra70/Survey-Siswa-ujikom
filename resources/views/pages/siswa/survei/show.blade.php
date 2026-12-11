@extends('layouts.siswa')

@section('title', 'Isi Survei - ' . $survei->judul)
@section('header_title', 'Formulir Survei')

@section('content')
<style>
    .survey-focus-mode .sidebar, 
    .survey-focus-mode nav:not(#siswaHeaderNav),
    .survey-focus-mode aside {
        display: none !important;
    }

    @keyframes scaleUp {
        from { opacity: 0; transform: scale(0.98) translateY(12px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    @keyframes floatUpEmoji {
        0% { transform: translateY(0px) scale(0.6); opacity: 1; }
        50% { transform: translateY(-40px) scale(1.4); opacity: 1; }
        100% { transform: translateY(-80px) scale(1); opacity: 0; }
    }
    .animate-scale-up { animation: scaleUp 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    
    .floating-emoji {
        position: absolute;
        pointer-events: none;
        animation: floatUpEmoji 0.7s ease-out forwards;
        font-size: 32px;
        z-index: 50;
    }

    /* Pilihan Kartu Ukuran Besar & Interaktif */
    .big-choice-card {
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .big-choice-card:hover {
        border-color: #6366f1;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.03) 0%, rgba(99, 102, 241, 0.08) 100%);
        transform: translateY(-2px);
    }
    .big-choice-card.selected {
        border-color: #4f46e5;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.08) 0%, rgba(99, 102, 241, 0.16) 100%);
        box-shadow: 0 12px 30px -5px rgba(79, 70, 229, 0.22);
        transform: translateY(-3px);
    }

    /* Indikator Nomor Soal */
    .q-pill {
        transition: all 0.2s ease;
    }
    .q-pill.answered {
        background-color: #4f46e5;
        color: white;
        border-color: #4f46e5;
    }
    .q-pill.unanswered {
        background-color: #f8fafc;
        color: #64748b;
        border-color: #e2e8f0;
    }
    .q-pill.current {
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.3);
        border-color: #4f46e5;
        font-weight: 800;
    }
</style>

<!-- Proteksi Blur Saat Pindah Tab -->
<div id="securityBlurOverlay" class="fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-md flex items-center justify-center p-6 text-center text-white transition-all duration-300" style="display: none;">
    <div class="max-w-md space-y-4 bg-slate-900 p-8 rounded-3xl border border-white/15 shadow-2xl">
        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-500/20 text-amber-300 text-3xl mx-auto border border-amber-400/30">
            ⚠️
        </div>
        <div class="space-y-1.5">
            <h3 class="text-lg font-bold tracking-tight">Peringatan Keamanan Sistem</h3>
            <p class="text-sm text-slate-300 leading-relaxed">
                Anda terdeteksi meninggalkan halaman survei. Harap tetap berada di halaman ini untuk kelancaran pengisian.
            </p>
        </div>
        <button type="button" onclick="tutupBlurOverlay()" class="w-full py-3.5 rounded-2xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm uppercase tracking-wider transition shadow-md">
            Kembali ke Survei
        </button>
    </div>
</div>

<div class="max-w-3xl mx-auto space-y-6 pb-20 font-sans antialiased text-slate-600 relative select-none">
    
    @php
        $semuaPertanyaan = collect();
        if (isset($survei->pertanyaans) && $survei->pertanyaans->count() > 0) {
            $semuaPertanyaan = $survei->pertanyaans;
        } elseif (isset($survei->kategoris)) {
            $semuaPertanyaan = $survei->kategoris->flatMap(fn($k) => $k->pertanyaans);
        }

        $totalSoalAll = $semuaPertanyaan->count();
    @endphp

    <!-- HEADER IDENTITAS SISWA -->
    <div id="siswaHeaderNav" class="rounded-2xl bg-white border border-slate-200 p-5 shadow-2xs flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="h-12 w-12 rounded-2xl bg-indigo-600 text-white font-black text-base flex items-center justify-center shadow-sm">
                {{ substr(Auth::user()->name ?? 'S', 0, 1) }}
            </div>
            <div>
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Siswa Aktif</h4>
                <p class="text-base font-black text-slate-800">{{ Auth::user()->name ?? 'Siswa' }}</p>
            </div>
        </div>
        <div class="text-right">
            <span class="inline-block px-4 py-1.5 rounded-full bg-indigo-50 text-indigo-700 text-xs font-black border border-indigo-100">
                ✨ Sesi Penilaian
            </span>
        </div>
    </div>


    <!-- ========================================== -->
    <!-- HALAMAN 1: PENGANTAR & TATA TERTIB         -->
    <!-- ========================================== -->
    <div id="stepPengantar" class="space-y-6 animate-scale-up">
        <div class="rounded-3xl bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 p-8 sm:p-10 text-white shadow-xl border border-slate-800 space-y-3">
            <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-indigo-500/20 text-xs font-extrabold text-indigo-300 border border-indigo-500/30 uppercase tracking-widest">
                🌟 Lembar Evaluasi Resmi
            </span>
            <h2 class="text-2xl sm:text-3xl font-black tracking-tight leading-snug">Selamat Datang, {{ Auth::user()->name ?? 'Siswa' }}!</h2>
            <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-xl">
                Silakan baca petunjuk dan peraturan di bawah ini dengan teliti sebelum mulai mengisi lembar survei.
            </p>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-7 sm:p-9 shadow-xs space-y-6">
            <div class="space-y-3 border-b border-slate-100 pb-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <h3 class="text-xl font-black text-slate-900">{{ $survei->judul }}</h3>
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-indigo-50 text-indigo-700 text-sm font-black border border-indigo-200">
                        📊 Total: <span class="text-indigo-950 font-black">{{ $totalSoalAll }} Pertanyaan</span>
                    </span>
                </div>
                <p class="text-sm text-slate-500 leading-relaxed">
                    {{ $survei->deskripsi ?? 'Survei ini bertujuan untuk mengevaluasi fasilitas dan kenyamanan lingkungan sekolah secara berkala.' }}
                </p>
            </div>

            <!-- Peraturan & Panduan -->
            <div class="space-y-4">
                <h4 class="text-xs font-black uppercase tracking-wider text-slate-700">📜 Peraturan & Panduan Pengisian:</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3.5">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700 font-bold text-sm">✓</span>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed"><strong class="text-slate-800">Bebas Navigasi:</strong> Kamu bisa melompat ke nomor soal lain melalui panel daftar soal di atas.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3.5">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700 font-bold text-sm">⚠️</span>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed"><strong class="text-slate-800">Peringatan Tab:</strong> Dilarang berpindah tab browser atau membuka aplikasi lain selama pengisian.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3.5">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700 font-bold text-sm">🚫</span>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed"><strong class="text-slate-800">Anti Screenshot:</strong> Tombol tangkapan layar, klik kanan, dan pintasan keyboard dikunci.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3.5">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700 font-bold text-sm">📝</span>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed"><strong class="text-slate-800">Wajib Tuntas:</strong> Seluruh pertanyaan harus terisi lengkap sebelum dikirimkan.</p>
                    </div>
                </div>
            </div>

            <div class="pt-5 flex items-center justify-between gap-4 border-t border-slate-100">
                <a href="{{ route('siswa.dashboard') }}" class="px-6 py-3.5 rounded-2xl border border-slate-200 bg-white text-slate-600 font-bold text-sm hover:bg-slate-50 transition">
                    &larr; Kembali
                </a>
                <button type="button" onclick="mulaiSurvei()" class="px-9 py-4 rounded-2xl bg-indigo-600 hover:bg-indigo-500 text-white font-black text-sm uppercase tracking-wider shadow-lg transition">
                    Mulai Mengisi Survei &rarr;
                </button>
            </div>
        </div>
    </div>


    <!-- ========================================== -->
    <!-- HALAMAN 2: SOAL (UKURAN BESAR & EMOJI)     -->
    <!-- ========================================== -->
    <div id="stepFormulir" style="display: none;" class="space-y-6 animate-scale-up relative">
        
        <!-- Header Progres & Tombol Buka/Tutup Daftar Soal -->
        <div class="rounded-2xl bg-slate-900 p-5 text-white shadow-lg border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
            <div class="flex items-center gap-3.5">
                <span class="px-3.5 py-1 rounded-full bg-indigo-500/20 text-xs font-black text-indigo-300 border border-indigo-500/30 uppercase">
                    🚀 Sesi Aktif
                </span>
                <span class="text-sm font-bold text-slate-300">
                    Terjawab: <span id="answeredCount" class="text-indigo-400 font-black text-base">0</span> / {{ $totalSoalAll }}
                </span>
            </div>
            
            <div class="flex items-center gap-2.5">
                <button type="button" onclick="togglePanelSoal()" id="btnToggleNav" class="px-4.5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition flex items-center gap-2">
                    📂 <span id="textToggleBtn">Sembunyikan Daftar Soal</span>
                </button>
                <button type="button" onclick="bukaModalKeluar()" class="px-4.5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition">
                    ✕ Keluar
                </button>
            </div>
        </div>

        <!-- Panel Daftar Nomor Soal -->
        <div id="panelDaftarSoal" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs space-y-3 transition-all duration-300">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500">
                <span>Daftar Nomor Soal:</span>
                <span>(Ungu = Terisi, Abu = Belum)</span>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap max-h-32 overflow-y-auto p-1" id="questionNavGrid">
                @foreach($semuaPertanyaan as $idx => $p)
                    <button type="button" onclick="pindahKeSoal({{ $idx + 1 }})" id="q-pill-{{ $idx + 1 }}" class="q-pill unanswered w-10 h-10 rounded-xl text-sm font-black border flex items-center justify-center shadow-2xs">
                        {{ $idx + 1 }}
                    </button>
                @endforeach
            </div>
        </div>

        @if(session('error'))
            <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-sm font-bold text-rose-700 flex items-center gap-2.5">
                <span>⚠️</span> {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('siswa.survei.store', $survei->id) }}" method="POST" class="space-y-5" id="surveyForm">
            @csrf
            <input type="hidden" name="security_token" id="securityToken" value="">
            <input type="hidden" name="time_elapsed" id="timeElapsed" value="0">

            @if($totalSoalAll > 0)
                @foreach($semuaPertanyaan as $indexSoal => $pertanyaan)
                    @php
                        $nomorUrut = $indexSoal + 1;
                        $teksStr = strtolower($pertanyaan->teks_pertanyaan ?? $pertanyaan->pertanyaan ?? '');
                        
                        // Menyesuaikan reaksi emoji ekspresi wajah berdasarkan konteks pertanyaan
                        if (str_contains($teksStr, 'bersih') || str_contains($teksStr, 'sampah') || str_contains($teksStr, 'toilet')) {
                            $reaksiEmoji = ['🚯', '🧹', '✨', '🌿'];
                            $kategoriSoal = 'Kebersihan & Lingkungan';
                        } elseif (str_contains($teksStr, 'disiplin') || str_contains($teksStr, 'waktu')) {
                            $reaksiEmoji = ['⏰', '⏳', '⭐', '🏆'];
                            $kategoriSoal = 'Kedisiplinan';
                        } elseif (str_contains($teksStr, 'fasilitas') || str_contains($teksStr, 'alat')) {
                            $reaksiEmoji = ['🛠️', '💻', '💡', '🚀'];
                            $kategoriSoal = 'Fasilitas & Sarana';
                        } else {
                            $reaksiEmoji = ['😕', '😐', '🙂', '🤩'];
                            $kategoriSoal = 'Evaluasi Umum';
                        }
                    @endphp

                    <div class="survey-item-card space-y-5" data-index="{{ $nomorUrut }}" style="{{ $nomorUrut > 1 ? 'display: none;' : '' }}">
                        <div class="rounded-3xl border border-slate-200 bg-white p-8 sm:p-10 shadow-sm space-y-7">
                            
                            <!-- Nomor Soal Badge -->
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <span class="text-sm font-black text-indigo-800 bg-indigo-50 px-4 py-1.5 rounded-2xl border border-indigo-200">
                                    Pertanyaan No. {{ $nomorUrut }} dari {{ $totalSoalAll }}
                                </span>
                                <span class="text-xs font-bold text-slate-400">✨ {{ $kategoriSoal }}</span>
                            </div>

                            <!-- Pertanyaan Ukuran Besar -->
                            <h3 class="text-lg sm:text-xl font-black text-slate-900 leading-relaxed pt-1">
                                {{ $pertanyaan->teks_pertanyaan ?? $pertanyaan->pertanyaan ?? '-' }}
                            </h3>

                            <!-- Pilihan Jawaban Ukuran Besar dengan Emoji & Animasi -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                                @foreach([
                                    1 => ['label' => 'Hampir Tidak Pernah', 'emoji' => $reaksiEmoji[0]],
                                    2 => ['label' => 'Cukup Rutin', 'emoji' => $reaksiEmoji[1]],
                                    3 => ['label' => 'Rutin', 'emoji' => $reaksiEmoji[2]],
                                    4 => ['label' => 'Sangat Rutin', 'emoji' => $reaksiEmoji[3]]
                                ] as $nilai => $opt)
                                    <label class="big-choice-card relative flex items-center gap-4.5 p-5 sm:p-6 rounded-2xl border-2 border-slate-200/80 bg-white cursor-pointer shadow-2xs">
                                        <input type="radio" name="jawaban[{{ $pertanyaan->id }}]" value="{{ $nilai }}" required class="h-5 w-5 text-indigo-600 border-slate-300 focus:ring-indigo-500" onchange="tandaiPilihan(this, '{{ $opt['emoji'] }}', {{ $nomorUrut }})">
                                        <span class="text-3xl shrink-0">{{ $opt['emoji'] }}</span>
                                        <span class="text-sm sm:text-base font-black text-slate-800 leading-snug">{{ $opt['label'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Tombol Navigasi Bawah -->
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs flex items-center justify-between gap-4">
                    <button type="button" id="prevBtn" onclick="geserSoal(-1)" class="px-6 py-3.5 rounded-2xl border border-slate-200 bg-white text-slate-600 font-bold text-sm hover:bg-slate-50 transition disabled:opacity-40" disabled>
                        &larr; Sebelumnya
                    </button>

                    <div class="flex items-center gap-3">
                        <button type="button" onclick="bukaModalKeluar()" class="px-6 py-3.5 rounded-2xl border border-slate-200 bg-white text-slate-500 font-bold text-sm hover:bg-slate-50 transition">
                            Keluar
                        </button>
                        
                        <button type="button" id="nextBtn" onclick="geserSoal(1)" class="px-8 py-4 rounded-2xl bg-indigo-600 hover:bg-indigo-500 text-white font-black text-sm uppercase tracking-wider shadow-md transition">
                            Selanjutnya &rarr;
                        </button>
                        
                        <button type="button" id="submitBtn" style="display: none;" onclick="bukaModalKonfirmasiKirim()" class="px-9 py-4 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-black text-sm uppercase tracking-wider shadow-lg shadow-emerald-600/30 transition">
                            Selesai & Kirim ✓
                        </button>
                    </div>
                </div>
            @else
                <div class="rounded-3xl border border-slate-200 bg-white p-14 text-center text-slate-400 text-sm shadow-xs">
                    Belum ada pertanyaan tersedia.
                </div>
            @endif
        </form>
    </div>
</div>

<!-- Modal Keluar -->
<div id="modalKeluar" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs px-4" style="display: none;">
    <div class="bg-white rounded-3xl p-8 max-w-sm w-full shadow-2xl space-y-5 text-center">
        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 mx-auto text-2xl border border-amber-100 shadow-sm">⚠️</div>
        <div class="space-y-2">
            <h3 class="text-lg font-black text-slate-900">Yakin Ingin Keluar?</h3>
            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">Progres tidak akan tersimpan jika keluar sekarang.</p>
        </div>
        <div class="grid grid-cols-2 gap-3 pt-2">
            <button type="button" onclick="tutupModalKeluar()" class="py-3.5 rounded-2xl border border-slate-200 text-xs sm:text-sm font-bold text-slate-600 hover:bg-slate-50 transition">Tidak</button>
            <button type="button" onclick="eksekusiKeluar()" class="py-3.5 rounded-2xl bg-rose-600 text-white text-xs sm:text-sm font-black hover:bg-rose-500 transition shadow-md">Ya, Keluar</button>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Kirim -->
<div id="modalKonfirmasiKirim" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs px-4" style="display: none;">
    <div class="bg-white rounded-3xl p-8 max-w-md w-full shadow-2xl space-y-6 text-center">
        <div id="modalIconBox" class="flex h-16 w-16 items-center justify-center rounded-2xl mx-auto text-3xl border shadow-sm">✓</div>
        <div class="space-y-2">
            <h3 class="text-xl font-black text-slate-900" id="modalTitleKirim">Konfirmasi Kirim Jawaban</h3>
            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed" id="statusKelengkapanTeks">Memeriksa kelengkapan pengisian...</p>
        </div>
        <div class="grid grid-cols-2 gap-3 pt-2">
            <button type="button" onclick="tutupModalKonfirmasiKirim()" class="py-3.5 rounded-2xl border border-slate-200 text-xs sm:text-sm font-bold text-slate-600 hover:bg-slate-50 transition">Periksa Lagi</button>
            <button type="button" id="btnEksekusiKirimFinal" onclick="eksekusiKirimForm()" class="py-3.5 rounded-2xl bg-emerald-600 text-white text-xs sm:text-sm font-black uppercase tracking-wider transition shadow-md">Ya, Selesai & Kirim</button>
        </div>
    </div>
</div>

<!-- Toast -->
<div id="customToast" class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none">
    <div class="bg-slate-900 text-white px-6 py-4 rounded-2xl shadow-xl flex items-center gap-3.5 border border-slate-800">
        <span id="toastIcon" class="text-amber-400 text-xl">⚠️</span>
        <p id="toastMessage" class="text-xs sm:text-sm font-bold"></p>
    </div>
</div>

<script>
    let currentSoalIndex = 1;
    const totalSoal = {{ $totalSoalAll ?? 1 }};
    let startTime = null;
    let humanInteractionDetected = false;
    let answeredQuestions = new Set();
    let isPanelOpen = true;

    document.addEventListener("DOMContentLoaded", function() {
        updateNavigasiTampilan();
    });

    function mulaiSurvei() {
        document.getElementById('stepPengantar').style.display = 'none';
        document.getElementById('stepFormulir').style.display = 'block';
        
        document.body.classList.add('survey-focus-mode');
        
        startTime = Date.now();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function eksekusiKeluar() {
        window.removeEventListener('beforeunload', beforeUnloadHandler);
        window.location.href = "{{ route('siswa.dashboard') }}";
    }

    function togglePanelSoal() {
        const panel = document.getElementById('panelDaftarSoal');
        const textBtn = document.getElementById('textToggleBtn');
        isPanelOpen = !isPanelOpen;
        if(isPanelOpen) {
            panel.style.display = 'block';
            textBtn.innerText = 'Sembunyikan Daftar Soal';
        } else {
            panel.style.display = 'none';
            textBtn.innerText = 'Tampilkan Daftar Soal';
        }
    }

    function tandaiPilihan(inputRadio, emoji, nomorUrut) {
        const gridContainer = inputRadio.closest('.grid');
        gridContainer.querySelectorAll('.big-choice-card').forEach(lbl => lbl.classList.remove('selected'));
        
        const activeLabel = inputRadio.closest('label');
        activeLabel.classList.add('selected');

        answeredQuestions.add(nomorUrut);
        document.getElementById('answeredCount').innerText = answeredQuestions.size;

        // Munculkan animasi emoji mengapung saat diklik
        const span = document.createElement('span');
        span.className = 'floating-emoji';
        span.innerText = emoji;
        span.style.left = (Math.random() * 40 + 30) + '%';
        span.style.top = '0px';
        activeLabel.style.position = 'relative';
        activeLabel.appendChild(span);
        setTimeout(() => span.remove(), 700);

        updateNavigasiTampilan();
    }

    function updateNavigasiTampilan() {
        for(let i = 1; i <= totalSoal; i++) {
            const pill = document.getElementById(`q-pill-${i}`);
            if(!pill) continue;
            
            pill.classList.remove('answered', 'unanswered', 'current');
            if(i === currentSoalIndex) {
                pill.classList.add('current');
            }
            if(answeredQuestions.has(i)) {
                pill.classList.add('answered');
            } else {
                pill.classList.add('unanswered');
            }
        }

        document.getElementById('prevBtn').disabled = currentSoalIndex === 1;
        
        if (currentSoalIndex === totalSoal) {
            document.getElementById('nextBtn').style.display = 'none';
            document.getElementById('submitBtn').style.display = 'inline-flex';
        } else {
            document.getElementById('nextBtn').style.display = 'inline-flex';
            document.getElementById('submitBtn').style.display = 'none';
        }
    }

    function geserSoal(direction) {
        const cards = document.querySelectorAll('.survey-item-card');
        if(!cards.length) return;

        cards[currentSoalIndex - 1].style.display = 'none';
        currentSoalIndex += direction;
        cards[currentSoalIndex - 1].style.display = 'block';

        updateNavigasiTampilan();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function pindahKeSoal(nomor) {
        const cards = document.querySelectorAll('.survey-item-card');
        if(!cards[nomor - 1]) return;

        cards[currentSoalIndex - 1].style.display = 'none';
        currentSoalIndex = nomor;
        cards[currentSoalIndex - 1].style.display = 'block';

        updateNavigasiTampilan();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    window.addEventListener('mousemove', () => { humanInteractionDetected = true; }, { once: true });
    window.addEventListener('touchstart', () => { humanInteractionDetected = true; }, { once: true });

    function showToast(message, icon = '⚠️') {
        const toast = document.getElementById('customToast');
        if(!toast) return;
        document.getElementById('toastMessage').innerText = message;
        document.getElementById('toastIcon').innerText = icon;
        
        toast.classList.remove('translate-y-20', 'opacity-0');
        setTimeout(() => {
            toast.classList.add('translate-y-20', 'opacity-0');
        }, 3000);
    }

    function bukaModalKeluar() { document.getElementById('modalKeluar').style.display = 'flex'; }
    function tutupModalKeluar() { document.getElementById('modalKeluar').style.display = 'none'; }

    function bukaModalKonfirmasiKirim() {
        const modal = document.getElementById('modalKonfirmasiKirim');
        const statusTeks = document.getElementById('statusKelengkapanTeks');
        const btnKirimFinal = document.getElementById('btnEksekusiKirimFinal');
        const iconBox = document.getElementById('modalIconBox');
        const modalTitle = document.getElementById('modalTitleKirim');

        let unassignedList = [];
        for(let i = 1; i <= totalSoal; i++) {
            if(!answeredQuestions.has(i)) {
                unassignedList.push(i);
            }
        }

        if(unassignedList.length === 0) {
            modalTitle.innerText = "✨ Survei Selesai dengan Sempurna!";
            statusTeks.innerHTML = "<b>Luar biasa!</b> Seluruh <b>" + totalSoal + " pertanyaan</b> sudah kamu jawab. Yakin ingin mengirimkan sekarang?";
            iconBox.className = "flex h-16 w-16 items-center justify-center rounded-2xl mx-auto text-3xl border bg-emerald-50 text-emerald-600 border-emerald-100 shadow-sm";
            iconBox.innerText = "✓";
            btnKirimFinal.disabled = false;
            btnKirimFinal.classList.remove('opacity-50', 'cursor-not-allowed');
        } else {
            modalTitle.innerText = "⚠️ Wah, Ada Soal yang Terlewat!";
            statusTeks.innerHTML = "Kamu belum mengisi pertanyaan nomor: <b class='text-rose-600'>" + unassignedList.join(', ') + "</b>.<br>Silakan lengkapi dulu ya!";
            iconBox.className = "flex h-16 w-16 items-center justify-center rounded-2xl mx-auto text-3xl border bg-amber-50 text-amber-600 border-amber-100 shadow-sm";
            iconBox.innerText = "❌";
            btnKirimFinal.disabled = true;
            btnKirimFinal.classList.add('opacity-50', 'cursor-not-allowed');
        }

        modal.style.display = 'flex';
    }

    function tutupModalKonfirmasiKirim() { document.getElementById('modalKonfirmasiKirim').style.display = 'none'; }

    function eksekusiKirimForm() {
        let elapsedTime = startTime ? Math.floor((Date.now() - startTime) / 1000) : 0;
        document.getElementById('timeElapsed').value = elapsedTime;
        document.getElementById('securityToken').value = 'secure_token_' + Math.random().toString(36).substring(2);

        if (elapsedTime < 3 || !humanInteractionDetected) {
            tutupModalKonfirmasiKirim();
            showToast('Aktivitas tidak valid terdeteksi.', '🛡️');
            return false;
        }

        window.removeEventListener('beforeunload', beforeUnloadHandler);
        document.getElementById('surveyForm').submit();
    }

    document.addEventListener("visibilitychange", function() {
        if (document.hidden && document.getElementById('stepFormulir').style.display === 'block') {
            document.getElementById('securityBlurOverlay').style.display = 'flex';
            showToast('Peringatan: Kamu meninggalkan halaman survei!', '🛡️');
        }
    });

    function tutupBlurOverlay() { document.getElementById('securityBlurOverlay').style.display = 'none'; }

    function beforeUnloadHandler(e) {
        if (document.getElementById('stepFormulir').style.display === 'block') {
            e.preventDefault();
            e.returnValue = '';
        }
    }
    window.addEventListener('beforeunload', beforeUnloadHandler);

    document.addEventListener('keydown', function (e) {
        if (document.getElementById('stepFormulir').style.display === 'block') {
            if (e.key === 'PrintScreen') {
                navigator.clipboard.writeText('');
                showToast('Screenshot dinonaktifkan!', '🚫');
                e.preventDefault();
                return false;
            }
            if (e.ctrlKey && (e.key === 'c' || e.key === 'u' || e.key === 's' || e.key === 'p')) {
                showToast('Aksi pintasan dilarang!', '🚫');
                e.preventDefault();
                return false;
            }
        }
    });

    document.addEventListener('contextmenu', event => {
        if (document.getElementById('stepFormulir').style.display === 'block') {
            event.preventDefault();
            showToast('Klik kanan dinonaktifkan.', '🚫');
        }
    });
</script>
@endsection