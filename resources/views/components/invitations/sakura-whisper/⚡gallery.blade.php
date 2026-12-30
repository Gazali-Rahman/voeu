<?php

use Livewire\Component;

new class extends Component {
    public $invitation;
    public $photos = [];
    public $videoEmbed = null;

    public function mount($invitation)
    {
        $this->invitation = $invitation;

        $rawVideo = $this->invitation->content['link_video'] ?? null;
        if ($rawVideo) {
            $videoId = null;
            if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $rawVideo, $match)) {
                $videoId = $match[1];
            }
            if ($videoId) {
                $this->videoEmbed = 'https://www.youtube.com/embed/' . $videoId;
            }
        }

        $rawData = $this->invitation->content['dynamic_photos'] ?? ($this->invitation->dynamic_photos ?? []);
        $this->photos = collect($rawData)
            ->filter(fn($photo) => isset($photo['label']) && str_contains(strtolower($photo['label']), 'gallery'))
            ->map(function ($photo) {
                $path = is_array($photo) ? $photo['path'] ?? '' : $photo;
                return asset('storage/' . $path);
            })
            ->values()
            ->toArray();

        if (empty($this->photos)) {
            $this->photos = array_values(array_filter([$this->invitation->getPhoto('c1'), $this->invitation->getPhoto('c2'), $this->invitation->getPhoto('groom'), $this->invitation->getPhoto('bride')]));
        }
    }
};
?>

<section x-data="{
    open: false,
    activeImg: '',
    activeIndex: 0,
    photos: @js($photos),
    selectPhoto(idx) {
        this.activeIndex = idx;
    },
    prev() {
        this.activeIndex = (this.activeIndex > 0) ? this.activeIndex - 1 : this.photos.length - 1;
        this.activeImg = this.photos[this.activeIndex];
    },
    next() {
        this.activeIndex = (this.activeIndex < this.photos.length - 1) ? this.activeIndex + 1 : 0;
        this.activeImg = this.photos[this.activeIndex];
    },
    openLightbox() {
        this.activeImg = this.photos[this.activeIndex];
        this.open = true;
    }
}"
    class="relative w-full bg-[#fbf7f5] text-[#3f2b33] font-poppins py-16 px-7 overflow-hidden">

    <!-- Siluet Pohon Sakura Halus (Pojok Kanan Bawah) -->
    <img src="{{ asset('assets/png/sakura-whisper/pohon.png') }}" alt=""
        class="absolute -bottom-20 -right-24 w-[62%] opacity-[0.06] mix-blend-multiply pointer-events-none select-none z-0">

    <!-- FULLSCREEN LIGHTBOX MODAL -->
    <div x-show="open" x-transition.opacity.duration.300ms @keydown.escape.window="open = false"
        @keydown.arrow-left.window="if (open) prev()" @keydown.arrow-right.window="if (open) next()"
        class="fixed inset-0 z-50 bg-[#1f1419]/95 backdrop-blur-md flex items-center justify-center p-4 select-none"
        style="display: none;">

        <!-- Close Button -->
        <button @click="open = false" type="button" aria-label="Tutup"
            class="absolute top-6 right-6 text-[#fbf7f5]/75 hover:text-[#fbf7f5] p-2 rounded-full bg-white/10 hover:bg-white/20 focus:outline-none transition-colors z-20 cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <!-- Prev Button -->
        <button @click="prev()" type="button" aria-label="Foto sebelumnya"
            class="absolute left-3 top-1/2 -translate-y-1/2 text-[#fbf7f5]/80 hover:text-[#fbf7f5] p-2.5 rounded-full bg-white/10 hover:bg-white/20 transition-all z-20 cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <!-- Next Button -->
        <button @click="next()" type="button" aria-label="Foto selanjutnya"
            class="absolute right-3 top-1/2 -translate-y-1/2 text-[#fbf7f5]/80 hover:text-[#fbf7f5] p-2.5 rounded-full bg-white/10 hover:bg-white/20 transition-all z-20 cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <!-- Preview Image -->
        <div class="relative max-w-full max-h-[85vh] flex flex-col items-center">
            <img :src="activeImg" alt=""
                class="max-w-full max-h-[78vh] object-contain rounded-xl shadow-2xl">
            <p class="text-[0.65rem] tracking-[0.28em] uppercase text-[#fbf7f5]/65 mt-4"
                x-text="`Photo ${activeIndex + 1} of ${photos.length}`"></p>
        </div>
    </div>

    <!-- 1. SECTION EDITORIAL HEADER -->
    <div x-data="{ show: false }" x-intersect.once="show = true" class="relative z-10 mb-10">
        <div x-show="show" x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            class="flex items-center gap-3 mb-7 select-none">
            <span class="text-[0.55rem] font-semibold tracking-[0.38em] uppercase text-[#b84a66] shrink-0">
                04 — Gallery
            </span>
            <span class="h-px flex-1 bg-[#3f2b33]/15"></span>
            <span class="text-[0.54rem] font-medium tracking-[0.3em] uppercase text-[#3f2b33]/45 shrink-0">
                Our Moments
            </span>
        </div>

        <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-150"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            class="text-left">
            <h2 class="font-abigail text-[2.85rem] leading-[0.92] text-[#3f2b33] tracking-tight select-none">
                Our <span class="text-[#b84a66]">Moments</span>
            </h2>
        </div>
    </div>

    <!-- 2. OPTIONAL WEDDING VIDEO EMBED -->
    @if ($videoEmbed)
        <div x-data="{ show: false }" x-intersect.once="show = true" class="relative z-10 w-full mb-10">
            <div x-show="show" x-transition:enter="transition ease-out duration-900"
                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                class="relative w-full">
                <div class="absolute -inset-2 rounded-[24px] border border-[#b84a66]/25 pointer-events-none"></div>
                <div
                    class="relative w-full aspect-video rounded-2xl overflow-hidden shadow-[0_14px_34px_rgba(63,43,51,0.12)] bg-[#3f2b33]">
                    <iframe class="absolute inset-0 w-full h-full" src="{{ $videoEmbed }}" title="Wedding Film"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
            <p class="text-[0.58rem] tracking-[0.32em] uppercase text-[#3f2b33]/55 text-center mt-3">
                Wedding Film
            </p>
        </div>
    @endif

    <!-- 3. HERO ARCH EXHIBITION SHOWCASE + PORTRAIT FILMSTRIP -->
    @if (count($photos) > 0)
        <div x-data="{ show: false }" x-intersect.once="show = true"
            class="relative z-10 w-full flex flex-col items-center">

            <!-- Hero Frame Wrapper -->
            <div x-show="show" x-transition:enter="transition ease-out duration-900"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0" class="relative w-full">


                <!-- Offset Hairline Border -->
                <div class="absolute -inset-2 z-10 rounded-[22px] border border-[#b84a66]/25 pointer-events-none">
                </div>

                <!-- Clickable Hero Image Container -->
                <div @click="openLightbox()"
                    class="relative z-10 w-full aspect-[4/5] rounded-2xl overflow-hidden shadow-[0_16px_38px_rgba(63,43,51,0.14)] bg-gradient-to-b from-[#f4cfd6] via-[#eee4e6] to-[#d5e2e7] cursor-pointer group">

                    <img :src="photos[activeIndex]" alt=""
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">

                    <!-- Soft Bottom Scrim -->
                    <div
                        class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#3f2b33]/60 to-transparent pointer-events-none">
                    </div>

                    <!-- Prev Button -->
                    <button @click.stop="prev()" type="button" aria-label="Foto sebelumnya"
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-[#fbf7f5]/85 hover:bg-[#fbf7f5] text-[#3f2b33] border border-[#b84a66]/20 shadow-sm flex items-center justify-center transition-all hover:scale-105 z-20 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <!-- Next Button -->
                    <button @click.stop="next()" type="button" aria-label="Foto selanjutnya"
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-[#fbf7f5]/85 hover:bg-[#fbf7f5] text-[#3f2b33] border border-[#b84a66]/20 shadow-sm flex items-center justify-center transition-all hover:scale-105 z-20 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <!-- Bottom Overlay: Counter & Expand Icon -->
                    <div
                        class="absolute inset-x-0 bottom-0 px-4 pb-3 flex items-center justify-between z-20 pointer-events-none">
                        <span class="text-[0.65rem] font-medium tracking-[0.22em] text-[#fbf7f5]/95"
                            x-text="`${String(activeIndex + 1).padStart(2, '0')} / ${String(photos.length).padStart(2, '0')}`"></span>
                        <span
                            class="w-7 h-7 rounded-full bg-[#fbf7f5]/20 backdrop-blur-xs border border-[#fbf7f5]/35 flex items-center justify-center text-[#fbf7f5]">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                            </svg>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Portrait Thumbnail Filmstrip -->
            <div x-show="show" x-transition:enter="transition ease-out duration-800 delay-200"
                x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                class="w-full mt-7 flex flex-col items-center">

                <div
                    class="w-full flex gap-2.5 overflow-x-auto py-2 snap-x [&::-webkit-scrollbar]:hidden justify-start sm:justify-center">
                    <template x-for="(photo, index) in photos" :key="index">
                        <button type="button" @click="selectPhoto(index)"
                            class="shrink-0 w-14 h-16 rounded-xl overflow-hidden cursor-pointer snap-start transition-all duration-300 focus:outline-none"
                            :class="activeIndex === index ?
                                'ring-2 ring-[#b84a66] ring-offset-2 ring-offset-[#fbf7f5] opacity-100 scale-105' :
                                'opacity-45 hover:opacity-85 border border-[#3f2b33]/15'">
                            <img :src="photo" alt="" class="w-full h-full object-cover">
                        </button>
                    </template>
                </div>

                <!-- Minimalist Progress Dots -->
                <div class="mt-2.5 flex items-center gap-1.5">
                    <template x-for="(photo, index) in photos" :key="'dot-' + index">
                        <button type="button" @click="selectPhoto(index)" :aria-label="`Foto ${index + 1}`"
                            class="h-1.5 rounded-full transition-all duration-300 cursor-pointer focus:outline-none"
                            :class="activeIndex === index ? 'w-6 bg-[#b84a66]' : 'w-1.5 bg-[#3f2b33]/20 hover:bg-[#3f2b33]/40'">
                        </button>
                    </template>
                </div>
            </div>

        </div>
    @endif

</section>
