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
    $akadDate = \Carbon\Carbon::parse($invitation->content['tanggal_akad'] ?? now())->locale('id');
    $resepsiDate = \Carbon\Carbon::parse($invitation->content['tanggal_resepsi'] ?? now())->locale('id');
@endphp

<section class="relative w-full bg-[#fbf7f5] text-[#3f2b33] font-poppins py-16 px-7 overflow-hidden">

    <!-- Siluet Pohon Sakura Halus (Pojok Kiri Bawah) -->
    <img src="{{ asset('assets/png/sakura-whisper/pohon.png') }}" alt=""
        class="absolute -bottom-8 -left-24 w-[62%] -scale-x-100 opacity-[0.07] mix-blend-multiply pointer-events-none select-none z-0">

    <!-- 1. SECTION EDITORIAL HEADER -->
    <div x-data="{ show: false }" x-intersect.once="show = true" class="relative z-10 mb-10">
        <div x-show="show" x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            class="flex items-center gap-3 mb-7 select-none">
            <span class="text-[0.55rem] font-semibold tracking-[0.38em] uppercase text-[#b84a66] shrink-0">
                03 — Event
            </span>
            <span class="h-px flex-1 bg-[#3f2b33]/15"></span>
            <span class="text-[0.54rem] font-medium tracking-[0.3em] uppercase text-[#3f2b33]/45 shrink-0">
                Save The Date
            </span>
        </div>

        <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-150"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            class="text-left">
            <h2 class="font-abigail text-[2.85rem] leading-[0.92] text-[#3f2b33] tracking-tight select-none">
                Waktu <span class="text-[#b84a66] text-[0.85em]">&amp;</span> Tempat
            </h2>
        </div>
    </div>

    <!-- 2. UNIFIED DEEP-PLUM (YOZAKURA) EVENT CARD -->
    <div class="relative z-10 w-full">
        <!-- Offset Decorative Hairline Border -->
        <div class="absolute -inset-2 rounded-[28px] border border-[#b84a66]/25 pointer-events-none"></div>

        <!-- Card Body -->
        <div x-data="{
            petals: Array.from({ length: 16 }, (_, i) => ({
                id: i,
                left: Math.random() * 100,
                size: 6 + Math.random() * 7,
                dur: 7 + Math.random() * 7,
                delay: -(Math.random() * 14),
                opacity: 0.35 + Math.random() * 0.45,
                drift: Math.random() * 100 - 50,
            })),
        }"
            class="relative w-full bg-[#3f2b33] text-[#fbf7f5] rounded-3xl px-6 py-8 shadow-[0_20px_50px_-15px_rgba(63,43,51,0.35)] overflow-hidden flex flex-col gap-7">

            <!-- Atmospheric Accents Inside Card -->
            <span
                class="absolute -top-12 -right-12 w-44 h-44 rounded-full bg-[#e98ba4]/15 blur-2xl pointer-events-none z-0"></span>
            <span
                class="absolute -bottom-12 -left-12 w-44 h-44 rounded-full bg-[#b84a66]/20 blur-2xl pointer-events-none z-0"></span>
            <img src="{{ asset('assets/png/sakura-whisper/ranting.png') }}" alt=""
                class="absolute -top-2 -right-2 w-36 -scale-x-100 opacity-30 pointer-events-none select-none z-0">
            <img src="{{ asset('assets/png/sakura-whisper/pohon.png') }}" alt=""
                class="absolute -bottom-20 -left-4 w-70  opacity-20 pointer-events-none select-none z-0">

            <!-- Kelopak Sakura Jatuh di Dalam Kartu -->
            <template x-for="p in petals" :key="p.id">
                <span class="sakura-acara-kelopak z-[5]"
                    :style="`left:${p.left}%;width:${p.size}px;height:${p.size * 1.25}px;opacity:${p.opacity};animation-duration:${p.dur}s;animation-delay:${p.delay}s;--x:${p.drift}px`"></span>
            </template>

            <!-- EVENT 01 — AKAD NIKAH (RATA KIRI) -->
            <div x-data="{ show: false }" x-intersect.once="show = true"
                class="relative z-10 flex flex-col items-start text-left">

                <p x-show="show" x-transition:enter="transition ease-out duration-700"
                    x-transition:enter-start="opacity-0 -translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    class="text-[0.55rem] font-medium tracking-[0.34em] uppercase text-[#e98ba4] mb-1.5 select-none">
                    01 · The Holy Vows
                </p>

                <h3 x-show="show" x-transition:enter="transition ease-out duration-700 delay-100"
                    x-transition:enter-start="opacity-0 -translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    class="font-abigail text-[2.35rem] leading-none text-[#fbf7f5] mb-4 select-none">
                    Akad Nikah
                </h3>

                <!-- Monumental Date Block -->
                <div x-show="show" x-transition:enter="transition ease-out duration-700 delay-200"
                    x-transition:enter-start="opacity-0 -translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0" class="flex items-baseline gap-3 mb-3.5">
                    <span class="font-abigail text-[3.75rem] leading-none text-[#fbd5de]">
                        {{ $akadDate->format('d') }}
                    </span>
                    <div class="flex flex-col">
                        <span class="text-[0.6rem] uppercase tracking-[0.3em] text-[#fbf7f5]/65">
                            {{ $akadDate->isoFormat('dddd') }}
                        </span>
                        <span class="text-[0.72rem] font-semibold uppercase tracking-[0.2em] text-[#fbf7f5] mt-0.5">
                            {{ $akadDate->isoFormat('MMMM YYYY') }}
                        </span>
                    </div>
                </div>

                <!-- Time Pill -->
                <div x-show="show" x-transition:enter="transition ease-out duration-700 delay-300"
                    x-transition:enter-start="opacity-0 -translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-[#e98ba4]/25 text-[#fbf7f5] text-[0.65rem] font-medium tracking-wider mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-[#fbd5de]" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Pukul {{ $akadDate->format('H:i') }} WIB – Selesai</span>
                </div>

                <!-- Venue & Address -->
                <div x-show="show" x-transition:enter="transition ease-out duration-700 delay-400"
                    x-transition:enter-start="opacity-0 -translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    class="border-l border-[#e98ba4]/40 pl-4 max-w-[290px]">
                    <p class="text-[0.78rem] font-semibold text-[#fbf7f5] leading-snug mb-1">
                        {{ $invitation->content['tempat_akad'] ?? '' }}
                    </p>
                    <p class="text-[0.68rem] font-light text-[#fbf7f5]/75 leading-relaxed">
                        {{ $invitation->content['alamat_akad'] ?? '' }}
                    </p>
                </div>
            </div>

            <!-- CENTER HAIRLINE DIVIDER -->
            <div class="relative z-10 flex items-center justify-center gap-3 my-1 select-none">
                <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#e98ba4]/45"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-[#fbd5de]"></span>
                <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#e98ba4]/45"></span>
            </div>

            <!-- EVENT 02 — RESEPSI (RATA KANAN) -->
            <div x-data="{ show: false }" x-intersect.once="show = true"
                class="relative z-10 flex flex-col items-end text-right">

                <p x-show="show" x-transition:enter="transition ease-out duration-700"
                    x-transition:enter-start="opacity-0 translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    class="text-[0.55rem] font-medium tracking-[0.34em] uppercase text-[#e98ba4] mb-1.5 select-none">
                    02 · The Celebration
                </p>

                <h3 x-show="show" x-transition:enter="transition ease-out duration-700 delay-100"
                    x-transition:enter-start="opacity-0 translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    class="font-abigail text-[2.35rem] leading-none text-[#fbf7f5] mb-4 select-none">
                    Resepsi
                </h3>

                <!-- Monumental Date Block -->
                <div x-show="show" x-transition:enter="transition ease-out duration-700 delay-200"
                    x-transition:enter-start="opacity-0 translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    class="flex items-baseline justify-end gap-3 mb-3.5">
                    <div class="flex flex-col text-right">
                        <span class="text-[0.6rem] uppercase tracking-[0.3em] text-[#fbf7f5]/65">
                            {{ $resepsiDate->isoFormat('dddd') }}
                        </span>
                        <span class="text-[0.72rem] font-semibold uppercase tracking-[0.2em] text-[#fbf7f5] mt-0.5">
                            {{ $resepsiDate->isoFormat('MMMM YYYY') }}
                        </span>
                    </div>
                    <span class="font-abigail text-[3.75rem] leading-none text-[#fbd5de]">
                        {{ $resepsiDate->format('d') }}
                    </span>
                </div>

                <!-- Time Pill -->
                <div x-show="show" x-transition:enter="transition ease-out duration-700 delay-300"
                    x-transition:enter-start="opacity-0 translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-[#e98ba4]/25 text-[#fbf7f5] text-[0.65rem] font-medium tracking-wider mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-[#fbd5de]" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Pukul {{ $resepsiDate->format('H:i') }} WIB – Selesai</span>
                </div>

                <!-- Venue & Address -->
                <div x-show="show" x-transition:enter="transition ease-out duration-700 delay-400"
                    x-transition:enter-start="opacity-0 translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    class="border-r border-[#e98ba4]/40 pr-4 max-w-[290px] text-right">
                    <p class="text-[0.78rem] font-semibold text-[#fbf7f5] leading-snug mb-1">
                        {{ $invitation->content['tempat_resepsi'] ?? '' }}
                    </p>
                    <p class="text-[0.68rem] font-light text-[#fbf7f5]/75 leading-relaxed">
                        {{ $invitation->content['alamat_resepsi'] ?? '' }}
                    </p>
                </div>
            </div>

        </div>
    </div>

    <!-- 3. GOOGLE MAPS BUTTON -->
    @if (!empty($invitation->content['maps']))
        <div x-data="{ show: false }" x-intersect.once="show = true" class="relative z-10 mt-6 w-full">
            <a href="{{ $invitation->content['maps'] }}" target="_blank" rel="noopener noreferrer" x-show="show"
                x-transition:enter="transition ease-out duration-700 delay-200"
                x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
                class="w-full inline-flex items-center justify-center gap-2.5 rounded-full bg-[#3f2b33] text-[#fbf7f5] py-3.5 px-6 text-[0.75rem] font-medium tracking-[0.18em] uppercase shadow-[0_10px_25px_rgba(63,43,51,0.18)] hover:bg-[#523842] active:scale-[0.98] transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#fbd5de]" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>Petunjuk Lokasi</span>
            </a>
        </div>
    @endif

    <style>
        .sakura-acara-kelopak {
            position: absolute;
            top: -20px;
            pointer-events: none;
            border-radius: 100% 0 100% 30%;
            background: linear-gradient(135deg, #ffe2ea, #e98ba4);
            box-shadow: 0 0 6px rgba(251, 213, 222, 0.35);
            animation: sakura-acara-jatuh linear infinite;
        }

        @keyframes sakura-acara-jatuh {
            to {
                translate: var(--x) 780px;
                rotate: 1 .6 .8 720deg;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sakura-acara-kelopak {
                display: none;
            }
        }
    </style>

</section>
