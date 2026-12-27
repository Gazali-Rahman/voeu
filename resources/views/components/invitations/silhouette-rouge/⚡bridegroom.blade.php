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

    <!-- Ornamen Latar Belakang Halus (Watermark Bunga) -->
    <div class="absolute -top-14 -left-14 w-44 pointer-events-none opacity-20 -scale-x-100 z-0">
        <img src="{{ asset('assets/png/silhouette-rouge/bunga1.png') }}" alt="" class="w-full h-auto object-contain">
    </div>

    <!-- ======================================================== -->
    <!-- SECTION HEADER: Judul & Pengantar Editorial -->
    <!-- ======================================================== -->
    <div class="text-center z-10 mb-14 flex flex-col items-center max-w-sm w-full select-none" x-data="{ show: false }"
        x-intersect.half.once="show = true">

        <!-- Kicker Subtitle -->
        <div class="flex items-center gap-3 mb-2" x-show="show" x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 -translate-y-3" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="h-px w-6 bg-[#590d22]/25"></div>
            <p class="text-[9px] font-poppins text-[#590d22]/60 uppercase tracking-[0.45em] font-light">
                The Happy Couple
            </p>
            <div class="h-px w-6 bg-[#590d22]/25"></div>
        </div>

        <!-- Judul Monumental -->
        <h2 class="text-[3.25rem] font-abigail text-[#590d22] leading-none tracking-tight drop-shadow-sm" x-show="show"
            x-transition:enter="transition ease-out duration-700 delay-200"
            x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0">
            Bride & Groom
        </h2>

        <!-- Teks Pengantar Salam & Doa -->
        <p class="text-[10px] font-poppins text-[#590d22]/70 font-light leading-relaxed tracking-wide max-w-xs mx-auto mt-4 px-2"
            x-show="show" x-transition:enter="transition ease-out duration-700 delay-350"
            x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0">
            Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan. Dengan memohon ridho dan rahmat-Nya,
            perkenankan kami memperkenalkan kedua mempelai:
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
    <!-- 1. MEMPELAI PRIA (THE GROOM) — PNG KIRI, TEKS KANAN -->
    <!-- ======================================================== -->
    <div class="relative w-full flex flex-col items-end select-none" x-data="{ show: false }"
        x-intersect.half.once="show = true">

        <!-- Typographic Watermark Monogram "R" -->
        {{-- <span
            class="absolute top-0 right-0 text-[10rem] font-abigail text-[#590d22]/[0.035] leading-none select-none pointer-events-none z-0">
            Groom
        </span> --}}

        <!-- Ilustrasi Siluet Groom (Di Kiri / self-start) -->
        <div class="relative w-60 h-auto self-start ml-1 z-10" x-show="show"
            x-transition:enter="transition ease-out duration-1000 delay-200"
            x-transition:enter-start="opacity-0 -translate-x-10 scale-95"
            x-transition:enter-end="opacity-100 translate-x-0 scale-100">

            <!-- Soft Ambient Aura di Belakang Siluet -->
            <div
                class="absolute inset-4 rounded-full bg-gradient-to-br from-[#590d22]/[0.03] to-[#590d22]/[0.08] blur-xl pointer-events-none">
            </div>

            <img src="{{ asset('assets/png/silhouette-rouge/groom.png') }}" alt="Groom Silhouette"
                class="relative z-10 w-full h-full object-contain drop-shadow-[0_12px_28px_rgba(89,13,34,0.12)]">
        </div>

        <!-- Editorial Kicker & Monumental Name (Rata Kanan, Overlapping Ilustrasi) -->
        <div class="-mt-14 mr-2 z-20 text-right" x-show="show"
            x-transition:enter="transition ease-out duration-1000 delay-400"
            x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">

            <!-- Kicker dengan Garis Hairline -->
            <div class="flex items-center justify-end gap-2 mb-1.5">
                <span class="text-[9px] font-poppins text-[#590d22]/60 uppercase tracking-[0.35em] font-light">The
                    Groom</span>
                <span class="h-px w-6 bg-[#590d22]/30"></span>
                <span class="text-[9px] font-poppins font-medium text-[#590d22]/60 uppercase tracking-[0.3em]">01</span>
            </div>

            <!-- Nama Panggilan Monumental Abigail -->
            <h3 class="font-abigail text-5xl text-[#590d22] leading-none tracking-tight drop-shadow-sm">
                {{ $invitation->content['nama_pria'] }}
            </h3>
        </div>

        <!-- Detail Biodata Groom (Line Indented Rata Kanan) -->
        <div class="mt-4 mr-2 text-right border-r-2 border-[#590d22]/25 pr-4 max-w-[280px] z-10" x-show="show"
            x-transition:enter="transition ease-out duration-1000 delay-600"
            x-transition:enter-start="opacity-0 translate-x-6" x-transition:enter-end="opacity-100 translate-x-0">

            <!-- Nama Lengkap & Gelar -->
            <p class="font-poppins text-xs font-semibold uppercase tracking-[0.15em] text-[#590d22] mb-2 leading-snug">
                {{ $invitation->content['nama_pria_lengkap'] }}
            </p>

            <!-- Garis Tipis Mini -->
            <div class="h-px w-8 bg-[#590d22]/20 mb-2.5 ml-auto"></div>

            <!-- Info Orang Tua -->
            <p class="font-poppins text-[9px] text-[#590d22]/55 uppercase tracking-widest font-light mb-0.5">
                {{ $invitation->content['label_ortu_pria'] }}
            </p>
            <p class="font-poppins text-[11px] text-[#590d22]/85 font-medium leading-relaxed">
                {{ $invitation->content['ayah_pria'] }} <br>
                <span class="font-light text-[#590d22]/50">&</span> {{ $invitation->content['ibu_pria'] }}
            </p>

            <!-- Instagram Badge -->
            @if (!empty($invitation->content['instagram_pria']))
                <div class="mt-3.5 flex justify-end">
                    <a href="https://instagram.com/{{ ltrim($invitation->content['instagram_pria'], '@') }}"
                        target="_blank"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full border border-[#590d22]/20 text-[#590d22]/75 text-[9px] font-poppins tracking-wider hover:bg-[#590d22]/5 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                        <span>{{ $invitation->content['instagram_pria'] }}</span>
                    </a>
                </div>
            @endif
        </div>

    </div>

    <!-- ======================================================== -->
    <!-- INTERLUDE CONNECTOR (EDITORIAL SUBTEXT — TANPA GARIS) -->
    <!-- ======================================================== -->
    <div class="relative z-10 my-10 flex flex-col items-center justify-center select-none" x-data="{ show: false }"
        x-intersect.half.once="show = true">
        <p class="font-poppins text-[9px] uppercase tracking-[0.45em] text-[#590d22]/60 font-light" x-show="show"
            x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0">
            Two Souls · One Destiny
        </p>
    </div>

    <!-- ======================================================== -->
    <!-- 2. MEMPELAI WANITA (THE BRIDE) — PNG KANAN, TEKS KIRI -->
    <!-- ======================================================== -->
    <div class="relative w-full flex flex-col items-start mb-6 select-none" x-data="{ show: false }"
        x-intersect.half.once="show = true">

        <!-- Typographic Watermark Monogram "B" -->
        {{-- <span
            class="absolute -top-12 -left-4 text-[11rem] font-abigail text-[#590d22]/[0.035] leading-none select-none pointer-events-none z-0">
            Bride
        </span> --}}

        <!-- Ilustrasi Siluet Bride (Di Kanan / self-end) -->
        <div class="relative w-60 h-auto self-end mr-1 z-10" x-show="show"
            x-transition:enter="transition ease-out duration-1000 delay-200"
            x-transition:enter-start="opacity-0 translate-x-10 scale-95"
            x-transition:enter-end="opacity-100 translate-x-0 scale-100">

            <!-- Soft Ambient Aura di Belakang Siluet -->
            <div
                class="absolute inset-4 rounded-full bg-gradient-to-bl from-[#590d22]/[0.03] to-[#590d22]/[0.08] blur-xl pointer-events-none">
            </div>

            <img src="{{ asset('assets/png/silhouette-rouge/bride.png') }}" alt="Bride Silhouette"
                class="relative z-10 w-full h-full object-contain drop-shadow-[0_12px_28px_rgba(89,13,34,0.12)]">
        </div>

        <!-- Editorial Kicker & Monumental Name (Rata Kiri, Overlapping Ilustrasi) -->
        <div class="-mt-14 ml-2 z-20 text-left" x-show="show"
            x-transition:enter="transition ease-out duration-1000 delay-400"
            x-transition:enter-start="opacity-0 -translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">

            <!-- Kicker dengan Garis Hairline -->
            <div class="flex items-center gap-2 mb-1.5">
                <span
                    class="text-[9px] font-poppins font-medium text-[#590d22]/60 uppercase tracking-[0.3em]">02</span>
                <span class="h-px w-6 bg-[#590d22]/30"></span>
                <span class="text-[9px] font-poppins text-[#590d22]/60 uppercase tracking-[0.35em] font-light">The
                    Bride</span>
            </div>

            <!-- Nama Panggilan Monumental Abigail -->
            <h3 class="font-abigail text-5xl text-[#590d22] leading-none tracking-tight drop-shadow-sm">
                {{ $invitation->content['nama_wanita'] }}
            </h3>
        </div>

        <!-- Detail Biodata Bride (Line Indented Rata Kiri) -->
        <div class="mt-4 ml-2 text-left border-l-2 border-[#590d22]/25 pl-4 max-w-[280px] z-10" x-show="show"
            x-transition:enter="transition ease-out duration-1000 delay-600"
            x-transition:enter-start="opacity-0 -translate-x-6" x-transition:enter-end="opacity-100 translate-x-0">

            <!-- Nama Lengkap & Gelar -->
            <p class="font-poppins text-xs font-semibold uppercase tracking-[0.15em] text-[#590d22] mb-2 leading-snug">
                {{ $invitation->content['nama_wanita_lengkap'] }}
            </p>

            <!-- Garis Tipis Mini -->
            <div class="h-px w-8 bg-[#590d22]/20 mb-2.5"></div>

            <!-- Info Orang Tua -->
            <p class="font-poppins text-[9px] text-[#590d22]/55 uppercase tracking-widest font-light mb-0.5">
                {{ $invitation->content['label_ortu_wanita'] }}
            </p>
            <p class="font-poppins text-[11px] text-[#590d22]/85 font-medium leading-relaxed">
                {{ $invitation->content['ayah_wanita'] }} <br>
                <span class="font-light text-[#590d22]/50">&</span> {{ $invitation->content['ibu_wanita'] }}
            </p>

            <!-- Instagram Badge -->
            @if (!empty($invitation->content['instagram_wanita']))
                <div class="mt-3.5 flex justify-start">
                    <a href="https://instagram.com/{{ ltrim($invitation->content['instagram_wanita'], '@') }}"
                        target="_blank"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full border border-[#590d22]/20 text-[#590d22]/75 text-[9px] font-poppins tracking-wider hover:bg-[#590d22]/5 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                        <span>{{ $invitation->content['instagram_wanita'] }}</span>
                    </a>
                </div>
            @endif
        </div>

    </div>

    <!-- Ornamen Latar Belakang Halus Bawah (Watermark Bunga) -->
    <div class="absolute -bottom-14 -right-14 w-44 pointer-events-none opacity-20 z-0">
        <img src="{{ asset('assets/png/silhouette-rouge/bunga1.png') }}" alt=""
            class="w-full h-auto object-contain">
    </div>

</div>
