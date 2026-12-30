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

<section x-data="{ show: false }" x-intersect.once="show = true"
    class="relative w-full bg-[#fbf7f5] text-[#3f2b33] font-poppins py-20 px-7 overflow-hidden">

    <!-- Siluet Pohon Sakura Halus (Pojok Kanan Bawah) -->
    <img src="{{ asset('assets/png/sakura-whisper/pohon.png') }}" alt=""
        class="absolute -bottom-8 -right-20 w-[62%] opacity-[0.07] mix-blend-multiply pointer-events-none select-none z-0">

    <!-- Watermark Angka Editorial "21" -->
    <span x-show="show" x-transition:enter="transition ease-out duration-1000"
        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        class="absolute top-12 right-5 font-abigail text-[8.5rem] leading-none text-[#e98ba4]/18 select-none pointer-events-none z-0">
        21
    </span>

    <div class="relative z-10 w-full">

        <!-- 1. TOP MAGAZINE INDEX BAR -->
        <div x-show="show" x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            class="flex items-center gap-3 mb-9 select-none">
            <span class="text-[0.55rem] font-semibold tracking-[0.38em] uppercase text-[#b84a66] shrink-0">
                01 — Verse
            </span>
            <span class="h-px flex-1 bg-[#3f2b33]/15"></span>
            <span class="text-[0.54rem] font-medium tracking-[0.3em] uppercase text-[#3f2b33]/45 shrink-0">
                Ar-Rum · 21
            </span>
        </div>

        <!-- 2. HERO EDITORIAL DISPLAY HEADLINE -->
        <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-150"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            class="flex flex-col w-full mb-8 select-none">
            <h2 class="self-start font-abigail text-[3.2rem] sm:text-[3.5rem] leading-[0.86] text-[#3f2b33] tracking-tight">
                Tenteram
            </h2>
            <h2 class="self-end font-abigail text-[2.45rem] sm:text-[2.7rem] leading-[0.95] text-[#3f2b33] tracking-tight mt-1">
                <span class="text-[#b84a66] text-[0.85em] mr-1">&amp;</span>Kasih Sayang
            </h2>
        </div>

        <!-- 3. ASYMMETRIC 2-COLUMN VERSE BLOCK -->
        <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-300"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            class="grid grid-cols-[auto_1fr] gap-5 items-stretch">

            <!-- Left Vertical Rail -->
            <div class="flex flex-col items-center select-none pt-1">
                <span
                    class="[writing-mode:vertical-rl] rotate-180 text-[0.5rem] font-medium tracking-[0.38em] uppercase text-[#b84a66]/75 mb-3">
                    QS. Ar-Rum
                </span>
                <span class="w-px flex-1 bg-gradient-to-b from-[#b84a66]/55 via-[#b84a66]/20 to-transparent"></span>
            </div>

            <!-- Right Editorial Prose with Drop-Cap -->
            <div class="text-left">
                <blockquote class="text-[0.78rem] font-light leading-[1.95] tracking-[0.015em] text-[#3f2b33]/85">
                    <span
                        class="float-left font-abigail text-[3.35rem] leading-[0.76] pr-2.5 pt-1 text-[#b84a66] select-none">D</span>an di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang. Sungguh, pada yang demikian itu benar-benar terdapat tanda-tanda bagi kaum yang berpikir.
                </blockquote>
            </div>
        </div>

        <!-- 4. BOTTOM TYPOGRAPHIC SIGNATURE RULE -->
        <div x-show="show" x-transition:enter="transition ease-out duration-700 delay-500"
            x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            class="mt-9 pt-4 border-t border-[#3f2b33]/12 flex items-baseline justify-between select-none">
            <span class="text-[0.52rem] font-medium tracking-[0.36em] uppercase text-[#3f2b33]/45">
                The Holy Matrimony
            </span>
            <div class="flex items-baseline gap-1.5">
                <span class="font-abigail text-2xl leading-none text-[#3f2b33]">QS. Ar-Rum</span>
                <span class="text-[0.6rem] font-semibold tracking-[0.22em] text-[#b84a66]">· 21</span>
            </div>
        </div>

    </div>
</section>
