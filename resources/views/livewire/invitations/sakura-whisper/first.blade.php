@php
    $resepsiDate = \Carbon\Carbon::parse($invitation->content['tanggal_resepsi'] ?? now())->locale('id');
@endphp

<div x-data="{
    loading: true,
    petals: Array.from({ length: 22 }, (_, i) => ({
        id: i,
        left: Math.random() * 100,
        size: 8 + Math.random() * 10,
        dur: 7 + Math.random() * 7,
        delay: -(Math.random() * 14),
        opacity: 0.6 + Math.random() * 0.4,
        drift: Math.random() * 140 - 70,
    }))
}" x-init="setTimeout(() => loading = false, 2500)" class="relative min-h-dvh w-full bg-[#f3dde0] flex justify-center">

    <!-- 1. LOADING SCREEN LAYER (VOEU) -->
    <div x-show="loading" x-transition:leave="transition ease-in duration-1000" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[999] flex flex-col items-center justify-center bg-[#fbf7f5]">

        <div class="relative flex flex-col items-center">
            <h1 class="font-utama text-7xl tracking-[0.3em] uppercase leading-none text-[#3f2b33] sakura-shimmer">
                Voeu
            </h1>

            <div class="mt-4 overflow-hidden">
                <span class="font-poppins text-[10px] tracking-[1em] text-[#3f2b33] uppercase opacity-40 animate-pulse">
                    Digital Invitation
                </span>
            </div>
        </div>

        <div class="mt-16 w-32 h-px bg-[#b84a66]/15 overflow-hidden">
            <div class="h-full bg-[#b84a66] sakura-animate-progress"></div>
        </div>
    </div>

    <!-- 2. MAIN COVER CANVAS -->
    <main
        class="relative w-full max-w-[430px] h-dvh min-h-[640px] overflow-hidden bg-[#fbf7f5] text-[#3f2b33] font-poppins">

        <!-- Siluet Background Pohon Sakura (4 Sudut) -->
        <img src="{{ asset('assets/png/sakura-whisper/pohon.png') }}" alt=""
            class="absolute top-[-20%] -left-12 w-[70%] -scale-x-100 opacity-[0.11] mix-blend-multiply pointer-events-none select-none z-0">
        <img src="{{ asset('assets/png/sakura-whisper/pohon.png') }}" alt=""
            class="absolute top-[-20%] -right-12 w-[70%]  opacity-[0.11] mix-blend-multiply pointer-events-none select-none z-0">
        <img src="{{ asset('assets/png/sakura-whisper/pohon.png') }}" alt=""
            class="absolute -bottom-15 -left-12 w-[55%] -scale-x-100 opacity-[0.13] mix-blend-multiply pointer-events-none select-none z-0">
        <img src="{{ asset('assets/png/sakura-whisper/pohon.png') }}" alt=""
            class="absolute -bottom-15 -right-12 w-[55%] opacity-[0.13] mix-blend-multiply pointer-events-none select-none z-0">

        <!-- Ornamen Ranting Sakura (Kanan Atas, Flip Horizontal) -->
        <img src="{{ asset('assets/png/sakura-whisper/ranting.png') }}" alt=""
            class="absolute top-0 right-0 w-[40%] -scale-x-100 z-20 pointer-events-none select-none">

        <!-- Ornamen Lentera Sakura (Kiri Atas) dengan Efek Cahaya Kedip -->
        <div class="absolute -top-1 left-[1%] w-[29%] z-20 pointer-events-none select-none sakura-lentera-wrap">
            <!-- Aura cahaya hangat di belakang kaca lentera -->
            <span class="sakura-lentera-aura absolute top-[43%] left-[16%] w-[68%] h-[42%] rounded-full blur-md"></span>

            <!-- Gambar Lentera -->
            <img src="{{ asset('assets/png/sakura-whisper/lentera.png') }}" alt=""
                class="relative z-10 w-full h-auto sakura-lentera-img">

            <!-- Inti cahaya api di dalam kaca lentera -->
            <span
                class="sakura-lentera-core absolute top-[50%] left-[35%] w-[28%] h-[22%] rounded-full blur-[5px] z-20 mix-blend-screen"></span>

            <!-- Partikel kerlip cahaya kecil -->
            <span class="sakura-lentera-sparkle absolute top-[46%] left-[16%] w-1.5 h-1.5 z-20"
                style="animation-duration: 2.3s; animation-delay: 0s;"></span>
            <span class="sakura-lentera-sparkle absolute top-[62%] right-[14%] w-1 h-1 z-20"
                style="animation-duration: 2.9s; animation-delay: -0.9s;"></span>
            <span class="sakura-lentera-sparkle absolute top-[74%] left-[24%] w-1 h-1 z-20"
                style="animation-duration: 3.3s; animation-delay: -1.7s;"></span>
            <span class="sakura-lentera-sparkle absolute top-[36%] right-[20%] w-1.5 h-1.5 z-20"
                style="animation-duration: 2.6s; animation-delay: -1.2s;"></span>
        </div>

        <!-- Animasi 22 Kelopak Sakura Jatuh -->
        <template x-for="p in petals" :key="p.id">
            <span class="sakura-kelopak z-30"
                :style="`left:${p.left}%;width:${p.size}px;height:${p.size * 1.25}px;opacity:${p.opacity};animation-duration:${p.dur}s;animation-delay:${p.delay}s;--x:${p.drift}px`"></span>
        </template>

        <!-- Konten Utama -->
        <section class="relative z-10 h-full flex flex-col items-center text-center px-7 pb-[30px]">

            <!-- Bingkai Foto Arch -->
            <div class="flex-1 min-h-0 w-full mt-[11%] rounded-t-full overflow-hidden relative sakura-foto-frame">
                <img src="{{ $invitation->getPhoto('c1') }}"
                    alt="{{ ($invitation->content['nama_pria'] ?? '') . ' & ' . ($invitation->content['nama_wanita'] ?? '') }}"
                    class="w-full h-full object-cover object-center">
            </div>

            <!-- Kicker -->
            <p
                class="relative z-10 text-[0.66rem] font-semibold tracking-[0.5em] indent-[0.5em] uppercase text-[#b84a66] -mt-[52px] border-b border-[#b84a66]/40 pb-[5px]">
                The Wedding of
            </p>

            <!-- Tipografi Nama Mempelai Asimetris -->
            <h1
                class="relative isolate flex flex-col w-full max-w-[330px] font-abigail font-normal text-5xl leading-[0.85] text-[#3f2b33] mt-1 mb-3.5">
                <span class="self-start">{{ $invitation->content['nama_pria'] ?? '' }}</span>
                <span class="self-end">{{ $invitation->content['nama_wanita'] ?? '' }}</span>
            </h1>

            <!-- Grid Tanggal 3 Kolom -->
            <div
                class="grid grid-cols-[1fr_auto_1fr] items-center gap-4 w-full max-w-[300px] text-[0.68rem] font-medium tracking-[0.3em] uppercase">
                <span class="border-y border-[#3f2b33]/35 py-[7px]">{{ $resepsiDate->isoFormat('dddd') }}</span>
                <b class="font-poppins font-medium text-[2.2rem] leading-none tracking-normal text-[#b84a66]">
                    {{ $resepsiDate->format('d') }}
                </b>
                <span class="border-y border-[#3f2b33]/35 py-[7px]">{{ $resepsiDate->isoFormat('MMMM') }}</span>
            </div>
            <p class="text-[0.68rem] font-medium tracking-[0.6em] indent-[0.6em] mt-0.5">
                {{ $resepsiDate->format('Y') }}
            </p>

            <!-- Nama Tamu Undangan -->
            <div class="mt-[1.8vh] mb-2.5 leading-[1.35] text-[0.5rem] font-medium max-w-full">
                Kepada Yth. Bapak/Ibu/Saudara/i
                <b class="block text-[0.7rem] font-semibold mt-0.5 truncate">{{ $guestName }}</b>
            </div>

            <!-- Tombol Buka Undangan -->
            <button type="button" wire:click="open" wire:loading.attr="disabled"
                class="relative z-40 w-full rounded-full bg-[#3f2b33] text-[#fbf7f5] font-poppins text-[0.95rem] font-medium py-[15px] px-6 cursor-pointer transition-all duration-200 hover:bg-[#523842] active:scale-[0.98] focus-visible:outline-[3px] focus-visible:outline-[#5f7f8e] focus-visible:outline-offset-4 disabled:opacity-60 flex items-center justify-center gap-2">
                <span wire:loading.remove wire:target="open">Buka Undangan</span>
                <span wire:loading wire:target="open">Membuka...</span>
            </button>
        </section>
    </main>

    <style>
        .sakura-shimmer {
            background: linear-gradient(to right,
                    #3f2b33 20%,
                    #b84a66 40%,
                    #fbf7f5 55%,
                    #b84a66 70%,
                    #3f2b33 85%);
            background-size: 200% auto;
            color: #3f2b33;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: sakura-shine 3s linear infinite;
        }

        @keyframes sakura-shine {
            to {
                background-position: 200% center;
            }
        }

        @keyframes sakura-progress {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        .sakura-animate-progress {
            animation: sakura-progress 2.5s infinite ease-in-out;
        }

        .sakura-foto-frame {
            background: linear-gradient(165deg, #f4cfd6, #e9dfe2 55%, #c9dde3) center/cover;
            -webkit-mask-image: linear-gradient(to bottom, #000 55%, transparent 94%);
            mask-image: linear-gradient(to bottom, #000 55%, transparent 94%);
        }

        .sakura-kelopak {
            position: absolute;
            top: -24px;
            pointer-events: none;
            border-radius: 100% 0 100% 30%;
            background: linear-gradient(135deg, #fbd5de, #ee8fa8);
            animation: sakura-jatuh linear infinite;
        }

        @keyframes sakura-jatuh {
            to {
                translate: var(--x) 110vh;
                rotate: 1 .6 .8 720deg;
            }
        }

        .sakura-lentera-wrap {
            transform-origin: 49% 0%;
            animation: sakura-lentera-sway 6.5s ease-in-out infinite;
        }

        .sakura-lentera-aura {
            background: radial-gradient(circle, rgba(255, 232, 204, 0.92) 0%, rgba(255, 168, 198, 0.55) 48%, rgba(255, 168, 198, 0) 76%);
            animation: sakura-lentera-flicker 3.6s ease-in-out infinite;
        }

        .sakura-lentera-core {
            background: radial-gradient(circle, rgba(255, 252, 235, 0.95) 0%, rgba(255, 204, 218, 0.5) 55%, transparent 80%);
            animation: sakura-lentera-core-flicker 2.4s ease-in-out infinite;
        }

        .sakura-lentera-img {
            animation: sakura-lentera-glow 3.6s ease-in-out infinite;
        }

        .sakura-lentera-sparkle {
            border-radius: 9999px;
            background: #fff9eb;
            box-shadow: 0 0 8px 2px rgba(255, 196, 214, 0.95), 0 0 14px 3px rgba(255, 224, 186, 0.65);
            animation: sakura-sparkle ease-in-out infinite;
        }

        @keyframes sakura-lentera-sway {

            0%,
            100% {
                transform: rotate(-1.4deg);
            }

            50% {
                transform: rotate(1.4deg);
            }
        }

        @keyframes sakura-lentera-flicker {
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

        @keyframes sakura-lentera-core-flicker {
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

        @keyframes sakura-lentera-glow {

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

        @keyframes sakura-sparkle {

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
            .sakura-kelopak {
                display: none;
            }

            .sakura-lentera-wrap,
            .sakura-lentera-aura,
            .sakura-lentera-core,
            .sakura-lentera-img,
            .sakura-lentera-sparkle {
                animation: none;
            }
        }
    </style>
</div>
