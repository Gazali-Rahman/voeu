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

<div class="relative w-full bg-[#fffcf2] text-[#590d22] py-16 px-6 flex flex-col items-center overflow-hidden max-w-md mx-auto">

    <!-- Ornamen Latar Belakang Halus Pojok Kiri Atas -->
    <div class="absolute rotate-180 -top-12 -left-12 w-40 pointer-events-none opacity-20 z-0">
        <img src="{{ asset('assets/png/silhouette-rouge/bunga1.png') }}" alt="" class="w-full h-auto object-contain">
    </div>

    <!-- ======================================================== -->
    <!-- SECTION HEADER: Wedding Gift / Digital Envelope           -->
    <!-- ======================================================== -->
    <div class="text-center z-10 mb-10 flex flex-col items-center max-w-sm w-full select-none"
        x-data="{ show: false }" x-intersect.once="show = true">

        <!-- Kicker Subtitle -->
        <p class="text-[9px] font-poppins text-[#590d22]/60 uppercase tracking-[0.4em] font-light mb-1.5"
            x-show="show" x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            Wedding Gift
        </p>

        <!-- Judul Monumental -->
        <h2 class="text-[3.25rem] font-abigail text-[#590d22] leading-none tracking-tight drop-shadow-xs"
            x-show="show" x-transition:enter="transition ease-out duration-700 delay-150"
            x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            Tanda Kasih
        </h2>

        <!-- Teks Pengantar Romantis Singkat -->
        <p class="text-[10px] font-poppins text-[#590d22]/70 font-light tracking-wide max-w-xs mx-auto mt-2.5 italic px-2"
            x-show="show" x-transition:enter="transition ease-out duration-700 delay-300"
            x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            "Doa restu Anda merupakan karunia terindah bagi kami. Namun jika Anda ingin memberikan tanda kasih secara digital, kami menyediakan amplop digital di bawah ini."
        </p>

    </div>

    <!-- ======================================================== -->
    <!-- DIGITAL ENVELOPE / BANK CARDS                            -->
    <!-- ======================================================== -->
    <div class="relative z-10 w-full max-w-sm flex flex-col gap-5 select-none"
        x-data="{ show: false }" x-intersect.once="show = true">

        @forelse ($gifts as $index => $gift)
            <div x-show="show" x-transition:enter="transition ease-out duration-800"
                x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                x-data="{ copied: false }"
                class="relative w-full bg-[#590d22] text-[#fffcf2] rounded-[2rem] p-6 shadow-[0_16px_40px_-10px_rgba(89,13,34,0.35)] overflow-hidden border border-[#fffcf2]/15 flex flex-col justify-between min-h-[210px] group">

                <!-- Watermark Pola Halus di Dalam Kartu -->
                <div class="absolute -right-8 -bottom-8 w-36 opacity-10 pointer-events-none select-none">
                    <img src="{{ asset('assets/png/silhouette-rouge/bunga1.png') }}" alt="" class="w-full h-auto object-contain">
                </div>

                <!-- Baris Atas: Chip Kartu & Nama Bank -->
                <div class="relative z-10 flex items-start justify-between">
                    <!-- Chip EMV Mewah -->
                    <div class="w-11 h-8 rounded-md bg-gradient-to-br from-amber-200 via-amber-400 to-amber-600 p-1 opacity-90 shadow-inner flex items-center justify-center border border-amber-300/40">
                        <div class="w-full h-full border border-amber-900/20 rounded-[2px] grid grid-cols-2 gap-0.5 p-0.5">
                            <div class="border-r border-b border-amber-900/20"></div>
                            <div class="border-b border-amber-900/20"></div>
                            <div class="border-r border-amber-900/20"></div>
                            <div></div>
                        </div>
                    </div>

                    <!-- Nama Bank -->
                    <div class="text-right">
                        <h4 class="font-abigail text-2xl tracking-widest text-[#fffcf2] leading-none">
                            {{ $gift['bank_name'] ?? 'BCA' }}
                        </h4>
                        <span class="text-[8px] font-poppins uppercase tracking-[0.25em] text-[#fffcf2]/60 mt-1 block font-light">
                            Bank Transfer
                        </span>
                    </div>
                </div>

                <!-- Baris Tengah: Nomor Rekening -->
                <div class="relative z-10 my-4">
                    <p class="text-[8px] font-poppins uppercase tracking-[0.3em] text-[#fffcf2]/60 mb-1 font-light">
                        Nomor Rekening
                    </p>
                    <p class="font-poppins text-xl tracking-[0.15em] font-medium text-[#fffcf2] select-all drop-shadow-xs">
                        {{ $gift['account_number'] ?? '-' }}
                    </p>
                </div>

                <!-- Baris Bawah: Atas Nama & Tombol Salin -->
                <div class="relative z-10 flex items-end justify-between gap-3 pt-2 border-t border-[#fffcf2]/10">
                    <div class="flex-1 min-w-0">
                        <p class="text-[8px] font-poppins uppercase tracking-[0.3em] text-[#fffcf2]/60 mb-0.5 font-light">
                            Atas Nama
                        </p>
                        <p class="font-poppins text-xs font-semibold text-[#fffcf2] tracking-wider uppercase truncate">
                            {{ $gift['account_name'] ?? '-' }}
                        </p>
                    </div>

                    <!-- Tombol Salin Rekening -->
                    <button type="button"
                        @click="navigator.clipboard.writeText('{{ $gift['account_number'] ?? '' }}'); copied = true; setTimeout(() => copied = false, 2500)"
                        class="px-4 py-2 rounded-full text-[10px] font-poppins tracking-wider font-semibold shadow-md active:scale-95 transition-all flex items-center gap-1.5 cursor-pointer shrink-0"
                        :class="copied ? 'bg-emerald-600 text-white shadow-emerald-900/30' : 'bg-[#fffcf2] text-[#590d22] hover:bg-white'">
                        
                        <!-- Ikon Copy -->
                        <span x-show="!copied" class="flex items-center gap-1.5">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <span>Salin No. Rek</span>
                        </span>

                        <!-- Ikon Sukses -->
                        <span x-show="copied" class="flex items-center gap-1.5">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Tersalin!</span>
                        </span>
                    </button>
                </div>

            </div>
        @empty
            <div class="text-center py-10 px-6 bg-white/70 border border-[#590d22]/15 rounded-3xl">
                <p class="font-poppins text-xs text-[#590d22]/60 italic">
                    Informasi tanda kasih belum tersedia saat ini.
                </p>
            </div>
        @endforelse

        {{-- Opsi Kado Fisik (Jika Tersedia di Database) --}}
        @if (!empty($invitation->content['gift_address']) || !empty($invitation->content['alamat_kado']))
            @php
                $giftAddress = $invitation->content['gift_address'] ?? $invitation->content['alamat_kado'];
            @endphp
            <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-200"
                x-data="{ copiedAddr: false }"
                class="relative w-full bg-white/80 backdrop-blur-md border border-[#590d22]/15 rounded-3xl p-6 shadow-sm flex flex-col gap-3">
                <div class="flex items-center gap-2">
                    <span class="text-xs">📦</span>
                    <h4 class="font-poppins font-semibold text-xs text-[#590d22] uppercase tracking-wider">
                        Kirim Kado Fisik
                    </h4>
                </div>
                <p class="font-poppins text-xs text-[#590d22]/80 leading-relaxed font-light text-justify">
                    {{ $giftAddress }}
                </p>
                <button type="button"
                    @click="navigator.clipboard.writeText('{{ addslashes($giftAddress) }}'); copiedAddr = true; setTimeout(() => copiedAddr = false, 2500)"
                    class="w-full mt-2 py-2.5 rounded-full border border-[#590d22]/25 text-[#590d22] text-[10px] font-poppins font-medium tracking-wider hover:bg-[#590d22] hover:text-[#fffcf2] active:scale-95 transition-all flex items-center justify-center gap-1.5 cursor-pointer"
                    :class="copiedAddr ? 'bg-[#590d22] text-[#fffcf2]' : ''">
                    <span x-text="copiedAddr ? 'Alamat Tersalin!' : 'Salin Alamat Pengiriman'"></span>
                </button>
            </div>
        @endif

    </div>

    <!-- ======================================================== -->
    <!-- CLOSING SECTION: Thank You & Couple Names                -->
    <!-- ======================================================== -->
    <div class="mt-14 flex flex-col items-center text-center select-none z-10"
        x-data="{ show: false }" x-intersect.once="show = true">
        <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-200"
            x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
            class="flex flex-col items-center">
            
            <p class="font-abigail text-4xl text-[#590d22] leading-none mb-2">
                Thank You
            </p>
            <p class="font-poppins text-xs text-[#590d22]/70 uppercase tracking-[0.25em] font-light">
                {{ $invitation->content['nama_pria'] ?? 'Russell' }} & {{ $invitation->content['nama_wanita'] ?? 'Syakira' }}
            </p>

            <!-- Aksen Bunga Lily Kecil -->
            <img src="{{ asset('assets/png/silhouette-rouge/bunga2.png') }}" alt=""
                class="w-7 h-auto opacity-75 mt-6 object-contain drop-shadow-[0_2px_8px_rgba(89,13,34,0.1)]">
        </div>
    </div>

    <!-- Ornamen Latar Belakang Halus Pojok Kanan Bawah -->
    <div class="absolute -bottom-12 -right-12 w-40 pointer-events-none opacity-20 z-0">
        <img src="{{ asset('assets/png/silhouette-rouge/bunga1.png') }}" alt="" class="w-full h-auto object-contain">
    </div>

</div>
