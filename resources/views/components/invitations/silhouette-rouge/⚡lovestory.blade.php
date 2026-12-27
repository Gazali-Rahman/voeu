<?php

use Livewire\Component;

new class extends Component {
    public $invitation;
    public $stories = [];

    public function mount($invitation = null)
    {
        $this->invitation = $invitation;
        $this->stories = collect($this->invitation->content['love_stories'] ?? [])->toArray();
    }
};
?>

<div
    class="relative w-full bg-[#fffcf2] text-[#590d22] py-16 px-6 flex flex-col items-center overflow-hidden max-w-md mx-auto">

    <!-- Ornamen Latar Belakang Halus Pojok Kiri Atas -->
    <div class="absolute rotate-180 -top-12 -left-12 w-40 pointer-events-none opacity-20 z-0">
        <img src="{{ asset('assets/png/silhouette-rouge/bunga1.png') }}" alt="" class="w-full h-auto object-contain">
    </div>

    <!-- ======================================================== -->
    <!-- SECTION HEADER: Bersih & Bebas Garis Berlebih -->
    <!-- ======================================================== -->
    <div class="text-center z-10 mb-12 flex flex-col items-center max-w-sm w-full select-none" x-data="{ show: false }"
        x-intersect.once="show = true">

        <!-- Kicker Subtitle -->
        <p class="text-[9px] font-poppins text-[#590d22]/60 uppercase tracking-[0.4em] font-light mb-1.5" x-show="show"
            x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0">
            Our Journey
        </p>

        <!-- Judul Monumental -->
        <h2 class="text-[3.25rem] font-abigail text-[#590d22] leading-none tracking-tight drop-shadow-xs" x-show="show"
            x-transition:enter="transition ease-out duration-700 delay-150"
            x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            Love Story
        </h2>

        <!-- Teks Pengantar Romantis Singkat -->
        <p class="text-[10px] font-poppins text-[#590d22]/70 font-light tracking-wide max-w-xs mx-auto mt-2.5 italic px-2"
            x-show="show" x-transition:enter="transition ease-out duration-700 delay-300"
            x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            "Setiap babak memiliki maknanya sendiri, merangkai takdir dua hati menjadi satu."
        </p>

    </div>

    <!-- ======================================================== -->
    <!-- GAYA TEKS KIRI & KANAN (CLEAN EDITORIAL MINIMALIS) -->
    <!-- ======================================================== -->
    @if (count($stories) > 0)
        <div class="relative w-full max-w-sm z-10 flex flex-col space-y-25">

            @foreach ($stories as $index => $story)
                @php
                    $chapterNum = sprintf('%02d', $index + 1);
                    $year = $story['year'] ?? ($story['tahun'] ?? '');
                    $title = $story['title'] ?? ($story['judul'] ?? 'Our Story');
                    $storyText = $story['story'] ?? ($story['description'] ?? '');

                    // Ganjil / Genap untuk posisi Kiri atau Kanan
                    $isLeft = $index % 2 === 0;
                @endphp

                <!-- Item Cerita (Container tanpa x-show agar x-intersect stabil) -->
                <div class="relative w-full select-none z-10" x-data="{ show: false }" x-intersect.once="show = true">

                    @if ($isLeft)
                        {{-- ========================================== --}}
                        {{-- POSISI KIRI (RATA KIRI)                    --}}
                        {{-- ========================================== --}}
                        <div x-show="show" x-transition:enter="transition ease-out duration-800"
                            x-transition:enter-start="opacity-0 -translate-x-6"
                            x-transition:enter-end="opacity-100 translate-x-0"
                            class="relative flex flex-col items-start text-left w-full pl-1 pr-4">

                            <!-- Typographic Watermark Year di Belakang Teks -->
                            @if (!empty($year))
                                <span
                                    class="absolute -top-9 -left-2 font-abigail text-[7.5rem] text-[#590d22]/[0.04] leading-none select-none pointer-events-none z-0">
                                    {{ $year }}
                                </span>
                            @endif

                            <!-- Kicker Badge: Chapter & Year -->
                            <div class="relative z-10 flex items-center gap-2 mb-2">
                                <span
                                    class="text-[9px] font-poppins font-medium text-[#590d22]/60 uppercase tracking-[0.3em]">
                                    Chapter {{ $chapterNum }}
                                </span>
                                @if (!empty($year))
                                    <span class="text-[#590d22]/40 text-xs">·</span>
                                    <span class="font-abigail text-2xl text-[#590d22] leading-none">
                                        {{ $year }}
                                    </span>
                                @endif
                            </div>

                            <!-- Judul Chapter -->
                            <h3
                                class="relative z-10 font-abigail text-2xl text-[#590d22] leading-tight tracking-wide mb-2 drop-shadow-xs">
                                {{ $title }}
                            </h3>

                            <!-- Teks Cerita dengan Garis Halus Kiri Saja -->
                            <div class="relative z-10 pl-4 border-l border-[#590d22]/25 max-w-[320px]">
                                <p
                                    class="font-poppins text-xs text-[#590d22]/85 font-light leading-relaxed tracking-wide text-justify">
                                    {{ $storyText }}
                                </p>
                            </div>

                        </div>
                    @else
                        {{-- ========================================== --}}
                        {{-- POSISI KANAN (RATA KANAN)                  --}}
                        {{-- ========================================== --}}
                        <div x-show="show" x-transition:enter="transition ease-out duration-800"
                            x-transition:enter-start="opacity-0 translate-x-6"
                            x-transition:enter-end="opacity-100 translate-x-0"
                            class="relative flex flex-col items-end text-right w-full pr-1 pl-4 ml-auto">

                            <!-- Typographic Watermark Year di Belakang Teks -->
                            @if (!empty($year))
                                <span
                                    class="absolute -top-9 -right-2 font-abigail text-[7.5rem] text-[#590d22]/[0.04] leading-none select-none pointer-events-none z-0">
                                    {{ $year }}
                                </span>
                            @endif

                            <!-- Kicker Badge: Chapter & Year -->
                            <div class="relative z-10 flex items-center justify-end gap-2 mb-2">
                                @if (!empty($year))
                                    <span class="font-abigail text-2xl text-[#590d22] leading-none">
                                        {{ $year }}
                                    </span>
                                    <span class="text-[#590d22]/40 text-xs">·</span>
                                @endif
                                <span
                                    class="text-[9px] font-poppins font-medium text-[#590d22]/60 uppercase tracking-[0.3em]">
                                    Chapter {{ $chapterNum }}
                                </span>
                            </div>

                            <!-- Judul Chapter -->
                            <h3
                                class="relative z-10 font-abigail text-2xl text-[#590d22] leading-tight tracking-wide mb-2 text-right drop-shadow-xs">
                                {{ $title }}
                            </h3>

                            <!-- Teks Cerita dengan Garis Halus Kanan Saja -->
                            <div
                                class="relative z-10 pr-4 border-r border-[#590d22]/25 max-w-[320px] text-right ml-auto">
                                <p
                                    class="font-poppins text-xs text-[#590d22]/85 font-light leading-relaxed tracking-wide text-justify">
                                    {{ $storyText }}
                                </p>
                            </div>

                        </div>
                    @endif

                </div>
            @endforeach

            <!-- ======================================================== -->
            <!-- CLOSING MOTIF: Tangkai Bunga Lily Saja (Tanpa Garis)     -->
            <!-- ======================================================== -->
            <div class="pt-6 flex flex-col items-center text-center select-none z-10" x-data="{ show: false }"
                x-intersect.once="show = true">
                <img src="{{ asset('assets/png/silhouette-rouge/bunga2.png') }}" alt=""
                    class="w-7 h-auto opacity-70 object-contain drop-shadow-[0_2px_8px_rgba(89,13,34,0.1)]"
                    x-show="show" x-transition:enter="transition ease-out duration-700"
                    x-transition:enter-start="opacity-0 scale-75" x-transition:enter-end="opacity-70 scale-100">
            </div>

        </div>
    @endif

    <!-- Ornamen Latar Belakang Halus Pojok Kanan Bawah -->
    <div class="absolute -bottom-12 -right-12 w-40 pointer-events-none opacity-20 z-0">
        <img src="{{ asset('assets/png/silhouette-rouge/bunga1.png') }}" alt="" class="w-full h-auto object-contain">
    </div>

</div>
