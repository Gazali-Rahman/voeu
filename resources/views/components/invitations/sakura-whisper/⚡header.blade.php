<?php

use Livewire\Component;

new class extends Component {
    public $invitation;

    public function mount($invitation)
    {
        $this->invitation = $invitation;
    }
};
?>
@php
    $resepsiDate = \Carbon\Carbon::parse($invitation->content['tanggal_resepsi'] ?? now())->locale('id');
@endphp

<section x-data="{
    show: false,
    petals: Array.from({ length: 14 }, (_, i) => ({
        id: i,
        left: Math.random() * 100,
        size: 7 + Math.random() * 8,
        dur: 8 + Math.random() * 7,
        delay: -(Math.random() * 15),
        opacity: 0.45 + Math.random() * 0.35,
        drift: Math.random() * 110 - 55,
    })),
}" x-init="setTimeout(() => show = true, 120)"
    class="relative w-full h-dvh bg-[#fbf7f5] text-[#3f2b33] font-poppins overflow-hidden flex flex-col justify-center gap-4 px-6 py-4">


    <img src="{{ asset('assets/png/sakura-whisper/pohon.png') }}" alt=""
        class="absolute -bottom-20 -left-14 w-full -scale-x-100 opacity-[0.12] mix-blend-multiply pointer-events-none select-none z-0">

    <!-- Ornamen Ranting Sakura (Kiri Atas - Mirror dari halaman cover) -->
    <img src="{{ asset('assets/png/sakura-whisper/ranting.png') }}" alt=""
        class="absolute top-0 left-0 w-[36%] z-20 pointer-events-none select-none">

    <!-- Ornamen Lentera Sakura (Kanan Atas) dengan Efek Cahaya Kedip -->
    <div class="absolute -top-1 right-[2%] w-[24%] z-20 pointer-events-none select-none sakura-hdr-lentera-wrap">
        <span class="sakura-hdr-lentera-aura absolute top-[43%] left-[16%] w-[68%] h-[42%] rounded-full blur-md"></span>
        <img src="{{ asset('assets/png/sakura-whisper/lentera.png') }}" alt=""
            class="relative z-10 w-full h-auto sakura-hdr-lentera-img">
        <span
            class="sakura-hdr-lentera-core absolute top-[50%] left-[35%] w-[28%] h-[22%] rounded-full blur-[5px] z-20 mix-blend-screen"></span>
        <span class="sakura-hdr-lentera-sparkle absolute top-[46%] left-[16%] w-1.5 h-1.5 z-20"
            style="animation-duration: 2.3s; animation-delay: 0s;"></span>
        <span class="sakura-hdr-lentera-sparkle absolute top-[62%] right-[14%] w-1 h-1 z-20"
            style="animation-duration: 2.9s; animation-delay: -0.9s;"></span>
        <span class="sakura-hdr-lentera-sparkle absolute top-[74%] left-[24%] w-1 h-1 z-20"
            style="animation-duration: 3.3s; animation-delay: -1.7s;"></span>
        <span class="sakura-hdr-lentera-sparkle absolute top-[36%] right-[20%] w-1.5 h-1.5 z-20"
            style="animation-duration: 2.6s; animation-delay: -1.2s;"></span>
    </div>

    <!-- 14 Kelopak Sakura Jatuh Lembut -->
    <template x-for="p in petals" :key="p.id">
        <span class="sakura-hdr-kelopak z-30"
            :style="`left:${p.left}%;width:${p.size}px;height:${p.size * 1.25}px;opacity:${p.opacity};animation-duration:${p.dur}s;animation-delay:${p.delay}s;--x:${p.drift}px`"></span>
    </template>

    <!-- 1. UPPER-CENTER: OVAL/CAPSULE PORTRAIT DENGAN TEKS VERTIKAL JEPANG -->
    <div x-show="show" x-transition:enter="transition ease-out duration-1000"
        x-transition:enter-start="opacity-0 scale-95 translate-y-3"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        class="relative z-10 shrink-0 flex items-center justify-center w-full pt-4">
        <div class="relative flex items-center justify-center gap-4 sm:gap-5 w-full">

            <!-- Teks Vertikal Kiri -->
            <div class="flex flex-col items-center gap-2.5 select-none shrink-0">
                <span class="w-px h-7 bg-[#b84a66]/35"></span>
                <span
                    class="[writing-mode:vertical-rl] rotate-180 text-[0.54rem] font-medium tracking-[0.38em] uppercase text-[#b84a66]/80">
                    The Wedding Of
                </span>
            </div>

            <!-- Foto Oval / Kapsul Ramping -->
            <div class="relative h-[42dvh] max-h-[300px] min-h-[205px] aspect-[2/3] shrink-0">
                <div class="absolute -inset-2 rounded-full border border-[#b84a66]/25 pointer-events-none"></div>
                <div
                    class="relative w-full h-full rounded-full overflow-hidden shadow-[0_18px_40px_rgba(63,43,51,0.12)] bg-gradient-to-b from-[#f4cfd6] via-[#eee4e6] to-[#d5e2e7]">
                    <img src="{{ $invitation->getPhoto('c2') }}" alt=""
                        class="w-full h-full object-cover object-center">
                </div>
            </div>

            <!-- Tanggal Vertikal Kanan -->
            <div class="flex flex-col items-center gap-2.5 select-none shrink-0">
                <span
                    class="[writing-mode:vertical-rl] text-[0.56rem] font-medium tracking-[0.36em] uppercase text-[#3f2b33]/70">
                    {{ $resepsiDate->format('d · m · Y') }}
                </span>
                <span class="w-px h-7 bg-[#3f2b33]/25"></span>
            </div>

        </div>
    </div>

    <!-- 2. MIDDLE: NAMA MEMPELAI RATA KIRI & KANAN & TANGGAL -->
    <div x-show="show" x-transition:enter="transition ease-out duration-700 delay-200"
        x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
        class="relative z-10 shrink-0 mt-8 flex flex-col items-center text-center w-full">
        <div class="w-full max-w-[300px] flex flex-col px-2">
            <h1
                class="self-start text-left font-abigail text-[2.35rem] sm:text-[2.75rem] leading-[0.88] text-[#3f2b33] tracking-wide">
                {{ $invitation->content['nama_pria'] ?? '' }}
            </h1>
            <div class="flex items-center justify-center gap-3 my-0.5 w-full">
                <span class="h-px flex-1 bg-[#b84a66]/25"></span>
                <span class="font-abigail text-lg text-[#b84a66] leading-none">&amp;</span>
                <span class="h-px flex-1 bg-[#b84a66]/25"></span>
            </div>
            <h1
                class="self-end text-right font-abigail text-[2.35rem] sm:text-[2.75rem] leading-[0.88] text-[#3f2b33] tracking-wide">
                {{ $invitation->content['nama_wanita'] ?? '' }}
            </h1>
        </div>
        <p class="mt-2 text-[0.6rem] font-medium tracking-[0.3em] uppercase text-[#3f2b33]/70">
            {{ $resepsiDate->isoFormat('dddd, D MMMM YYYY') }}
        </p>
    </div>

    <!-- 3. BOTTOM: COUNTDOWN BORDERLESS MINIMALIS & SCROLL CUE -->
    <div x-show="show" x-transition:enter="transition ease-out duration-700 delay-400"
        x-transition:enter-start="opacity-0 translate-y-5" x-transition:enter-end="opacity-100 translate-y-0"
        class="relative z-10 shrink-0 w-full flex flex-col items-center">

        <span class="w-10 h-px bg-[#b84a66]/30 mb-2.5"></span>

        <div x-data="{
            targetDate: new Date('{{ $resepsiDate->toIso8601String() }}').getTime(),
            days: '00',
            hours: '00',
            mins: '00',
            secs: '00',
            timer: null,
            updateCountdown() {
                const distance = this.targetDate - new Date().getTime();
                if (distance > 0) {
                    this.days = String(Math.floor(distance / (1000 * 60 * 60 * 24))).padStart(2, '0');
                    this.hours = String(Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))).padStart(2, '0');
                    this.mins = String(Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
                    this.secs = String(Math.floor((distance % (1000 * 60)) / 1000)).padStart(2, '0');
                } else {
                    this.days = '00';
                    this.hours = '00';
                    this.mins = '00';
                    this.secs = '00';
                }
            },
            destroy() {
                if (this.timer) clearInterval(this.timer);
            }
        }" x-init="updateCountdown();
        timer = setInterval(() => updateCountdown(), 1000)" class="flex items-center justify-center gap-4 sm:gap-5">

            <div class="flex flex-col items-center">
                <span x-text="days"
                    class="font-abigail text-[1.75rem] sm:text-3xl leading-none text-[#3f2b33]">00</span>
                <span class="text-[0.52rem] font-medium uppercase tracking-[0.22em] text-[#3f2b33]/55 mt-1">Hari</span>
            </div>

            <span class="h-5 w-px bg-[#3f2b33]/15"></span>

            <div class="flex flex-col items-center">
                <span x-text="hours"
                    class="font-abigail text-[1.75rem] sm:text-3xl leading-none text-[#3f2b33]">00</span>
                <span class="text-[0.52rem] font-medium uppercase tracking-[0.22em] text-[#3f2b33]/55 mt-1">Jam</span>
            </div>

            <span class="h-5 w-px bg-[#3f2b33]/15"></span>

            <div class="flex flex-col items-center">
                <span x-text="mins"
                    class="font-abigail text-[1.75rem] sm:text-3xl leading-none text-[#3f2b33]">00</span>
                <span class="text-[0.52rem] font-medium uppercase tracking-[0.22em] text-[#3f2b33]/55 mt-1">Menit</span>
            </div>

            <span class="h-5 w-px bg-[#3f2b33]/15"></span>

            <div class="flex flex-col items-center">
                <span x-text="secs"
                    class="font-abigail text-[1.75rem] sm:text-3xl leading-none text-[#b84a66]">00</span>
                <span class="text-[0.52rem] font-medium uppercase tracking-[0.22em] text-[#3f2b33]/55 mt-1">Detik</span>
            </div>
        </div>
    </div>

    <style>
        .sakura-hdr-kelopak {
            position: absolute;
            top: -24px;
            pointer-events: none;
            border-radius: 100% 0 100% 30%;
            background: linear-gradient(135deg, #fbd5de, #ee8fa8);
            animation: sakura-hdr-jatuh linear infinite;
        }

        @keyframes sakura-hdr-jatuh {
            to {
                translate: var(--x) 110vh;
                rotate: 1 .6 .8 720deg;
            }
        }

        .sakura-hdr-lentera-wrap {
            transform-origin: 49% 0%;
            animation: sakura-hdr-lentera-sway 6.5s ease-in-out infinite;
        }

        .sakura-hdr-lentera-aura {
            background: radial-gradient(circle, rgba(255, 232, 204, 0.92) 0%, rgba(255, 168, 198, 0.55) 48%, rgba(255, 168, 198, 0) 76%);
            animation: sakura-hdr-lentera-flicker 3.6s ease-in-out infinite;
        }

        .sakura-hdr-lentera-core {
            background: radial-gradient(circle, rgba(255, 252, 235, 0.95) 0%, rgba(255, 204, 218, 0.5) 55%, transparent 80%);
            animation: sakura-hdr-lentera-core-flicker 2.4s ease-in-out infinite;
        }

        .sakura-hdr-lentera-img {
            animation: sakura-hdr-lentera-glow 3.6s ease-in-out infinite;
        }

        .sakura-hdr-lentera-sparkle {
            border-radius: 9999px;
            background: #fff9eb;
            box-shadow: 0 0 8px 2px rgba(255, 196, 214, 0.95), 0 0 14px 3px rgba(255, 224, 186, 0.65);
            animation: sakura-hdr-sparkle ease-in-out infinite;
        }

        @keyframes sakura-hdr-lentera-sway {

            0%,
            100% {
                transform: rotate(-1.4deg);
            }

            50% {
                transform: rotate(1.4deg);
            }
        }

        @keyframes sakura-hdr-lentera-flicker {
            0% {
                opacity: 0.68;
                transform: scale(0.95);
            }

            18% {
                opacity: 0.96;
                transform: scale(1.07);
            }

            34% {
                opacity: 0.58;
                transform: scale(0.92);
            }

            52% {
                opacity: 1;
                transform: scale(1.1);
            }

            68% {
                opacity: 0.5;
                transform: scale(0.94);
            }

            85% {
                opacity: 0.9;
                transform: scale(1.04);
            }

            100% {
                opacity: 0.68;
                transform: scale(0.95);
            }
        }

        @keyframes sakura-hdr-lentera-core-flicker {
            0% {
                opacity: 0.55;
                transform: scale(0.9);
            }

            22% {
                opacity: 1;
                transform: scale(1.1);
            }

            45% {
                opacity: 0.45;
                transform: scale(0.88);
            }

            65% {
                opacity: 0.92;
                transform: scale(1.12);
            }

            82% {
                opacity: 0.6;
                transform: scale(0.95);
            }

            100% {
                opacity: 0.55;
                transform: scale(0.9);
            }
        }

        @keyframes sakura-hdr-lentera-glow {

            0%,
            100% {
                filter: drop-shadow(0 0 8px rgba(255, 185, 205, 0.45));
            }

            35% {
                filter: drop-shadow(0 0 16px rgba(255, 212, 185, 0.85));
            }

            65% {
                filter: drop-shadow(0 0 10px rgba(255, 175, 200, 0.55));
            }
        }

        @keyframes sakura-hdr-sparkle {

            0%,
            100% {
                opacity: 0.15;
                transform: scale(0.5);
            }

            45% {
                opacity: 1;
                transform: scale(1.25);
            }

            70% {
                opacity: 0.35;
                transform: scale(0.75);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sakura-hdr-kelopak {
                display: none;
            }

            .sakura-hdr-lentera-wrap,
            .sakura-hdr-lentera-aura,
            .sakura-hdr-lentera-core,
            .sakura-hdr-lentera-img,
            .sakura-hdr-lentera-sparkle {
                animation: none;
            }
        }
    </style>
</section>
