<div class="max-w-md mx-auto relative bg-[#fffcf2] text-[#590d22] min-h-screen" x-data="{ isPlaying: true }" x-init="$nextTick(() => {
    const audio = document.getElementById('weddingMusic');
    if (audio) {
        audio.play().catch(() => {
            isPlaying = false; // Jika gagal autoplay (kebijakan browser), set ke false
        });
    }
})">

    <!-- Audio Element -->
    @persist('music')
        <audio id="weddingMusic" loop>
            <source src="{{ $invitation->getMusic() }}" type="audio/mpeg">
        </audio>
    @endpersist

    <!-- 1. Header Section -->
    @livewire('invitations.silhouette-rouge.header', ['invitation' => $invitation])

    <!-- 2. Quotes Section -->
    @livewire('invitations.silhouette-rouge.qoutes', ['invitation' => $invitation])

    <!-- 3. Bride & Groom Section -->
    @livewire('invitations.silhouette-rouge.bridegroom', ['invitation' => $invitation])

    <!-- 4. Wedding Events (Acara) Section -->
    @livewire('invitations.silhouette-rouge.acara', ['invitation' => $invitation])

    <!-- 5. Love Story Section (Non-Foto Editorial) -->
    @livewire('invitations.silhouette-rouge.lovestory', ['invitation' => $invitation])

    <!-- 6. RSVP & Guestbook Section -->
    @livewire('invitations.silhouette-rouge.rsvp', ['invitation' => $invitation])

    <!-- 7. Wedding Gift Section (Digital Envelope) -->
    @livewire('invitations.silhouette-rouge.gift', ['invitation' => $invitation])

    <!-- Footer Voeu -->
    @livewire('invitations.footer')

    <!-- Floating Music Toggle (Vinyl Record Nuansa Burgundy & Ivory) -->
    <div class="fixed bottom-6 right-6 z-50">
        <button
            @click="
            const audio = document.getElementById('weddingMusic');
            if (audio.paused) { 
                audio.play(); 
                isPlaying = true; 
            } else { 
                audio.pause(); 
                isPlaying = false; 
            }
        "
            class="relative w-11 h-11 rounded-full flex items-center justify-center shadow-[0_4px_20px_rgba(89,13,34,0.35)] transition-all duration-500 overflow-hidden group cursor-pointer focus:outline-none hover:scale-105"
            :class="isPlaying ? 'animate-spin-slow' : ''"
            style="background: radial-gradient(circle, #2a050f 30%, #150207 100%);">

            <!-- Tekstur Garis Piringan Hitam (Vinyl Grooves) -->
            <div class="absolute inset-0 opacity-25"
                style="background: repeating-radial-gradient(circle, transparent, transparent 2px, #800f2f 3px);"></div>

            <!-- Label Tengah (Core Vinyl) - Nuansa Burgundy & Ivory -->
            <div
                class="absolute w-5 h-5 bg-[#590d22] rounded-full border border-[#fffcf2]/40 flex items-center justify-center shadow-inner">
                <div class="w-1.5 h-1.5 bg-[#fffcf2] rounded-full"></div>
            </div>

            <!-- Icon Music di Tengah -->
            <div class="relative z-10 opacity-80 group-hover:opacity-100 transition-opacity">
                <!-- Icon Play (Saat Musik Main) -->
                <svg x-show="isPlaying" xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#fffcf2]" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                        d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                </svg>

                <!-- Icon Mute / Pause (Saat Musik Berhenti) -->
                <svg x-show="!isPlaying" xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#fffcf2]"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                        d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                </svg>
            </div>
        </button>
    </div>
</div>

<style>
    @keyframes spin-slow {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    .animate-spin-slow {
        animation: spin-slow 8s linear infinite;
    }
</style>
