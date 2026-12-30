<?php

use Livewire\Component;

new class extends Component {
    public $invitation;
    public $gifts = [];

    public function mount($invitation = null)
    {
        $this->invitation = $invitation;
        $this->gifts = $this->invitation->content['gifts'] ?? [];
    }
};
?>

<section class="relative w-full bg-[#fbf7f5] text-[#3f2b33] font-poppins py-16 px-7 overflow-hidden">

    <!-- Siluet Pohon Sakura Halus (Bawah Kiri & Kanan) -->
    <img src="{{ asset('assets/png/sakura-whisper/pohon.png') }}" alt=""
        class="absolute -bottom-8 -left-20 w-[56%] -scale-x-100 opacity-[0.07] mix-blend-multiply pointer-events-none select-none z-0">
    <img src="{{ asset('assets/png/sakura-whisper/pohon.png') }}" alt=""
        class="absolute -bottom-8 -right-20 w-[56%] opacity-[0.07] mix-blend-multiply pointer-events-none select-none z-0">

    <!-- 1. SECTION EDITORIAL HEADER -->
    <div x-data="{ show: false }" x-intersect.once="show = true" class="relative z-10 mb-10">
        <div x-show="show" x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            class="flex items-center gap-3 mb-7 select-none">
            <span class="text-[0.55rem] font-semibold tracking-[0.38em] uppercase text-[#b84a66] shrink-0">
                07 — Gift
            </span>
            <span class="h-px flex-1 bg-[#3f2b33]/15"></span>
            <span class="text-[0.54rem] font-medium tracking-[0.3em] uppercase text-[#3f2b33]/45 shrink-0">
                Digital Envelope
            </span>
        </div>

        <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-150"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            class="text-left">
            <h2 class="font-abigail text-[2.85rem] leading-[0.92] text-[#3f2b33] tracking-tight select-none">
                Wedding <span class="text-[#b84a66]">Gift</span>
            </h2>
            <p class="text-[0.72rem] font-light italic text-[#3f2b33]/65 mt-2 leading-relaxed">
                Doa restu Anda merupakan karunia terindah bagi kami. Namun jika memberi adalah ungkapan tanda kasih,
                Anda dapat menyampaikannya melalui amplop digital di bawah ini:
            </p>
        </div>
    </div>

    <!-- 2. DIGITAL ENVELOPE CARDS -->
    <div x-data="{ show: false }" x-intersect.once="show = true" class="relative z-10 w-full flex flex-col gap-6">
        @forelse ($gifts as $index => $gift)
            <div x-show="show" x-transition:enter="transition ease-out duration-800"
                x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                x-data="{ copied: false, accountNumber: @js($gift['account_number'] ?? '') }" class="relative w-full">

                <!-- Offset Hairline Border -->
                <div class="absolute -inset-2 rounded-[26px] border border-[#b84a66]/20 pointer-events-none"></div>

                <!-- Card Surface -->
                <div
                    class="relative overflow-hidden bg-white/80 backdrop-blur-sm border border-[#b84a66]/15 rounded-2xl p-6 shadow-[0_12px_32px_rgba(63,43,51,0.06)]">

                    <!-- Ranting Watermark Inside Top-Right -->
                    <img src="{{ asset('assets/png/sakura-whisper/ranting.png') }}" alt=""
                        class="absolute -top-3 -right-4 w-28 -scale-x-100 opacity-20 pointer-events-none select-none z-0">

                    <div class="relative z-10 flex flex-col">
                        <!-- Top Row: Bank Pill & Icon -->
                        <div class="flex items-center justify-between mb-5">
                            <span
                                class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#3f2b33] text-[#fbf7f5] text-[0.62rem] font-semibold uppercase tracking-[0.2em]">
                                {{ $gift['bank_name'] ?? 'Bank Transfer' }}
                            </span>
                            <svg class="w-5 h-5 text-[#b84a66]/65" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>

                        <!-- Account Number & Owner -->
                        <div class="mb-5">
                            <p class="text-[0.55rem] font-semibold tracking-[0.28em] uppercase text-[#b84a66]/80 mb-1">
                                Nomor Rekening
                            </p>
                            <p class="font-mono text-xl sm:text-2xl font-semibold tracking-[0.14em] text-[#3f2b33] select-all">
                                {{ $gift['account_number'] ?? '-' }}
                            </p>
                            <p class="text-xs font-medium text-[#3f2b33]/75 mt-1.5">
                                a.n {{ $gift['account_name'] ?? '-' }}
                            </p>
                        </div>

                        <!-- Copy Button -->
                        <button type="button"
                            @click="if (accountNumber) { navigator.clipboard.writeText(accountNumber); copied = true; setTimeout(() => copied = false, 2500); }"
                            class="w-full py-3 rounded-full text-[0.7rem] font-medium tracking-[0.18em] uppercase transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer active:scale-[0.98]"
                            :class="copied
                                ? 'bg-[#b84a66] text-[#fbf7f5] shadow-[0_6px_18px_rgba(184,74,102,0.28)]'
                                : 'bg-[#3f2b33] text-[#fbf7f5] hover:bg-[#523842] shadow-[0_6px_18px_rgba(63,43,51,0.16)]'">

                            <template x-if="!copied">
                                <span class="inline-flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                    Salin No. Rekening
                                </span>
                            </template>

                            <template x-if="copied">
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    Tersalin ke Clipboard
                                </span>
                            </template>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white/60 border border-[#b84a66]/15 rounded-2xl py-8 px-5 text-center">
                <p class="text-xs font-light italic text-[#3f2b33]/55">
                    Fitur amplop digital saat ini belum diaktifkan.
                </p>
            </div>
        @endforelse
    </div>

    <!-- 3. POETIC CLOSING THANK YOU FINALE -->
    <div x-data="{ show: false }" x-intersect.once="show = true"
        class="relative z-10 mt-16 pt-10 border-t border-[#3f2b33]/12 flex flex-col items-center text-center select-none">

        <div x-show="show" x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 scale-y-0" x-transition:enter-end="opacity-100 scale-y-100"
            class="w-px h-10 bg-gradient-to-b from-transparent to-[#b84a66]/45 origin-top mb-5">
        </div>

        <p x-show="show" x-transition:enter="transition ease-out duration-700 delay-150"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            class="text-[0.55rem] font-semibold tracking-[0.4em] indent-[0.4em] uppercase text-[#b84a66] mb-3">
            With Love &amp; Gratitude
        </p>

        <h3 x-show="show" x-transition:enter="transition ease-out duration-800 delay-250"
            x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
            class="font-abigail text-5xl leading-none text-[#3f2b33] mb-3">
            Thank You
        </h3>

        <p x-show="show" x-transition:enter="transition ease-out duration-800 delay-350"
            x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            class="font-abigail text-2xl text-[#3f2b33]/85">
            {{ $invitation->content['nama_pria'] ?? '' }}
            <span class="text-[#b84a66] mx-1">&amp;</span>
            {{ $invitation->content['nama_wanita'] ?? '' }}
        </p>
    </div>

</section>
