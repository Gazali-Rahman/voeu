<div class="min-h-screen w-full bg-[#f3dde0]" x-data="{ isPlaying: true }" x-init="$nextTick(() => {
    const audio = document.getElementById('weddingMusic');
    if (audio) {
        audio.play().catch(() => {
            isPlaying = false;
        });
    }
})">

    <div class="max-w-[430px] mx-auto relative bg-[#fbf7f5] text-[#3f2b33] font-poppins min-h-screen overflow-x-hidden shadow-sm">

        <!-- Audio Element -->
        @persist('music')
            <audio id="weddingMusic" loop>
                @if ($invitation->getMusic())
                    <source src="{{ $invitation->getMusic() }}" type="audio/mpeg">
                @endif
            </audio>
        @endpersist

        <!-- 1. Header Section -->
        @livewire('invitations.sakura-whisper.header', ['invitation' => $invitation])

        <!-- 2. Quotes Section -->
        @livewire('invitations.sakura-whisper.qoutes', ['invitation' => $invitation])

        <!-- 3. Bride & Groom Section -->
        @livewire('invitations.sakura-whisper.bridegroom', ['invitation' => $invitation])

        <!-- 4. Acara Section -->
        @livewire('invitations.sakura-whisper.acara', ['invitation' => $invitation])

        <!-- 5. Gallery Section -->
        @livewire('invitations.sakura-whisper.gallery', ['invitation' => $invitation])

        <!-- 6. Love Story Section -->
        @livewire('invitations.sakura-whisper.lovestory', ['invitation' => $invitation])

        <!-- 7. RSVP & Wishes Section -->
        @livewire('invitations.sakura-whisper.rsvp', ['invitation' => $invitation])

        <!-- 8. Wedding Gift Section -->
        @livewire('invitations.sakura-whisper.gift', ['invitation' => $invitation])

        <!-- Footer Voeu -->
        @livewire('invitations.footer')

        <!-- Floating Music Toggle (Sakura Vinyl Record) -->
        <div class="fixed bottom-6 right-6 z-50">
            <button type="button"
                @click="
                const audio = document.getElementById('weddingMusic');
                if (audio) {
                    if (audio.paused) {
                        audio.play();
                        isPlaying = true;
                    } else {
                        audio.pause();
                        isPlaying = false;
                    }
                }
            "
                class="relative w-11 h-11 rounded-full flex items-center justify-center shadow-[0_4px_20px_rgba(63,43,51,0.35)] transition-all duration-500 overflow-hidden group cursor-pointer focus:outline-none hover:scale-105"
                :class="isPlaying ? 'sakura-spin-slow' : ''"
                style="background: radial-gradient(circle, #3f2b33 30%, #24171c 100%);">

                <!-- Tekstur Garis Piringan Hitam -->
                <div class="absolute inset-0 opacity-25"
                    style="background: repeating-radial-gradient(circle, transparent, transparent 2px, #b84a66 3px);"></div>

                <!-- Label Tengah (Core Vinyl) -->
                <div
                    class="absolute w-5 h-5 bg-[#fbf7f5] rounded-full border border-[#b84a66]/40 flex items-center justify-center shadow-inner">
                </div>

                <!-- Icon Music di Tengah -->
                <div class="relative z-10 opacity-85 group-hover:opacity-100 transition-opacity">
                    <svg x-show="isPlaying" xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#3f2b33]"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                    </svg>

                    <svg x-show="!isPlaying" xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#3f2b33]"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                    </svg>
                </div>
            </button>
        </div>
    </div>

    <style>
        @keyframes sakura-spin-slow {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .sakura-spin-slow {
            animation: sakura-spin-slow 8s linear infinite;
        }
    </style>
</div>
