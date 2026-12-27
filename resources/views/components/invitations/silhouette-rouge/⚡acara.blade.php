<?php

use Livewire\Component;

new class extends Component {
    public $invitation;

    public function mount($invitation = null)
    {
        $this->invitation = $invitation;
    }
};
?>

<div
    class="relative w-full bg-[#fffcf2] text-[#590d22] py-20 px-5 flex flex-col items-center overflow-hidden max-w-md mx-auto">

    <!-- Ornamen Latar Belakang Halus (Watermark Bunga Pojok Kanan Atas) -->
    <div class="absolute -top-12 -right-12 w-44 pointer-events-none opacity-20 scale-y-[-1] z-0">
        <img src="{{ asset('assets/png/silhouette-rouge/bunga1.png') }}" alt="" class="w-full h-auto object-contain">
    </div>

    <!-- ======================================================== -->
    <!-- SECTION HEADER: Judul & Pengantar Acara -->
    <!-- ======================================================== -->
    <div class="text-center z-10 mb-14 flex flex-col items-center max-w-sm w-full select-none" x-data="{ show: false }"
        x-intersect.half.once="show = true">

        <!-- Kicker Subtitle -->
        <div class="flex items-center gap-3 mb-2" x-show="show" x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 -translate-y-3" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="h-px w-6 bg-[#590d22]/25"></div>
            <p class="text-[9px] font-poppins text-[#590d22]/60 uppercase tracking-[0.45em] font-light">
                Wedding Events
            </p>
            <div class="h-px w-6 bg-[#590d22]/25"></div>
        </div>

        <!-- Judul Monumental -->
        <h2 class="text-[3.25rem] font-abigail text-[#590d22] leading-none tracking-tight drop-shadow-sm" x-show="show"
            x-transition:enter="transition ease-out duration-700 delay-200"
            x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0">
            Waktu & Tempat
        </h2>

        <!-- Teks Pengantar Salam & Doa -->
        <p class="text-[10px] font-poppins text-[#590d22]/70 font-light leading-relaxed tracking-wide max-w-xs mx-auto mt-4 px-2"
            x-show="show" x-transition:enter="transition ease-out duration-700 delay-350"
            x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0">
            Dengan penuh rasa syukur dan kebahagiaan, kami bermaksud menyelenggarakan rangkaian momen suci pernikahan
            kami yang insya Allah akan dilaksanakan pada:
        </p>

        <!-- Hairline Divider with Diamond Dot -->
        <div class="flex items-center gap-3 mt-6 w-32 justify-center" x-show="show"
            x-transition:enter="transition ease-out duration-700 delay-500"
            x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
            <div class="h-px flex-1 bg-gradient-to-r from-transparent to-[#590d22]/25"></div>
            <div class="w-1.5 h-1.5 rotate-45 bg-[#590d22]/40"></div>
            <div class="h-px flex-1 bg-gradient-to-l from-transparent to-[#590d22]/25"></div>
        </div>

    </div>

    <!-- ======================================================== -->
    <!-- UNIFIED EVENT CARD: AKAD NIKAH & RESEPSI (DALAM 1 CARD) -->
    <!-- ======================================================== -->
    <div
        class="relative w-full max-w-sm bg-[#590d22] text-[#fffcf2] rounded-3xl p-6 py-8 shadow-[0_20px_50px_-15px_rgba(89,13,34,0.35)] z-10 overflow-hidden flex flex-col gap-8 select-none">

        <!-- 1. AKAD NIKAH (RATA KIRI DENGAN ANIMASI) -->
        <div class="relative w-full z-10" x-data="{ show: false }" x-intersect.once="show = true">

            <!-- Konten Event Akad Nikah (Rata Kiri) -->
            <div class="relative z-10 flex flex-col items-start text-left px-1">

                <!-- Kicker Event dengan Ikon Cincin -->
                <div class="flex items-center gap-2.5 mb-2" x-show="show"
                    x-transition:enter="transition ease-out duration-700"
                    x-transition:enter-start="opacity-0 -translate-x-6"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    <img src="{{ asset('assets/png/silhouette-rouge/cincin.png') }}" alt="Cincin Pernikahan"
                        class="w-15 h-auto object-contain drop-shadow-[0_2px_8px_rgba(0,0,0,0.3)]">
                    <span class="h-px w-5 bg-[#fffcf2]/30"></span>
                    <span class="text-[9px] font-poppins text-[#fffcf2]/70 uppercase tracking-[0.35em] font-light">The
                        Holy Vows</span>
                </div>

                <!-- Judul Event: Akad Nikah -->
                <h3 class="font-abigail text-4xl text-[#fffcf2] leading-none tracking-tight mb-4 drop-shadow-sm"
                    x-show="show" x-transition:enter="transition ease-out duration-700 delay-150"
                    x-transition:enter-start="opacity-0 -translate-x-6"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    Akad Nikah
                </h3>

                <!-- Blok Penanggalan Monumental -->
                <div class="flex items-baseline gap-3 mb-3" x-show="show"
                    x-transition:enter="transition ease-out duration-700 delay-300"
                    x-transition:enter-start="opacity-0 -translate-x-6"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    <!-- Angka Tanggal Besar -->
                    <span class="font-abigail text-6xl text-[#fffcf2] leading-none">
                        {{ \Carbon\Carbon::parse($invitation->content['tanggal_akad'])->format('d') }}
                    </span>
                    <!-- Hari & Bulan Tahun -->
                    <div class="flex flex-col">
                        <span class="text-[10px] font-poppins uppercase tracking-[0.3em] text-[#fffcf2]/70 font-light">
                            {{ \Carbon\Carbon::parse($invitation->content['tanggal_akad'])->locale('id')->isoFormat('dddd') }}
                        </span>
                        <span class="text-xs font-poppins font-semibold uppercase tracking-[0.2em] text-[#fffcf2]">
                            {{ \Carbon\Carbon::parse($invitation->content['tanggal_akad'])->locale('id')->isoFormat('MMMM YYYY') }}
                        </span>
                    </div>
                </div>

                <!-- Waktu Pill Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-white/10 text-[#fffcf2] text-[10px] font-poppins font-medium tracking-wider mb-4"
                    x-show="show" x-transition:enter="transition ease-out duration-700 delay-450"
                    x-transition:enter-start="opacity-0 -translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-[#fffcf2]/80" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>
                        Pukul {{ \Carbon\Carbon::parse($invitation->content['tanggal_akad'])->format('H:i') }} WIB –
                        Selesai
                    </span>
                </div>

                <!-- Detail Tempat & Alamat (Line Indented Rata Kiri) -->
                <div class="border-l-2 border-[#fffcf2]/30 pl-4 max-w-[310px]" x-show="show"
                    x-transition:enter="transition ease-out duration-700 delay-600"
                    x-transition:enter-start="opacity-0 -translate-x-6"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    <p class="font-poppins text-xs font-semibold text-[#fffcf2] tracking-wide mb-1 leading-snug">
                        {{ $invitation->content['tempat_akad'] }}
                    </p>
                    <p class="font-poppins text-[10px] text-[#fffcf2]/75 font-light leading-relaxed">
                        {{ $invitation->content['alamat_akad'] }}
                    </p>
                </div>

            </div>

        </div>

        <!-- Hairline Divider Antara Akad & Resepsi di Dalam Card -->
        <div class="relative w-full flex items-center justify-center my-3 py-1 select-none">
            <div class="h-px w-full bg-gradient-to-r from-transparent via-[#fffcf2]/40 to-transparent"></div>
            <div class="absolute w-2 h-2 rotate-45 bg-[#fffcf2]/80 border border-[#590d22] shadow-[0_0_8px_rgba(255,252,242,0.4)]"></div>
        </div>

        <!-- 2. RESEPSI PERNIKAHAN (RATA KANAN DENGAN ANIMASI) -->
        <div class="relative w-full z-10" x-data="{ show: false }" x-intersect.once="show = true">

            <!-- Konten Event Resepsi (Rata Kanan) -->
            <div class="relative z-10 flex flex-col items-end text-right px-1">

                <!-- Kicker Event dengan Ikon Glass -->
                <div class="flex items-center justify-end gap-2.5 mb-2" x-show="show"
                    x-transition:enter="transition ease-out duration-700"
                    x-transition:enter-start="opacity-0 translate-x-6"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    <span class="text-[9px] font-poppins text-[#fffcf2]/70 uppercase tracking-[0.35em] font-light">The
                        Celebration</span>
                    <span class="h-px w-5 bg-[#fffcf2]/30"></span>
                    <img src="{{ asset('assets/png/silhouette-rouge/glass.png') }}" alt="Champagne Toast"
                        class="w-15 h-auto object-contain drop-shadow-[0_2px_8px_rgba(0,0,0,0.3)]">
                </div>

                <!-- Judul Event: Resepsi -->
                <h3 class="font-abigail text-4xl text-[#fffcf2] leading-none tracking-tight mb-4 drop-shadow-sm"
                    x-show="show" x-transition:enter="transition ease-out duration-700 delay-150"
                    x-transition:enter-start="opacity-0 translate-x-6"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    Resepsi
                </h3>

                <!-- Blok Penanggalan Monumental Rata Kanan -->
                <div class="flex items-baseline justify-end gap-3 mb-3" x-show="show"
                    x-transition:enter="transition ease-out duration-700 delay-300"
                    x-transition:enter-start="opacity-0 translate-x-6"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    <!-- Hari & Bulan Tahun -->
                    <div class="flex flex-col text-right">
                        <span class="text-[10px] font-poppins uppercase tracking-[0.3em] text-[#fffcf2]/70 font-light">
                            {{ \Carbon\Carbon::parse($invitation->content['tanggal_resepsi'])->locale('id')->isoFormat('dddd') }}
                        </span>
                        <span class="text-xs font-poppins font-semibold uppercase tracking-[0.2em] text-[#fffcf2]">
                            {{ \Carbon\Carbon::parse($invitation->content['tanggal_resepsi'])->locale('id')->isoFormat('MMMM YYYY') }}
                        </span>
                    </div>
                    <!-- Angka Tanggal Besar -->
                    <span class="font-abigail text-6xl text-[#fffcf2] leading-none">
                        {{ \Carbon\Carbon::parse($invitation->content['tanggal_resepsi'])->format('d') }}
                    </span>
                </div>

                <!-- Waktu Pill Badge Rata Kanan -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-white/10 text-[#fffcf2] text-[10px] font-poppins font-medium tracking-wider mb-4"
                    x-show="show" x-transition:enter="transition ease-out duration-700 delay-450"
                    x-transition:enter-start="opacity-0 translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-[#fffcf2]/80" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>
                        Pukul {{ \Carbon\Carbon::parse($invitation->content['tanggal_resepsi'])->format('H:i') }} WIB –
                        Selesai
                    </span>
                </div>

                <!-- Detail Tempat & Alamat (Line Indented Rata Kanan) -->
                <div class="border-r-2 border-[#fffcf2]/30 pr-4 max-w-[310px] text-right" x-show="show"
                    x-transition:enter="transition ease-out duration-700 delay-600"
                    x-transition:enter-start="opacity-0 translate-x-6"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    <p class="font-poppins text-xs font-semibold text-[#fffcf2] tracking-wide mb-1 leading-snug">
                        {{ $invitation->content['tempat_resepsi'] }}
                    </p>
                    <p class="font-poppins text-[10px] text-[#fffcf2]/75 font-light leading-relaxed">
                        {{ $invitation->content['alamat_resepsi'] }}
                    </p>
                </div>

            </div>

        </div>

    </div>

    <!-- ======================================================== -->
    <!-- TOMBOL PETUNJUK LOKASI (DI BAWAH CARD DENGAN LEBAR SAMA) -->
    <!-- ======================================================== -->
    <div class="mt-4 flex justify-center w-full max-w-sm z-10"
        x-data="{ show: false }" x-intersect.once="show = true">

        <!-- Google Maps Button (Full Width Sama dengan Card) -->
        <a href="{{ $invitation->content['maps'] ?? '#' }}" target="_blank"
            x-show="show" x-transition:enter="transition ease-out duration-700 delay-200"
            x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
            class="w-full inline-flex items-center justify-center gap-2.5 bg-[#590d22] text-[#fffcf2] py-3.5 px-6 rounded-2xl transition-all duration-300 shadow-[0_6px_20px_rgba(89,13,34,0.18)] text-[10px] font-poppins tracking-[0.2em] uppercase active:scale-[0.98] cursor-pointer font-medium hover:bg-[#430819] hover:shadow-[0_8px_25px_rgba(89,13,34,0.25)]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Petunjuk Lokasi</span>
        </a>

    </div>

    <!-- Ornamen Latar Belakang Halus Bawah (Watermark Bunga Pojok Kiri Bawah) -->
    <div class="absolute -bottom-12 -left-12 w-44 pointer-events-none opacity-20 -scale-x-100 z-0">
        <img src="{{ asset('assets/png/silhouette-rouge/bunga1.png') }}" alt=""
            class="w-full h-auto object-contain">
    </div>

</div>
