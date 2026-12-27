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

<div x-data="{ show: false }" x-init="setTimeout(() => show = true, 150)"
    class="relative max-w-md mx-auto h-screen bg-[#fffcf2] overflow-hidden flex flex-col justify-between py-6 px-4 text-[#590d22]">

    <!-- 1. Bunga1 di Pojok Atas Kanan -->
    <div class="absolute -top-10 -right-10 w-48 pointer-events-none z-0 opacity-85 scale-y-[-1]" x-show="show"
        x-transition:enter="transition ease-out duration-1000"
        x-transition:enter-start="opacity-0 translate-x-8 -translate-y-8"
        x-transition:enter-end="opacity-85 translate-x-0 translate-y-0">
        <img src="{{ asset('assets/png/silhouette-rouge/bunga1.png') }}" alt="Floral Top Right"
            class="w-full h-auto object-contain">
    </div>

    <!-- 2. Bunga1 di Pojok Bawah Kiri (Arah Bunga Menghadap Masuk ke Kanan/Atas) -->
    <div class="absolute -bottom-10 -left-10 w-48 pointer-events-none z-0 opacity-85 -scale-x-100" x-show="show"
        x-transition:enter="transition ease-out duration-1000 delay-300"
        x-transition:enter-start="opacity-0 -translate-x-8 translate-y-8"
        x-transition:enter-end="opacity-85 translate-x-0 translate-y-0">
        <img src="{{ asset('assets/png/silhouette-rouge/bunga1.png') }}" alt="Floral Bottom Left"
            class="w-full h-auto object-contain">
    </div>

    <!-- 3. Pojok Kiri Atas: Date Stamp Editorial Vertikal -->
    <div class="absolute top-8 left-6 z-20 flex flex-col items-start select-none" x-show="show"
        x-transition:enter="transition ease-out duration-800 delay-300"
        x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
        <span class="text-[8px] font-poppins tracking-[0.4em] text-[#590d22]/70 uppercase font-medium">
            The Wedding
        </span>
        <span class="text-[9px] font-poppins tracking-[0.25em] text-[#590d22]/50 uppercase mt-0.5 font-light">
            {{ \Carbon\Carbon::parse($invitation->content['tanggal_resepsi'])->format('d · m · Y') }}
        </span>
        <div class="h-6 w-px bg-[#590d22]/25 mt-2 ml-0.5"></div>
    </div> <!-- BAGIAN TENGAH: Hero Siluet & Tipografi Centered Haute Couture -->
    <div class="relative z-10 my-auto flex flex-col items-center justify-center w-full px-4 text-center">

        <!-- Subtitle Kicker -->
        <p class="text-[9px] font-poppins text-[#590d22]/60 uppercase tracking-[0.45em] mb-2 font-light select-none"
            x-show="show" x-transition:enter="transition ease-out duration-700 delay-300"
            x-transition:enter-start="opacity-0 -translate-y-3" x-transition:enter-end="opacity-100 translate-y-0">
            Save The Date
        </p>

        <!-- Siluet Mempelai Bridegroom2 (Artwork Pusat) -->
        <div class="relative w-44 h-44 flex items-center justify-center select-none my-1" x-show="show"
            x-transition:enter="transition ease-out duration-1000 delay-450"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0">
            <img src="{{ asset('assets/png/silhouette-rouge/bridegroom2.png') }}" alt="Bride & Groom Silhouette"
                class="w-full h-full object-contain drop-shadow-[0_8px_24px_rgba(89,13,34,0.08)]">
        </div>

        <!-- Tipografi Nama Mempelai Modern Asimetris (Sama Seperti Halaman First) -->
        <div class="w-full flex flex-col items-center px-2 mt-2 select-none">

            <!-- Nama Pria: Rata Kiri -->
            <div class="w-full text-left pl-4" x-show="show"
                x-transition:enter="transition ease-out duration-700 delay-600"
                x-transition:enter-start="opacity-0 -translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                <h1 class="font-abigail text-3xl text-[#590d22] leading-none tracking-wider uppercase select-none">
                    {{ $invitation->content['nama_pria'] }}
                </h1>
            </div>

            <!-- Pemisah Dan Minimalis -->
            <div class="flex items-center gap-3 my-1.5 w-3/4 justify-center" x-show="show"
                x-transition:enter="transition ease-out duration-700 delay-750"
                x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
                <div class="h-px flex-1 bg-[#590d22]/20"></div>
                <span class="font-poppins text-[9px] tracking-[0.5em] text-[#590d22]/50 uppercase font-light">And</span>
                <div class="h-px flex-1 bg-[#590d22]/20"></div>
            </div>

            <!-- Nama Wanita: Rata Kanan -->
            <div class="w-full text-right pr-4" x-show="show"
                x-transition:enter="transition ease-out duration-700 delay-900"
                x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                <h1 class="font-abigail text-3xl text-[#590d22] leading-none tracking-wider uppercase select-none">
                    {{ $invitation->content['nama_wanita'] }}
                </h1>
            </div>

        </div>

    </div>

    <!-- BAGIAN BAWAH KANAN: Tanggal Resepsi & Countdown Timer (Gaya Asimetris Rata Kanan) -->
    <div class="relative z-10 w-full flex flex-col items-end text-right pr-2 pb-2 select-none">

        <!-- Garis Tipis & Tanggal Resepsi Minimalis Rata Kanan -->
        <div class="flex items-center justify-end gap-3 w-full" x-show="show"
            x-transition:enter="transition ease-out duration-700 delay-750"
            x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="h-px w-10 bg-[#590d22]/25"></div>
            <p class="text-[10px] font-poppins text-[#590d22]/85 tracking-[0.25em] font-medium uppercase">
                {{ \Carbon\Carbon::parse($invitation->content['tanggal_resepsi'])->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
            </p>
        </div>

        <!-- Countdown Timer Minimalis Borderless Rata Kanan -->
        <div x-data="{
            targetDate: new Date('{{ \Carbon\Carbon::parse($invitation->content['tanggal_resepsi'])->toIso8601String() }}').getTime(),
            days: '00',
            hours: '00',
            mins: '00',
            secs: '00',
            updateCountdown() {
                let now = new Date().getTime();
                let distance = this.targetDate - now;
        
                if (distance > 0) {
                    this.days = String(Math.floor(distance / (1000 * 60 * 60 * 24))).padStart(2, '0');
                    this.hours = String(Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))).padStart(2, '0');
                    this.mins = String(Math.floor((distance % (1000 * 60)) / (1000 * 60))).padStart(2, '0');
                    this.secs = String(Math.floor((distance % (1000 * 60)) / 1000)).padStart(2, '0');
                }
            }
        }" x-init="updateCountdown();
        setInterval(() => updateCountdown(), 1000);" x-show="show"
            x-transition:enter="transition ease-out duration-700 delay-900"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            class="mt-3.5 flex items-center justify-end gap-5 w-full">

            <!-- Hari -->
            <div class="flex flex-col items-center">
                <span x-text="days" class="text-2xl font-abigail text-[#590d22] leading-none"></span>
                <span class="text-[8px] font-poppins uppercase tracking-widest text-[#590d22]/50 mt-1">Hari</span>
            </div>

            <span class="text-xs text-[#590d22]/25 font-light">•</span>

            <!-- Jam -->
            <div class="flex flex-col items-center">
                <span x-text="hours" class="text-2xl font-abigail text-[#590d22] leading-none"></span>
                <span class="text-[8px] font-poppins uppercase tracking-widest text-[#590d22]/50 mt-1">Jam</span>
            </div>

            <span class="text-xs text-[#590d22]/25 font-light">•</span>

            <!-- Menit -->
            <div class="flex flex-col items-center">
                <span x-text="mins" class="text-2xl font-abigail text-[#590d22] leading-none"></span>
                <span class="text-[8px] font-poppins uppercase tracking-widest text-[#590d22]/50 mt-1">Menit</span>
            </div>

            <span class="text-xs text-[#590d22]/25 font-light">•</span>

            <!-- Detik -->
            <div class="flex flex-col items-center">
                <span x-text="secs" class="text-2xl font-abigail text-[#590d22] leading-none"></span>
                <span class="text-[8px] font-poppins uppercase tracking-widest text-[#590d22]/50 mt-1">Detik</span>
            </div>

        </div>

    </div>

</div>
