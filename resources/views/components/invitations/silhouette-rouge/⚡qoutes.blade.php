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

<div x-data="{ show: false }" x-intersect.half.once="show = true"
    class="relative w-full bg-[#fffcf2] text-[#590d22] py-20 px-6 flex flex-col items-center justify-center text-center overflow-hidden">

    <!-- Ornamen Garis Penghubung Atas -->
    <div class="mb-8" x-show="show" x-transition:enter="transition ease-out duration-1000"
        x-transition:enter-start="opacity-0 scale-y-0" x-transition:enter-end="opacity-100 scale-y-100">
        <div class="w-px h-14 bg-linear-to-b from-transparent via-[#590d22]/25 to-[#590d22]/40 mx-auto"></div>
    </div>

    <!-- Watermark Kutipan Artistik di Latar Belakang -->
    <span
        class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-[14rem] font-serif leading-none text-[#590d22]/3 select-none pointer-events-none z-0"
        x-show="show" x-transition:enter="transition ease-out duration-1500"
        x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
        “
    </span>

    <!-- Konten Utama Quotes -->
    <div class="relative z-10 flex flex-col items-center max-w-sm w-full">

        <!-- Ornamen Bunga Burgundy Tunggal (Bunga2) -->
        <div class="mb-5 flex justify-center select-none" x-show="show"
            x-transition:enter="transition ease-out duration-1000 delay-200"
            x-transition:enter-start="opacity-0 scale-90 -translate-y-3"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0">
            <img src="{{ asset('assets/png/silhouette-rouge/bunga2.png') }}" alt="Floral Ornament"
                class="w-11 h-auto object-contain opacity-85 drop-shadow-[0_4px_12px_rgba(89,13,34,0.12)]">
        </div>

        <!-- Judul Kicker -->
        <p class="text-[9px] font-poppins text-[#590d22]/60 uppercase tracking-[0.45em] mb-6 font-light select-none"
            x-show="show" x-transition:enter="transition ease-out duration-700 delay-350"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            The Holy Matrimony
        </p>

        <!-- Kutipan Ayat Suci (QS. Ar-Rum: 21) -->
        <blockquote
            class="text-[11px] font-poppins text-[#590d22]/85 font-light leading-relaxed tracking-wider italic text-center px-4 max-w-xs mx-auto select-none"
            x-show="show" x-transition:enter="transition ease-out duration-800 delay-500"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
            "Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu
            sendiri,
            agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.
            Sungguh, pada yang demikian itu benar-benar terdapat tanda-tanda bagi kaum yang berpikir."
        </blockquote>

        <!-- Pembatas Ornamen Minimalis -->
        <div class="flex items-center gap-3 my-6 w-36 justify-center" x-show="show"
            x-transition:enter="transition ease-out duration-700 delay-650"
            x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
            <div class="h-px flex-1 bg-linear-to-r from-transparent to-[#590d22]/25"></div>
            <div class="w-1.5 h-1.5 rotate-45 bg-[#590d22]/40"></div>
            <div class="h-px flex-1 bg-linear-to-l from-transparent to-[#590d22]/25"></div>
        </div>

        <!-- Sumber Surat: Ar-Rum: 21 -->
        <div class="flex flex-col items-center select-none" x-show="show"
            x-transition:enter="transition ease-out duration-700 delay-800"
            x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0">
            <h3 class="font-abigail text-2xl text-[#590d22] leading-none tracking-wide">
                QS. Ar-Rum
            </h3>
            <p class="font-poppins text-[9px] uppercase tracking-[0.45em] text-[#590d22]/50 font-light mt-1.5">
                Ayat 21
            </p>
        </div>

        <!-- Ornamen Garis Penghubung Bawah ke Section Berikutnya -->
        <div class="w-px h-14 bg-linear-to-b from-[#590d22]/40 via-[#590d22]/20 to-transparent mx-auto mt-10"
            x-show="show" x-transition:enter="transition ease-out duration-1000 delay-950"
            x-transition:enter-start="opacity-0 scale-y-0" x-transition:enter-end="opacity-100 scale-y-100"></div>

    </div>

</div>
