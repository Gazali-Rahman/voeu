<div x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 2500)" class="relative">

    <!-- 1. LOADING SCREEN LAYER -->
    <div x-show="loading" x-transition:leave="transition ease-in duration-1000" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-999 flex flex-col items-center justify-center bg-[#fffcf2]">

        <!-- Logo Brand Voeu dengan Efek Shimmer -->
        <div class="relative flex flex-col items-center">
            <!-- Teks Logo Utama -->
            <h1 class="font-utama text-7xl tracking-[0.3em] uppercase leading-none text-[#590d22] text-shimmer">
                Voeu
            </h1>

            <!-- Tagline dengan animasi fade tipis -->
            <div class="mt-4 overflow-hidden">
                <span class="font-poppins text-[10px] tracking-[1em] text-[#590d22] uppercase opacity-40 animate-pulse">
                    Digital Invitation
                </span>
            </div>
        </div>

        <!-- Progress Bar Halus -->
        <div class="mt-16 w-32 h-px bg-[#590d22]/15 overflow-hidden">
            <div class="h-full bg-[#590d22] animate-progress"></div>
        </div>
    </div>

    <!-- 2. MAIN COVER CONTENT (MODERN SILHOUETTE ROUGE COUTURE & BOTANICAL MONOGRAM) -->
    <div
        class="max-w-md mx-auto h-screen flex flex-col items-center justify-between py-6 px-5 relative overflow-hidden bg-[#fffcf2] text-[#590d22]">

        <!-- Double Arch Frame (Moorish Architectural Motif) -->
        <div
            class="absolute inset-x-3 top-3 bottom-3 border border-[#590d22]/20 rounded-t-[150px] rounded-b-3xl pointer-events-none z-0">
        </div>
        <div
            class="absolute inset-x-4 top-4 bottom-4 border border-dashed border-[#590d22]/15 rounded-t-[145px] rounded-b-2xl pointer-events-none z-0">
        </div>

        <!-- 1. Bunga1 di Pojok Atas Kiri -->
        <div class="absolute -top-10 -left-10 w-48 pointer-events-none z-0 rotate-180 opacity-90">
            <img src="{{ asset('assets/png/silhouette-rouge/bunga1.png') }}" alt="Floral Top Left"
                class="w-full h-auto object-contain">
        </div>

        <!-- 2. Bunga1 di Pojok Kanan Bawah -->
        <div class="absolute -bottom-10 -right-10 w-48 pointer-events-none z-0 opacity-90">
            <img src="{{ asset('assets/png/silhouette-rouge/bunga1.png') }}" alt="Floral Bottom Right"
                class="w-full h-auto object-contain">
        </div>


        <div class="text-center z-10 flex flex-col items-center mt-30 w-full">
            <!-- Subtitle Modern Minimalis -->
            <p class="text-[9px] font-poppins tracking-[0.45em] text-[#590d22]/60 uppercase mt-1">
                The Wedding Of
            </p>
            <div class="w-40 h-auto flex items-center justify-center my-1">
                <img src="{{ asset('assets/png/silhouette-rouge/bridegroom2.png') }}" alt="An-Nikahu Mubarak"
                    class="w-full h-auto object-contain opacity-90 drop-shadow-xs">
            </div>

        </div>

        <!-- BAGIAN TENGAH: Monogram Inisial + Bunga2 & Tipografi Asimetris Couture -->
        <div class="relative z-10 my-auto flex flex-col items-center justify-center w-full px-4 text-center">


            <!-- Tipografi Nama Mempelai Modern Asimetris (Editorial Style) -->
            <div class="w-full flex flex-col items-center px-2 mt-2">
                <!-- Nama Pria: Rata Kiri -->
                <div class="w-full text-left pl-4">
                    <h1 class="font-abigail text-3xl text-[#590d22] leading-none tracking-wider uppercase select-none">
                        {{ $invitation->content['nama_pria'] }}
                    </h1>
                </div>

                <!-- Pemisah Dan Minimalis -->
                <div class="flex items-center gap-3 my-1.5 w-3/4 justify-center">
                    <div class="h-px flex-1 bg-[#590d22]/20"></div>
                    <span
                        class="font-poppins text-[9px] tracking-[0.5em] text-[#590d22]/50 uppercase font-light">And</span>
                    <div class="h-px flex-1 bg-[#590d22]/20"></div>
                </div>

                <!-- Nama Wanita: Rata Kanan -->
                <div class="w-full text-right pr-4">
                    <h1 class="font-abigail text-3xl text-[#590d22] leading-none tracking-wider uppercase select-none">
                        {{ $invitation->content['nama_wanita'] }}
                    </h1>
                </div>
            </div>

            <!-- Tanggal Pernikahan Modern -->
            <div class="mt-4 flex flex-col items-center">
                <span class="text-[9px] font-poppins tracking-[0.3em] uppercase text-[#590d22]/65 font-medium">
                    {{ \Carbon\Carbon::parse($invitation->content['tanggal_resepsi'])->locale('id')->isoFormat('dddd') }}
                </span>
                <div class="flex items-center gap-2.5 my-0.5">
                    <div class="h-px w-5 bg-[#590d22]/25"></div>
                    <span class="text-[11px] font-poppins tracking-[0.25em] text-[#590d22] font-semibold">
                        {{ \Carbon\Carbon::parse($invitation->content['tanggal_resepsi'])->locale('id')->isoFormat('DD · MM · YYYY') }}
                    </span>
                    <div class="h-px w-5 bg-[#590d22]/25"></div>
                </div>
            </div>
        </div>

        <!-- BAGIAN BAWAH: Penerima Tamu & Tombol Buka Undangan -->
        <div class="relative z-10 w-full max-w-67.5 flex flex-col items-center mb-10">
            <p class="text-[9px] font-poppins text-[#590d22]/60 uppercase tracking-[0.2em] mb-0.5">
                Kepada Yth. Bapak/Ibu/Saudara/i:
            </p>
            <p class="text-xs font-poppins font-semibold text-[#590d22] tracking-wide mb-8 truncate max-w-full">
                {{ $guestName }}
            </p>

            <!-- Wrapper Button dengan Bunga2 di sebelah kiri melebihi tinggi button -->
            <div class="relative w-full flex items-center justify-center">
                <!-- Bunga2 di sebelah kiri: bagian bawah ngepas dengan bagian bawah button, mekar keluar dari atas button -->
                <div class="absolute -left-2 bottom-0 w-22 h-auto pointer-events-none z-20 flex items-end">
                    <img src="{{ asset('assets/png/silhouette-rouge/bridegroom3.png') }}" alt=""
                        class="w-full h-full object-contain object-bottom brightness-98">
                </div>

                <!-- Tombol Buka Undangan -->
                <button wire:click="open"
                    class="w-full bg-[#590d22] text-[#fffcf2] py-2.5 px-4 rounded-xl flex items-center justify-center gap-2 transition-all duration-300 shadow-[0_4px_15px_rgba(89,13,34,0.25)] text-[11px] font-poppins tracking-[0.15em] uppercase active:scale-95 cursor-pointer font-medium relative z-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76" />
                    </svg>
                    Buka Undangan
                </button>
            </div>
        </div>

    </div>

</div>

<style>
    /* Efek Sorot Cahaya Shimmer pada Tulisan Voeu */
    .text-shimmer {
        background: linear-gradient(to right,
                #590d22 20%,
                #fffcf2 40%,
                #fffcf2 60%,
                #590d22 80%);
        background-size: 200% auto;
        color: #590d22;
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: shine 3s linear infinite;
    }

    @keyframes shine {
        to {
            background-position: 200% center;
        }
    }

    @keyframes progress {
        0% {
            transform: translateX(-100%);
        }

        100% {
            transform: translateX(100%);
        }
    }

    .animate-progress {
        animation: progress 2.5s infinite ease-in-out;
    }
</style>
